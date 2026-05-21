<?php
require_once 'Database.php';
require_once __DIR__ . '/../libs/vendor/autoload.php';
require_once __DIR__ . '/NotificationManager.php';

class Document {
    private $db;
    private $uploadDir = 'uploads/releves/';
    private $notificationManager;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
        $this->notificationManager = new NotificationManager();
        // Créer le dossier d'upload s'il n'existe pas
        if (!file_exists($this->uploadDir)) {
            mkdir($this->uploadDir, 0777, true);
        }
    }
    
    public function uploadDocument($demande_id, $fichier) {
        try {
            $this->db->beginTransaction();
            
            // Vérifier si le fichier est valide
            if ($fichier['error'] !== UPLOAD_ERR_OK) {
                throw new Exception("Erreur lors de l'upload du fichier");
            }
            
            // Vérifier le type de fichier
            $allowedTypes = ['application/pdf'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $fichier['tmp_name']);
            finfo_close($finfo);
            
            if (!in_array($mimeType, $allowedTypes)) {
                throw new Exception("Seuls les fichiers PDF sont acceptés");
            }
            
            // Vérifier la structure PDF
            $content = file_get_contents($fichier['tmp_name']);
            
            if (strpos($content, '%PDF-') !== 0) {
                throw new Exception("Le fichier ne semble pas être un PDF valide");
            }
            
            if (strpos($content, '%%EOF') === false) {
                throw new Exception("Le fichier PDF est incomplet ou corrompu (manque le marqueur %%EOF à la fin)");
            }
            
            // Générer un nom unique
            $extension = pathinfo($fichier['name'], PATHINFO_EXTENSION);
            $nom_fichier = 'releve_' . $demande_id . '_' . uniqid() . '.' . $extension;
            $chemin = $this->uploadDir . $nom_fichier;
            
            // Déplacer le fichier
            if (!move_uploaded_file($fichier['tmp_name'], $chemin)) {
                throw new Exception("Erreur lors de la sauvegarde du fichier");
            }
            
            // Supprimer l'ancien document s'il existe
            $sql = "DELETE FROM documents WHERE demande_id = :demande_id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':demande_id' => $demande_id]);
            
            // Enregistrer dans la base de données
            $sql = "INSERT INTO documents (demande_id, nom_fichier, chemin_fichier, type_fichier) 
                    VALUES (:demande_id, :nom_fichier, :chemin, :type_fichier)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':demande_id' => $demande_id,
                ':nom_fichier' => $fichier['name'],
                ':chemin' => $chemin,
                ':type_fichier' => 'releve_notes'
            ]);
            
            // Mettre à jour le statut de la demande
            $sql = "UPDATE demandes SET statut = 'en_attente_doyen' WHERE id = :demande_id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':demande_id' => $demande_id]);
            
            $this->db->commit();
            
            return [
                'success' => true,
                'message' => 'Document uploadé avec succès',
                'chemin' => $chemin
            ];
             // Récupérer les infos pour les notifications
            $sql = "SELECT d.reference, d.etudiant_id 
                    FROM demandes d 
                    WHERE d.id = :demande_id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':demande_id' => $demande_id]);
            $demande = $stmt->fetch();
            
            // Envoyer les notifications
            $this->notificationManager->notifyDocumentUpload(
                $demande_id,
                $demande['reference'],
                $demande['etudiant_id']
            );
            
            $this->db->commit();
            
            return [
                'success' => true,
                'message' => 'Document uploadé avec succès',
                'chemin' => $chemin
            ];
            
        } catch (Exception $e) {
            $this->db->rollBack();
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
    
    public function signerDocumentDoyen($demande_id, $doyen_id, $x = 120, $y = 250) {
        return $this->signerDocument($demande_id, $doyen_id, 'doyen', $x, $y);
    }
    
    public function signerDocumentSGA($demande_id, $sga_id, $x = 120, $y = 250) {
        return $this->signerDocument($demande_id, $sga_id, 'sga', $x, $y);
    }
    
    private function signerDocument($demande_id, $signataire_id, $type_signature, $x = 120, $y = 250) {
        try {
            // Récupérer les informations du document et de la demande
            $sql = "SELECT d.*, doc.chemin_fichier, doc.id as document_id, doc.signature_doyen, doc.signature_sga,
                           u.nom as etudiant_nom, u.prenom as etudiant_prenom,
                           u.matricule as etudiant_matricule
                    FROM documents doc
                    JOIN demandes d ON doc.demande_id = d.id
                    JOIN utilisateurs u ON d.etudiant_id = u.id
                    WHERE d.id = :demande_id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':demande_id' => $demande_id]);
            $data = $stmt->fetch();
            
            if (!$data) {
                throw new Exception("Document non trouvé");
            }
            
            // Vérifier si le document est déjà signé par ce type de signature
            if ($type_signature === 'doyen' && $data['signature_doyen'] == 1) {
                throw new Exception("Document déjà signé par le doyen");
            }
            if ($type_signature === 'sga' && $data['signature_sga'] == 1) {
                throw new Exception("Document déjà signé par le SGA");
            }
            
            // Récupérer les infos du signataire
            $sql = "SELECT nom, prenom, role_id FROM utilisateurs WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $signataire_id]);
            $signataire = $stmt->fetch();
            
            // Chemin du fichier original
            $fichierOriginal = $data['chemin_fichier'];
            
            // Créer un nouveau fichier signé
            $pathInfo = pathinfo($fichierOriginal);
            
            // Gestion intelligente du nom de fichier pour éviter les doublons de signature
            $baseFilename = $pathInfo['filename'];
            // Retirer les suffixes de signature existants pour éviter des noms comme "_signe_doyen_signe_sga"
            $baseFilename = preg_replace('/_signe_(doyen|sga)/', '', $baseFilename);
            $fichierSigne = $pathInfo['dirname'] . '/' . $baseFilename . '_signe_' . $type_signature . '.pdf';
            
             // Copier le fichier original
             if (!copy($fichierOriginal, $fichierSigne)) {
                 throw new Exception("Échec de la copie du fichier PDF original");
             }
             
             // Vérifier que le fichier copié existe et est valide
             if (!file_exists($fichierSigne)) {
                 throw new Exception("Le fichier PDF copié est introuvable");
             }
             
             // Attendre un court moment pour s'assurer que le fichier est complètement écrit
             usleep(100000); // 100ms
             
             // Vérifier la taille du fichier copié
             $tailleFichier = filesize($fichierSigne);
             if ($tailleFichier < 100) {
                 throw new Exception("Le fichier PDF copié est trop petit (" . $tailleFichier . " octets), probablement corrompu lors de la copie");
             }
             
             // Vérifier l'en-tête PDF du fichier copié
             $handle = fopen($fichierSigne, 'rb');
             if (!$handle) {
                 throw new Exception("Impossible d'ouvrir le fichier PDF copié pour vérifier l'en-tête");
             }
             $header = fread($handle, 5);
             fclose($handle);
             if ($header !== '%PDF-') {
                 throw new Exception("Le fichier PDF copié ne semble pas être un PDF valide (en-tête incorrect: " . bin2hex($header) . ")");
             }
             
             // Ajouter la signature au PDF
             $this->ajouterSignaturePDF($fichierSigne, $signataire, $type_signature, $data, $x, $y);
            
            $this->db->beginTransaction();
            
            if ($type_signature === 'doyen') {
                // Mise à jour pour la signature du doyen
                $sql = "UPDATE documents SET 
                        signature_doyen = TRUE,
                        date_signature_doyen = NOW(),
                        chemin_fichier = :nouveau_chemin
                        WHERE demande_id = :demande_id";
                
                $nouveauStatut = 'en_attente_sga';
                $champSignature = 'signature_doyen';
                
            } else {
                // Mise à jour pour la signature du SGA
                $sql = "UPDATE documents SET 
                        signature_sga = TRUE,
                        date_signature_sga = NOW(),
                        chemin_fichier = :nouveau_chemin
                        WHERE demande_id = :demande_id";
                
                $nouveauStatut = 'finalise';
                $champSignature = 'signature_sga';
            }
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':nouveau_chemin' => $fichierSigne,
                ':demande_id' => $demande_id
            ]);
            
            // Mettre à jour le statut de la demande
            $sql = "UPDATE demandes SET statut = :statut WHERE id = :demande_id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':statut' => $nouveauStatut,
                ':demande_id' => $demande_id
            ]);
            
            // Enregistrer l'action de signature
            $sql = "INSERT INTO validations (demande_id, validateur_id, role_validateur, action, commentaire) 
                    VALUES (:demande_id, :validateur_id, :role, 'signature', 'Document signé électroniquement')";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':demande_id' => $demande_id,
                ':validateur_id' => $signataire_id,
                ':role' => $type_signature
            ]);
            
            // Récupérer les infos pour les notifications
            $sql = "SELECT d.reference, d.etudiant_id, 
                           u.nom as signataire_nom, u.prenom as signataire_prenom
                    FROM demandes d
                    JOIN utilisateurs u ON u.id = :signataire_id
                    WHERE d.id = :demande_id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':demande_id' => $demande_id,
                ':signataire_id' => $signataire_id
            ]);
            $infos = $stmt->fetch();
            
            // Envoyer les notifications
            $this->notificationManager->notifySignature(
                $demande_id,
                $infos['signataire_prenom'] . ' ' . $infos['signataire_nom'],
                $type_signature,
                $infos['reference'],
                $infos['etudiant_id']
            );
            
            $this->db->commit();
            
            return [
                'success' => true,
                'message' => 'Document signé avec succès',
                'chemin' => $fichierSigne
            ];
            
        } catch (Exception $e) {
            if (isset($this->db)) {
                // Vérifier si une transaction est active avant de faire rollback
                try {
                    $this->db->rollBack();
                } catch (Exception $rollbackException) {
                    // Si aucune transaction n'était active, ignore l'erreur
                }
            }
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
    
    private function ajouterSignaturePDF($cheminFichier, $signataire, $type, $demande, $x = 120, $y = 250) {
         try {
             // Vérifier que le fichier existe et est lisible
             if (!file_exists($cheminFichier) || !is_readable($cheminFichier)) {
                 throw new Exception("Le fichier PDF source est introuvable ou illisible");
             }

             // Vérifier la taille du fichier
             if (filesize($cheminFichier) < 100) {
                 throw new Exception("Le fichier PDF est trop petit, probablement corrompu");
             }

             // Vérifier l'en-tête PDF
             $handle = fopen($cheminFichier, 'rb');
             if (!$handle) {
                 throw new Exception("Impossible d'ouvrir le fichier PDF pour vérifier l'en-tête");
             }
             $header = fread($handle, 5);
             fclose($handle);
             if ($header !== '%PDF-') {
                 throw new Exception("Le fichier ne semble pas être un PDF valide (en-tête incorrect: " . bin2hex($header) . ")");
             }

             // Créer une instance FPDI
             $pdf = new setasign\Fpdi\Fpdi();

             try {
                 // Récupérer le nombre de pages
                 $pageCount = $pdf->setSourceFile($cheminFichier);
             } catch (Exception $e) {
                 throw new Exception("Erreur lors de la lecture du fichier PDF : " . $e->getMessage());
             }
            
            // Importer chaque page
            for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
                $pdf->AddPage();
                $tplIdx = $pdf->importPage($pageNo);
                // Utiliser les dimensions naturelles de la page importée
                $pdf->useTemplate($tplIdx, 0, 0);
                
                // Ajouter la signature seulement sur la dernière page
                if ($pageNo === $pageCount) {
                    $this->ajouterCachetSignature($pdf, $signataire, $type, $demande, $x, $y);
                }
            }
            
            // Sauvegarder le PDF modifié
            $pdf->Output('F', $cheminFichier);
            
        } catch (Exception $e) {
            throw new Exception("Erreur lors de l'ajout de la signature: " . $e->getMessage());
        }
    }
    
    private function ajouterCachetSignature($pdf, $signataire, $type, $demande, $x = 120, $y = 250) {
        // Position du cachet (par défaut coin inférieur droit)
        
        // Ajouter un cadre pour la signature
        $pdf->SetDrawColor(0, 102, 204); // Bleu
        $pdf->SetLineWidth(0.3);
        $pdf->Rect($x, $y, 80, 40);
        
        // Ajouter le texte de signature
        $pdf->SetFont('Helvetica', 'B', 10);
        $pdf->SetTextColor(0, 102, 204);
        
        // Titre selon le type
        if ($type === 'doyen') {
            $pdf->Text($x + 5, $y + 8, "SIGNATURE DU DOYEN");
            $pdf->SetFont('Helvetica', '', 9);
            $pdf->Text($x + 5, $y + 15, "Faculté des Sciences");
        } else {
            $pdf->Text($x + 5, $y + 8, "SIGNATURE DU SGA");
            $pdf->SetFont('Helvetica', '', 9);
            $pdf->Text($x + 5, $y + 15, "Secrétariat Général Académique");
        }
        
        // Informations du signataire
        $pdf->SetFont('Helvetica', 'B', 10);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->Text($x + 5, $y + 25, $signataire['prenom'] . ' ' . $signataire['nom']);
        
        // Date et référence
        $pdf->SetFont('Helvetica', '', 8);
        $pdf->Text($x + 5, $y + 32, "Date: " . date('d/m/Y H:i'));
        $pdf->Text($x + 5, $y + 37, "Ref: " . $demande['reference']);
        
        // Ajouter un code-barres pour garantir l'authenticité du relevé
        $this->ajouterCodeBarres($pdf, $demande, $x + 50, $y + 5);
    }
    
    private function ajouterCodeBarres($pdf, $demande, $x, $y) {
        // Générer le code-barres avec la référence de la demande
        $codeBarres = $demande['reference'];
        
        // Vérifier si TCPDF est disponible
        $tcpdfPath = __DIR__ . '/../libs/vendor/tecnickcom/tcpdf/tcpdf.php';
        if (!file_exists($tcpdfPath)) {
            $pdf->SetFont('Helvetica', '', 8);
            $pdf->Text($x, $y, "Ref: " . $codeBarres);
            return;
        }
        
        try {
            require_once $tcpdfPath;
            
            // Créer une instance TCPDF temporaire pour générer le code-barres
            $tcpdf = new TCPDF();
            
            // Générer le code-barres en tant qu'image PNG dans un buffer mémoire
            ob_start();
            $tcpdf->write1DBarcode($codeBarres, 'C128', 0, 0, 60, 15);
            $tcpdf->Output('barcode.png', 'S'); // Retourne l'image sous forme de chaîne binaire
            $barcodeData = ob_get_clean();
            
            // Sauvegarder l'image dans un fichier temporaire
            $barcodePath = sys_get_temp_dir() . '/barcode_' . uniqid() . '.png';
            file_put_contents($barcodePath, $barcodeData);
            
            // Ajouter l'image du code-barres au PDF principal
            $pdf->Image($barcodePath, $x, $y, 60, 15); // Largeur 60mm, hauteur 15mm
            
            // Supprimer l'image temporaire
            unlink($barcodePath);
        } catch (Exception $e) {
            // En cas d'erreur, afficher simplement la référence au lieu du code-barres
            $pdf->SetFont('Helvetica', '', 8);
            $pdf->Text($x, $y, "Ref: " . $codeBarres);
        }
    }
    
    public function telechargerDocument($demande_id) {
        $sql = "SELECT chemin_fichier, nom_fichier FROM documents WHERE demande_id = :demande_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':demande_id' => $demande_id]);
        $doc = $stmt->fetch();
        
        if ($doc && file_exists($doc['chemin_fichier'])) {
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="' . $doc['nom_fichier'] . '"');
            header('Content-Length: ' . filesize($doc['chemin_fichier']));
            readfile($doc['chemin_fichier']);
            exit();
        }
        
        return false;
    }
    
    public function getDocumentInfo($demande_id) {
        $sql = "SELECT d.*, 
                       CASE 
                           WHEN signature_doyen = 1 AND signature_sga = 1 THEN 'Complètement signé'
                           WHEN signature_doyen = 1 THEN 'Signé par le doyen'
                           WHEN signature_sga = 1 THEN 'Signé par le SGA'
                           ELSE 'Non signé'
                       END as statut_signature
                FROM documents d
                WHERE d.demande_id = :demande_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':demande_id' => $demande_id]);
        return $stmt->fetch();
    }
}
?>