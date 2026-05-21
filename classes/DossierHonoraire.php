<?php
require_once 'Database.php';
require_once 'NotificationManager.php';
require_once 'Enseignant.php';

class DossierHonoraire {
    private $db;
    private $table = 'dossiers_honoraires';
    private $notificationManager;
    private $uploadDir = 'uploads/honoraires/';
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
        $this->notificationManager = new NotificationManager();
        
        if (!file_exists($this->uploadDir)) {
            mkdir($this->uploadDir, 0777, true);
        }
    }
    
    public function create($data, $fichier, $user_id) {
        try {
            $this->db->beginTransaction();
            
            // Gérer l'enseignant
            $enseignant = new Enseignant();
            $enseignant_data = [
                'nom' => $data['enseignant_nom'],
                'prenom' => $data['enseignant_prenom'],
                'email' => $data['enseignant_email'],
                'telephone' => $data['enseignant_telephone'] ?? null,
                'grade' => $data['enseignant_grade'] ?? null,
                'specialite' => $data['enseignant_specialite'] ?? null
            ];
            
            $enseignant_id = $enseignant->getOrCreate($enseignant_data);
            
            if (!$enseignant_id) {
                throw new Exception("Erreur lors de la création de l'enseignant");
            }
            
            // Générer la référence
            $reference = 'HON-' . date('Ymd') . '-' . strtoupper(uniqid());
            
            // Calculer le prix total
            $prix_total = $data['prix_horaire'] * $data['nombre_heures'];
            
            // Créer le dossier
            $sql = "INSERT INTO {$this->table} 
                    (reference, enseignant_id, unite_enseignement, prix_horaire, 
                     nombre_heures, prix_total, description, statut, cree_par) 
                    VALUES 
                    (:reference, :enseignant_id, :unite_enseignement, :prix_horaire, 
                     :nombre_heures, :prix_total, :description, :statut, :cree_par)";
            
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([
                ':reference' => $reference,
                ':enseignant_id' => $enseignant_id,
                ':unite_enseignement' => $data['unite_enseignment'],
                ':prix_horaire' => $data['prix_horaire'],
                ':nombre_heures' => $data['nombre_heures'],
                ':prix_total' => $prix_total,
                ':description' => $data['description'] ?? null,
                ':statut' => 'en_attente_doyen',
                ':cree_par' => $user_id
            ]);
            
            if (!$result) {
                throw new Exception("Erreur lors de la création du dossier");
            }
            
            $dossier_id = $this->db->lastInsertId();
            
            // Uploader le document
            if ($fichier && $fichier['error'] === UPLOAD_ERR_OK) {
                $this->uploadDocument($dossier_id, $fichier);
            }
            
            // Envoyer les notifications
            $this->notifyNewDossier($dossier_id, $reference, $enseignant_data, $data);
            
            $this->db->commit();
            
            return [
                'success' => true,
                'message' => 'Dossier créé avec succès',
                'dossier_id' => $dossier_id,
                'reference' => $reference
            ];
            
        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Erreur création dossier honoraire: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ];
        }
    }
    
    private function uploadDocument($dossier_id, $fichier) {
        $extension = pathinfo($fichier['name'], PATHINFO_EXTENSION);
        $nom_fichier = 'honoraire_' . $dossier_id . '_' . uniqid() . '.' . $extension;
        $chemin = $this->uploadDir . $nom_fichier;
        
        if (move_uploaded_file($fichier['tmp_name'], $chemin)) {
            $sql = "INSERT INTO documents_honoraires 
                    (dossier_id, nom_fichier, chemin_fichier, type_fichier, taille) 
                    VALUES 
                    (:dossier_id, :nom_fichier, :chemin, :type, :taille)";
            
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':dossier_id' => $dossier_id,
                ':nom_fichier' => $fichier['name'],
                ':chemin' => $chemin,
                ':type' => $fichier['type'],
                ':taille' => $fichier['size']
            ]);
        }
        
        return false;
    }
    
    private function notifyNewDossier($dossier_id, $reference, $enseignant, $data) {
        // Notification au doyen
        $sql = "SELECT id FROM utilisateurs WHERE role_id = (SELECT id FROM roles WHERE nom = 'doyen')";
        $stmt = $this->db->query($sql);
        $doyens = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        $titre = "Nouveau dossier honoraire à valider";
        $message = "Un dossier honoraire pour {$enseignant['prenom']} {$enseignant['nom']} 
                   (Réf: $reference) est en attente de votre validation.";
        
        foreach ($doyens as $doyen_id) {
            $this->notificationManager->createSystemNotification($doyen_id, $titre, $message, 'info');
            
            // Email au doyen
            $this->notificationManager->sendEmailNotification(
                $doyen_id,
                $titre,
                $message . "\n\nConnectez-vous pour traiter ce dossier."
            );
        }
        
        // Email à l'enseignant (pas de compte)
        $this->sendEmailToEnseignant(
            $enseignant['email'],
            "Dossier honoraire soumis",
            "Bonjour {$enseignant['prenom']} {$enseignant['nom']},\n\n" .
            "Un dossier honoraire vous concernant a été soumis par le SAF.\n" .
            "Référence: $reference\n" .
            "Unité d'enseignement: {$data['unite_enseignement']}\n\n" .
            "Vous serez notifié de l'évolution de votre dossier."
        );
    }
    
    private function sendEmailToEnseignant($email, $subject, $message) {
        require_once __DIR__ . '/../libs/vendor/autoload.php';
        
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        
        try {
            $mail->isSMTP();
            $mail->Host       = MAIL_HOST;
            $mail->SMTPAuth   = true;
            $mail->Username   = MAIL_USERNAME;
            $mail->Password   = MAIL_PASSWORD;
            $mail->SMTPSecure = MAIL_ENCRYPTION;
            $mail->Port       = MAIL_PORT;
            
            $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = nl2br($message);
            $mail->AltBody = strip_tags($message);
            
            $mail->send();
            return true;
            
        } catch (Exception $e) {
            error_log("Erreur envoi email enseignant: " . $e->getMessage());
            return false;
        }
    }
    
    public function valider($dossier_id, $validateur_id, $role, $action, $commentaire = null) {
        try {
            $this->db->beginTransaction();
            
            // Récupérer les infos du dossier
            $sql = "SELECT d.*, e.nom, e.prenom, e.email 
                    FROM {$this->table} d
                    JOIN enseignants e ON d.enseignant_id = e.id
                    WHERE d.id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $dossier_id]);
            $dossier = $stmt->fetch();
            
            if (!$dossier) {
                throw new Exception("Dossier non trouvé");
            }
            
            // Déterminer le prochain statut
            $prochain_statut = $this->getProchainStatut($role, $action);
            
            // Mettre à jour le dossier
            $sql = "UPDATE {$this->table} 
                    SET statut = :statut, commentaire = :commentaire 
                    WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':statut' => $prochain_statut,
                ':commentaire' => $commentaire,
                ':id' => $dossier_id
            ]);
            
            // Enregistrer la validation
            $sql = "INSERT INTO validations_honoraires 
                    (dossier_id, validateur_id, role_validateur, action, commentaire) 
                    VALUES 
                    (:dossier_id, :validateur_id, :role, :action, :commentaire)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':dossier_id' => $dossier_id,
                ':validateur_id' => $validateur_id,
                ':role' => $role,
                ':action' => $action,
                ':commentaire' => $commentaire
            ]);
            
            // Envoyer les notifications
            $this->notifyValidation($dossier, $role, $action, $prochain_statut);
            
            $this->db->commit();
            
            return [
                'success' => true,
                'message' => 'Dossier ' . ($action === 'valide' ? 'validé' : 'rejeté') . ' avec succès'
            ];
            
        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Erreur validation dossier: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ];
        }
    }
    
    private function getProchainStatut($role, $action) {
        if ($action === 'rejete') {
            return 'rejete';
        }
        
        // Nouveau flux de travail: SAF → Doyen → SGA → Administrateur Budget → Recteur → Comptable → Payé
        $workflow = [
            'doyen' => 'en_attente_sga',
            'sga' => 'en_attente_ab',
            'admin_budget' => 'en_attente_recteur',
            'recteur' => 'en_attente_comptable',
            'comptable' => 'paye'
        ];
        
        return $workflow[$role] ?? 'en_attente_doyen';
    }
    
    private function notifyValidation($dossier, $role, $action, $prochain_statut) {
        // Notification à l'enseignant par email
        $status_text = $action === 'valide' ? 'validé' : 'rejeté';
        $role_libelle = $this->getRoleLibelle($role);
        $statut_libelle = $this->getStatutLibelle($prochain_statut);
        
        $this->sendEmailToEnseignant(
            $dossier['email'],
            "Mise à jour dossier honoraire #{$dossier['reference']}",
            "Bonjour {$dossier['prenom']} {$dossier['nom']},\n\n" .
            "Votre dossier honoraire (Réf: {$dossier['reference']}) a été $status_text par le $role_libelle.\n" .
            ($dossier['commentaire'] ? "Motif: {$dossier['commentaire']}\n" : "") .
            "\nStatut actuel: $statut_libelle\n\n" .
            ($action === 'rejete' ? "Veuillez contacter le service concerné pour plus d'informations." : "Vous serez notifié de la prochaine étape de validation.")
        );
        
        if ($action === 'valide') {
            // Notification au prochain validateur selon le flux
            $next_info = $this->getNextRoleAndMessage($prochain_statut, $dossier);
            
            if ($next_info) {
                $sql = "SELECT id FROM utilisateurs WHERE role_id = (SELECT id FROM roles WHERE nom = :role)";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([':role' => $next_info['role']]);
                $next_users = $stmt->fetchAll(PDO::FETCH_COLUMN);
                
                $titre = "Nouveau dossier honoraire à traiter - {$dossier['reference']}";
                foreach ($next_users as $user_id) {
                    $this->notificationManager->createSystemNotification($user_id, $titre, $next_info['message'], 'warning');
                    $this->notificationManager->sendEmailNotification($user_id, $titre, $next_info['message']);
                }
            }
            
            //Notifier tous les acteurs du flux (SAF, Doyen, SGA, AB, Recteur) de l'évolution
            $this->notifyAllActors($dossier, $role, $prochain_statut);
        }
    }
    
    private function getRoleLibelle($role) {
        $libelles = [
            'doyen' => 'Doyen',
            'sga' => 'Secrétaire Général Académique (SGA)',
            'admin_budget' => 'Administrateur du Budget',
            'recteur' => 'Recteur',
            'comptable' => 'Comptable',
            'saf' => 'Service Administratif et Financier'
        ];
        return $libelles[$role] ?? $role;
    }
    
    private function getStatutLibelle($statut) {
        $libelles = [
            'en_attente_doyen' => 'En attente de validation du Doyen',
            'en_attente_sga' => 'En attente de validation du SGA',
            'en_attente_ab' => 'En attente de validation de l\'Administrateur du Budget',
            'en_attente_recteur' => 'En attente de validation du Recteur',
            'en_attente_comptable' => 'En attente de paiement',
            'valide' => 'Validé',
            'paye' => 'Payé',
            'rejete' => 'Rejeté'
        ];
        return $libelles[$statut] ?? str_replace('_', ' ', $statut);
    }
    
    private function getNextRoleAndMessage($prochain_statut, $dossier) {
        $messages = [
            'en_attente_sga' => [
                'role' => 'sga',
                'message' => "Un dossier honoraire (Réf: {$dossier['reference']}) pour {$dossier['prenom']} {$dossier['nom']} a été validé par le Doyen et est en attente de votre validation."
            ],
            'en_attente_ab' => [
                'role' => 'admin_budget',
                'message' => "Un dossier honoraire (Réf: {$dossier['reference']}) pour {$dossier['prenom']} {$dossier['nom']} a été validé par le SGA et nécessite votre validation budgétaire."
            ],
            'en_attente_recteur' => [
                'role' => 'recteur',
                'message' => "Un dossier honoraire (Réf: {$dossier['reference']}) pour {$dossier['prenom']} {$dossier['nom']}, validé par l'Administrateur du Budget, est en attente de votre validation finale."
            ],
            'en_attente_comptable' => [
                'role' => 'comptable',
                'message' => "Un dossier honoraire (Réf: {$dossier['reference']}) pour {$dossier['prenom']} {$dossier['nom']} a été validé par le Recteur et est prêt pour le paiement."
            ]
        ];
        
        return $messages[$prochain_statut] ?? null;
    }
    
    private function notifyAllActors($dossier, $current_role, $prochain_statut) {
        //Notifier le SAF, Doyen, SGA, AB et Recteur de l'évolution du dossier
        $roles_a_notifier = ['saf', 'doyen', 'sga', 'admin_budget', 'recteur'];
        
        $message = "Le dossier honoraire (Réf: {$dossier['reference']}) pour {$dossier['prenom']} {$dossier['nom']} a été validé par " . $this->getRoleLibelle($current_role) . ". " .
                   "Nouveau statut: " . $this->getStatutLibelle($prochain_statut);
        
        foreach ($roles_a_notifier as $role) {
            if ($role !== $current_role) { // Ne pas notifier celui qui vient de valider
                $sql = "SELECT id FROM utilisateurs WHERE role_id = (SELECT id FROM roles WHERE nom = :role)";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([':role' => $role]);
                $users = $stmt->fetchAll(PDO::FETCH_COLUMN);
                
                foreach ($users as $user_id) {
                    $this->notificationManager->createSystemNotification($user_id, "Évolution dossier {$dossier['reference']}", $message, 'info');
                }
            }
        }
    }
    
    public function getDossiersByRole($role, $user_id = null) {
        switch ($role) {
            case 'saf':
                // Le SAF voit tous les dossiers qu'il a créés
                $sql = "SELECT d.*, e.nom, e.prenom, e.email 
                        FROM {$this->table} d
                        JOIN enseignants e ON d.enseignant_id = e.id
                        WHERE d.cree_par = :user_id
                        ORDER BY d.date_creation DESC";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([':user_id' => $user_id]);
                break;
                
            case 'doyen':
                $sql = "SELECT d.*, e.nom, e.prenom, e.email, u.nom as createur_nom, u.prenom as createur_prenom
                        FROM {$this->table} d
                        JOIN enseignants e ON d.enseignant_id = e.id
                        JOIN utilisateurs u ON d.cree_par = u.id
                        WHERE d.statut IN ('en_attente_doyen', 'en_attente_sga', 'en_attente_ab', 'en_attente_recteur', 'en_attente_comptable', 'valide', 'paye')
                        ORDER BY d.date_creation DESC";
                $stmt = $this->db->query($sql);
                break;
                
            case 'sga':
                $sql = "SELECT d.*, e.nom, e.prenom, e.email 
                        FROM {$this->table} d
                        JOIN enseignants e ON d.enseignant_id = e.id
                        WHERE d.statut IN ('en_attente_sga', 'en_attente_ab', 'en_attente_recteur', 'en_attente_comptable', 'valide', 'paye')
                        ORDER BY d.date_creation DESC";
                $stmt = $this->db->query($sql);
                break;
                
            case 'admin_budget':
                $sql = "SELECT d.*, e.nom, e.prenom, e.email 
                        FROM {$this->table} d
                        JOIN enseignants e ON d.enseignant_id = e.id
                        WHERE d.statut IN ('en_attente_ab', 'en_attente_recteur', 'en_attente_comptable', 'valide', 'paye')
                        ORDER BY d.date_creation DESC";
                $stmt = $this->db->query($sql);
                break;
                
            case 'recteur':
                $sql = "SELECT d.*, e.nom, e.prenom, e.email 
                        FROM {$this->table} d
                        JOIN enseignants e ON d.enseignant_id = e.id
                        WHERE d.statut IN ('en_attente_recteur', 'en_attente_comptable', 'valide', 'paye')
                        ORDER BY d.date_creation DESC";
                $stmt = $this->db->query($sql);
                break;
                
            case 'comptable':
                $sql = "SELECT d.*, e.nom, e.prenom, e.email,
                               p.montant as montant_paye, p.date_paiement, p.statut as statut_paiement
                        FROM {$this->table} d
                        JOIN enseignants e ON d.enseignant_id = e.id
                        LEFT JOIN paiements_honoraires p ON d.id = p.dossier_id
                        WHERE d.statut IN ('en_attente_comptable', 'valide', 'paye')
                        ORDER BY d.date_creation DESC";
                $stmt = $this->db->query($sql);
                break;
                
            default:
                return [];
        }
        
        return $stmt->fetchAll();
    }
    
    public function getDossierById($id) {
        $sql = "SELECT d.*, e.nom, e.prenom, e.email, e.telephone, e.grade,
                       u.nom as createur_nom, u.prenom as createur_prenom,
                       p.montant as montant_paye, p.date_paiement, p.mode_paiement, p.reference_paiement
                FROM {$this->table} d
                JOIN enseignants e ON d.enseignant_id = e.id
                JOIN utilisateurs u ON d.cree_par = u.id
                LEFT JOIN paiements_honoraires p ON d.id = p.dossier_id
                WHERE d.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    
    public function getDocuments($dossier_id) {
        $sql = "SELECT * FROM documents_honoraires WHERE dossier_id = :dossier_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':dossier_id' => $dossier_id]);
        return $stmt->fetchAll();
    }
    
    public function getValidations($dossier_id) {
        $sql = "SELECT v.*, u.nom, u.prenom, r.nom as role_nom
                FROM validations_honoraires v
                JOIN utilisateurs u ON v.validateur_id = u.id
                JOIN roles r ON u.role_id = r.id
                WHERE v.dossier_id = :dossier_id
                ORDER BY v.date_action DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':dossier_id' => $dossier_id]);
        return $stmt->fetchAll();
    }
}
?>
