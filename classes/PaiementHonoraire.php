<?php
require_once 'Database.php';
require_once 'NotificationManager.php';

class PaiementHonoraire {
    private $db;
    private $notificationManager;
    private $uploadDir = 'uploads/quittances/';
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
        $this->notificationManager = new NotificationManager();
        
        if (!file_exists($this->uploadDir)) {
            mkdir($this->uploadDir, 0777, true);
        }
    }
    
    public function enregistrerPaiement($dossier_id, $data, $quittance, $comptable_id) {
        try {
            $this->db->beginTransaction();
            
            // Vérifier que le dossier existe et est en attente comptable
            $sql = "SELECT d.*, e.nom, e.prenom, e.email 
                    FROM dossiers_honoraires d
                    JOIN enseignants e ON d.enseignant_id = e.id
                    WHERE d.id = :id AND d.statut = 'en_attente_comptable'";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $dossier_id]);
            $dossier = $stmt->fetch();
            
            if (!$dossier) {
                throw new Exception("Dossier non trouvé ou non disponible pour paiement");
            }
            
            // Uploader la quittance
            $quittance_path = null;
            if ($quittance && $quittance['error'] === UPLOAD_ERR_OK) {
                $extension = pathinfo($quittance['name'], PATHINFO_EXTENSION);
                $nom_fichier = 'quittance_' . $dossier_id . '_' . uniqid() . '.' . $extension;
                $quittance_path = $this->uploadDir . $nom_fichier;
                
                if (!move_uploaded_file($quittance['tmp_name'], $quittance_path)) {
                    throw new Exception("Erreur lors de l'upload de la quittance");
                }
            }
            
            // Enregistrer le paiement
            $sql = "INSERT INTO paiements_honoraires 
                    (dossier_id, montant, mode_paiement, reference_paiement, 
                     date_paiement, comptable_id, quittance_fichier) 
                    VALUES 
                    (:dossier_id, :montant, :mode_paiement, :reference_paiement, 
                     :date_paiement, :comptable_id, :quittance)";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':dossier_id' => $dossier_id,
                ':montant' => $dossier['prix_total'],
                ':mode_paiement' => $data['mode_paiement'] ?? 'especes',
                ':reference_paiement' => $data['reference_paiement'] ?? null,
                ':date_paiement' => $data['date_paiement'] ?? date('Y-m-d'),
                ':comptable_id' => $comptable_id,
                ':quittance' => $quittance_path
            ]);
            
            // Mettre à jour le statut du dossier
            $sql = "UPDATE dossiers_honoraires SET statut = 'paye' WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $dossier_id]);
            
            // Envoyer les notifications
            $this->notifyPaiement($dossier, $data);
            
            $this->db->commit();
            
            return [
                'success' => true,
                'message' => 'Paiement enregistré avec succès'
            ];
            
        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Erreur enregistrement paiement: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ];
        }
    }
    
    private function notifyPaiement($dossier, $data) {
        // Email à l'enseignant
        $this->sendEmailToEnseignant(
            $dossier['email'],
            "Paiement honoraires effectué - Réf: {$dossier['reference']}",
            "Bonjour {$dossier['prenom']} {$dossier['nom']},\n\n" .
            "Nous vous informons que le paiement de vos honoraires a été effectué.\n\n" .
            "Détails du paiement :\n" .
            "- Référence dossier: {$dossier['reference']}\n" .
            "- Montant: " . number_format($dossier['prix_total'], 2, ',', ' ') . " FC\n" .
            "- Mode de paiement: " . ($data['mode_paiement'] ?? 'Espèces') . "\n" .
            "- Date: " . date('d/m/Y', strtotime($data['date_paiement'] ?? date('Y-m-d'))) . "\n" .
            "- Référence: " . ($data['reference_paiement'] ?? 'Non fournie') . "\n\n" .
            "Veuillez vous présenter à la comptabilité pour retirer votre quittance si nécessaire.\n\n" .
            "Cordialement,\n" .
            "Service Comptabilité - ULPGL-Goma"
        );
        
        // Notification au SAF créateur
        $sql = "SELECT id FROM utilisateurs WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $dossier['cree_par']]);
        $saf_user = $stmt->fetch();
        
        if ($saf_user) {
            $titre = "Paiement effectué - Dossier {$dossier['reference']}";
            $message = "Le paiement du dossier honoraire pour {$dossier['prenom']} {$dossier['nom']} a été effectué.";
            $this->notificationManager->createSystemNotification($saf_user['id'], $titre, $message, 'success');
        }
        
        // Notification au doyen et SGA
        $roles = ['doyen', 'sga'];
        foreach ($roles as $role) {
            $sql = "SELECT id FROM utilisateurs WHERE role_id = (SELECT id FROM roles WHERE nom = :role)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':role' => $role]);
            $users = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            foreach ($users as $user_id) {
                $this->notificationManager->createSystemNotification(
                    $user_id,
                    "Paiement honoraires finalisé",
                    "Le dossier {$dossier['reference']} pour {$dossier['prenom']} {$dossier['nom']} a été payé.",
                    'info'
                );
            }
        }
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
    
    public function getPaiementsByPeriode($debut, $fin) {
        $sql = "SELECT p.*, d.reference, e.nom, e.prenom, e.email,
                       u.nom as comptable_nom, u.prenom as comptable_prenom
                FROM paiements_honoraires p
                JOIN dossiers_honoraires d ON p.dossier_id = d.id
                JOIN enseignants e ON d.enseignant_id = e.id
                JOIN utilisateurs u ON p.comptable_id = u.id
                WHERE p.date_paiement BETWEEN :debut AND :fin
                ORDER BY p.date_paiement DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':debut' => $debut,
            ':fin' => $fin
        ]);
        return $stmt->fetchAll();
    }
    
    public function getStats() {
        $stats = [];
        
        // Total payé ce mois
        $sql = "SELECT COALESCE(SUM(montant), 0) as total 
                FROM paiements_honoraires 
                WHERE MONTH(date_paiement) = MONTH(CURRENT_DATE()) 
                AND YEAR(date_paiement) = YEAR(CURRENT_DATE())";
        $stmt = $this->db->query($sql);
        $stats['total_mois'] = $stmt->fetchColumn();
        
        // Nombre de paiements ce mois
        $sql = "SELECT COUNT(*) FROM paiements_honoraires 
                WHERE MONTH(date_paiement) = MONTH(CURRENT_DATE()) 
                AND YEAR(date_paiement) = YEAR(CURRENT_DATE())";
        $stmt = $this->db->query($sql);
        $stats['nombre_mois'] = $stmt->fetchColumn();
        
        // Dossiers en attente de paiement
        $sql = "SELECT COUNT(*) FROM dossiers_honoraires 
                WHERE statut = 'en_attente_comptable'";
        $stmt = $this->db->query($sql);
        $stats['en_attente'] = $stmt->fetchColumn();
        
        return $stats;
    }
}
?>