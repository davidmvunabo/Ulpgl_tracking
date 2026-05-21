<?php
require_once 'Notification.php';

class NotificationManager {
    private $notification;
    
    public function __construct() {
        $this->notification = new Notification();
    }
    
    /**
     * Notification lors de la création d'une demande
     */
    public function notifyNewDemande($demande_id, $etudiant_id, $reference) {
        // Récupérer les infos de l'étudiant
        $db = Database::getInstance()->getConnection();
        $sql = "SELECT nom, prenom FROM utilisateurs WHERE id = :id";
        $stmt = $db->prepare($sql);
        $stmt->execute([':id' => $etudiant_id]);
        $etudiant = $stmt->fetch();
        
        // Notification pour l'étudiant
        $titre = "Demande créée avec succès";
        $message = "Votre demande #$reference a été créée avec succès. 
                   Elle est maintenant en attente de validation par le SAF.";
        $this->notification->createSystemNotification($etudiant_id, $titre, $message, 'success');
        
        // Notification pour le SAF
        $sql = "SELECT id FROM utilisateurs WHERE role_id = (SELECT id FROM roles WHERE nom = 'saf')";
        $stmt = $db->query($sql);
        $saf_users = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        $titre = "Nouvelle demande à traiter";
        $message = "L'étudiant {$etudiant['prenom']} {$etudiant['nom']} a soumis une demande (#$reference) 
                   qui nécessite votre validation.";
        
        foreach ($saf_users as $saf_id) {
            $this->notification->createSystemNotification($saf_id, $titre, $message, 'info');
        }
    }
    
    /**
     * Notification lors d'une validation
     */
    public function notifyValidation($demande_id, $validateur_nom, $role, $action, $etudiant_id, $reference) {
        $db = Database::getInstance()->getConnection();
        
        // Récupérer l'email de l'étudiant
        $sql = "SELECT nom, prenom, email FROM utilisateurs WHERE id = :id";
        $stmt = $db->prepare($sql);
        $stmt->execute([':id' => $etudiant_id]);
        $etudiant = $stmt->fetch();
        
        if ($action === 'valide') {
            // Notification pour l'étudiant
            $titre = "Demande #$reference - Progression";
            $message = "Votre demande a été validée par $validateur_nom ($role).";
            $this->notification->createSystemNotification($etudiant_id, $titre, $message, 'success');
            
            // Déterminer le prochain validateur
            $next_role = $this->getNextRole($role);
            if ($next_role) {
                $sql = "SELECT id FROM utilisateurs WHERE role_id = (SELECT id FROM roles WHERE nom = :role)";
                $stmt = $db->prepare($sql);
                $stmt->execute([':role' => $next_role]);
                $next_users = $stmt->fetchAll(PDO::FETCH_COLUMN);
                
                $titre = "Nouvelle demande en attente";
                $message = "Une demande (#$reference) est en attente de votre validation.";
                
                foreach ($next_users as $user_id) {
                    $this->notification->createSystemNotification($user_id, $titre, $message, 'warning');
                }
            }
        } else {
            // Demande rejetée - récupérer le commentaire
            $sql = "SELECT commentaire FROM demandes WHERE id = :id";
            $stmt = $db->prepare($sql);
            $stmt->execute([':id' => $demande_id]);
            $motif = $stmt->fetchColumn();
            
            // Notification pour l'étudiant avec le motif
            $titre = "Demande #$reference - Rejetée";
            $message = "Votre demande a été rejetée par $validateur_nom ($role). " .
                       ($motif ? "Motif: $motif" : "Veuillez vérifier les commentaires et soumettre une nouvelle demande.");
            $this->notification->createSystemNotification($etudiant_id, $titre, $message, 'danger');
            
            // Envoyer un email à l'étudiant avec le motif
            $this->sendRejectionEmail($etudiant, $reference, $validateur_nom, $role, $motif);
        }
    }
    
    /**
     * Envoyer un email de rejet à l'étudiant
     */
    private function sendRejectionEmail($etudiant, $reference, $validateur_nom, $role, $motif) {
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
            $mail->addAddress($etudiant['email']);
            $mail->isHTML(true);
            $mail->Subject = "Demande #$reference - Rejetée";
            
            $body = "Bonjour {$etudiant['prenom']} {$etudiant['nom']},<br><br>" .
                    "Votre demande (Réf: #$reference) a été <strong>rejetée</strong> par {$validateur_nom} ({$role}).<br><br>" .
                    "<strong>Motif du rejet:</strong><br>" . nl2br(htmlspecialchars($motif)) . "<br><br>" .
                    "Veuillez contacter le service concerné pour plus d'informations ou soumettre une nouvelle demande.<br><br>" .
                    "Cordialement,<br>ULPGL-Goma";
            $mail->Body    = $body;
            $mail->AltBody = strip_tags(str_replace('<br>', "\n", $body));
            
            $mail->send();
            return true;
            
        } catch (Exception $e) {
            error_log("Erreur envoi email rejet: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Notification lors de l'upload d'un document
     */
    public function notifyDocumentUpload($demande_id, $reference, $etudiant_id) {
        $db = Database::getInstance()->getConnection();
        
        // Notification pour l'étudiant
        $titre = "Document ajouté à votre demande #$reference";
        $message = "La direction de la scolarité a ajouté votre relevé de notes. 
                   Il est maintenant en attente de signature par le doyen.";
        $this->notification->createSystemNotification($etudiant_id, $titre, $message, 'info');
        
        // Notification pour le doyen
        $sql = "SELECT id FROM utilisateurs WHERE role_id = (SELECT id FROM roles WHERE nom = 'doyen')";
        $stmt = $db->query($sql);
        $doyen_users = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        $titre = "Document à signer - Demande #$reference";
        $message = "Un relevé de notes est en attente de votre signature électronique.";
        
        foreach ($doyen_users as $doyen_id) {
            $this->notification->createSystemNotification($doyen_id, $titre, $message, 'warning');
        }
    }
    
    /**
     * Notification lors d'une signature
     */
    public function notifySignature($demande_id, $signataire_nom, $role, $reference, $etudiant_id) {
        $db = Database::getInstance()->getConnection();
        
        if ($role === 'doyen') {
            // Notification pour l'étudiant
            $titre = "Demande #$reference - Document signé par le doyen";
            $message = "Le doyen a signé votre relevé de notes. 
                       Il est maintenant en attente de la signature finale du SGA.";
            $this->notification->createSystemNotification($etudiant_id, $titre, $message, 'success');
            
            // Notification pour le SGA
            $sql = "SELECT id FROM utilisateurs WHERE role_id = (SELECT id FROM roles WHERE nom = 'sga')";
            $stmt = $db->query($sql);
            $sga_users = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            $titre = "Document à signer - Demande #$reference";
            $message = "Le document a été signé par le doyen et est en attente de votre signature finale.";
            
            foreach ($sga_users as $sga_id) {
                $this->notification->createSystemNotification($sga_id, $titre, $message, 'warning');
            }
            
        } else if ($role === 'sga') {
            // Notification pour l'étudiant - FINALISATION
            $titre = "Demande #$reference - Document finalisé";
            $message = "Félicitations ! Votre relevé de notes a été signé par toutes les parties et 
                       est maintenant disponible en téléchargement dans votre espace.";
            $this->notification->createSystemNotification($etudiant_id, $titre, $message, 'success');
            
            // Notification pour tous les acteurs concernés
            $this->notifyAllActors($reference, "La demande #$reference a été finalisée avec succès.");
        }
    }
    
    /**
     * Notification de téléchargement
     */
    public function notifyDownload($demande_id, $reference, $etudiant_id, $etudiant_nom) {
        $db = Database::getInstance()->getConnection();
        
        // Notification pour l'étudiant
        $titre = "Document téléchargé - Demande #$reference";
        $message = "Vous avez téléchargé votre relevé de notes. 
                   Un email de confirmation a été envoyé.";
        $this->notification->createSystemNotification($etudiant_id, $titre, $message, 'info');
        
        // Notification pour le SGA (archivage)
        $sql = "SELECT id FROM utilisateurs WHERE role_id = (SELECT id FROM roles WHERE nom = 'sga')";
        $stmt = $db->query($sql);
        $sga_users = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        $titre = "Document téléchargé - Demande #$reference";
        $message = "L'étudiant $etudiant_nom a téléchargé son relevé de notes finalisé.";
        
        foreach ($sga_users as $sga_id) {
            $this->notification->createSystemNotification($sga_id, $titre, $message, 'info');
        }
    }
    
    /**
     * Notification de rappel pour les demandes en attente
     */
    public function notifyPendingReminders() {
        $db = Database::getInstance()->getConnection();
        
        // Récupérer les demandes en attente depuis plus de 48h
        $sql = "SELECT d.*, u.nom, u.prenom, u.email, u.id as etudiant_id,
                       r.nom as role_attente
                FROM demandes d
                JOIN utilisateurs u ON d.etudiant_id = u.id
                LEFT JOIN roles r ON r.nom = REPLACE(d.statut, 'en_attente_', '')
                WHERE d.statut LIKE 'en_attente_%'
                AND d.date_soumission < DATE_SUB(NOW(), INTERVAL 48 HOUR)
                AND d.date_mise_a_jour < DATE_SUB(NOW(), INTERVAL 24 HOUR)";
        
        $stmt = $db->query($sql);
        $demandes = $stmt->fetchAll();
        
        foreach ($demandes as $demande) {
            // Notification au validateur concerné
            $sql = "SELECT id FROM utilisateurs 
                    WHERE role_id = (SELECT id FROM roles WHERE nom = :role)";
            $stmt = $db->prepare($sql);
            $stmt->execute([':role' => $demande['role_attente']]);
            $validateurs = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            $titre = "RAPPEL - Demande en attente #{$demande['reference']}";
            $message = "La demande de {$demande['prenom']} {$demande['nom']} est en attente 
                       depuis plus de 48h. Veuillez la traiter dans les plus brefs délais.";
            
            foreach ($validateurs as $validateur_id) {
                $this->notification->createSystemNotification($validateur_id, $titre, $message, 'warning');
            }
        }
    }
    
    /**
     * Notification à tous les acteurs
     */
    private function notifyAllActors($reference, $message) {
        $db = Database::getInstance()->getConnection();
        $roles = ['saf', 'comptable', 'bibliotheque', 'direction_scolarite', 'doyen', 'sga'];
        
        foreach ($roles as $role) {
            $sql = "SELECT id FROM utilisateurs 
                    WHERE role_id = (SELECT id FROM roles WHERE nom = :role)";
            $stmt = $db->prepare($sql);
            $stmt->execute([':role' => $role]);
            $users = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            foreach ($users as $user_id) {
                $this->notification->createSystemNotification(
                    $user_id, 
                    "Mise à jour demande #$reference", 
                    $message, 
                    'info'
                );
            }
        }
    }
    
    /**
     * Déterminer le prochain rôle dans le workflow
     */
    /**
     * Créer une notification système (pour compatibilité)
     */
    public function createSystemNotification($user_id, $titre, $message, $type = 'info') {
        return $this->notification->createSystemNotification($user_id, $titre, $message, $type);
    }
    
    /**
     * Envoyer une notification par email (pour compatibilité)
     */
    public function sendEmailNotification($user_id, $subject, $body) {
        return $this->notification->sendEmailNotification($user_id, $subject, $body);
    }
    
    /**
     * Déterminer le prochain rôle dans le workflow
     */
    private function getNextRole($current_role) {
        $workflow = [
            'saf' => 'comptable',
            'comptable' => 'bibliotheque',
            'bibliotheque' => 'direction_scolarite',
            'direction_scolarite' => 'doyen',
            'doyen' => 'sga',
            'sga' => null
        ];
        
        return $workflow[$current_role] ?? null;
    }
}
?>