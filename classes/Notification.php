<?php
require_once 'Database.php';
require_once __DIR__ . '/../libs/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class Notification {
    private $db;
    private $mailer;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
        $this->initMailer();
    }
    
    private function initMailer() {
        $this->mailer = new PHPMailer(true);
        
        try {
            // Configuration SMTP Gmail
            $this->mailer->isSMTP();
            $this->mailer->Host       = MAIL_HOST;
            $this->mailer->SMTPAuth   = true;
            $this->mailer->Username   = MAIL_USERNAME;
            $this->mailer->Password   = MAIL_PASSWORD;
            $this->mailer->SMTPSecure = MAIL_ENCRYPTION;
            $this->mailer->Port       = MAIL_PORT;
            $this->mailer->setFrom(MAIL_FROM, MAIL_FROM_NAME);
            $this->mailer->isHTML(true);
            $this->mailer->CharSet = 'UTF-8';
            
        } catch (Exception $e) {
            error_log("Erreur configuration mailer: " . $e->getMessage());
        }
    }
    
    /**
     * Créer une notification système
     */
    public function createSystemNotification($user_id, $titre, $message, $type = 'info') {
        try {
            $sql = "INSERT INTO notifications (user_id, titre, message, type) 
                    VALUES (:user_id, :titre, :message, :type)";
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([
                ':user_id' => $user_id,
                ':titre' => $titre,
                ':message' => $message,
                ':type' => $type
            ]);
            
            if ($result) {
                $this->sendEmailNotification($user_id, $titre, $message);
            }
            
            return $result;
            
        } catch (PDOException $e) {
            error_log("Erreur création notification: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Créer une notification pour plusieurs utilisateurs
     */
    public function createBulkNotifications($user_ids, $titre, $message, $type = 'info') {
        $success = true;
        foreach ($user_ids as $user_id) {
            if (!$this->createSystemNotification($user_id, $titre, $message, $type)) {
                $success = false;
            }
        }
        return $success;
    }
    
    /**
     * Envoyer un email via Gmail SMTP
     */
    public function sendEmailNotification($user_id, $subject, $body) {
        try {
            // Récupérer l'email de l'utilisateur
            $sql = "SELECT email, nom, prenom FROM utilisateurs WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $user_id]);
            $user = $stmt->fetch();
            
            if (!$user) {
                return false;
            }
            
            // Configuration de l'email
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($user['email'], $user['prenom'] . ' ' . $user['nom']);
            $this->mailer->Subject = $subject;
            
            // Corps HTML
            $htmlBody = $this->getEmailTemplate($subject, $body);
            $this->mailer->Body = $htmlBody;
            
            // Corps texte brut
            $this->mailer->AltBody = strip_tags($body);
            
            // Envoyer
            $this->mailer->send();
            
            // Journaliser l'envoi
            $this->logEmail($user_id, $subject, $user['email']);
            
            return true;
            
        } catch (Exception $e) {
            error_log("Erreur envoi email: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Template d'email HTML
     */
    private function getEmailTemplate($title, $content) {
        return '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #007bff; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f8f9fa; }
                .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
                .button { display: inline-block; padding: 10px 20px; background-color: #007bff; 
                         color: white; text-decoration: none; border-radius: 5px; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h2>ULPGL-Goma - Suivi de Documents</h2>
                </div>
                <div class="content">
                    <h3>' . $title . '</h3>
                    <p>' . nl2br($content) . '</p>
                    <p>
                        <a href="' . BASE_URL . '/dashboard.php" class="button">
                            Accéder à mon espace
                        </a>
                    </p>
                </div>
                <div class="footer">
                    <p>Ce message est automatique, merci de ne pas y répondre.</p>
                    <p>&copy; ' . date('Y') . ' ULPGL-Goma. Tous droits réservés.</p>
                </div>
            </div>
        </body>
        </html>';
    }
    
    /**
     * Journaliser l'envoi d'email
     */
    private function logEmail($user_id, $subject, $email) {
        $sql = "INSERT INTO email_logs (user_id, subject, recipient_email, sent_at) 
                VALUES (:user_id, :subject, :email, NOW())";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':user_id' => $user_id,
            ':subject' => $subject,
            ':email' => $email
        ]);
    }
    
    /**
     * Marquer une notification comme lue
     */
    public function markAsRead($notification_id, $user_id) {
        $sql = "UPDATE notifications SET est_lu = TRUE 
                WHERE id = :id AND user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $notification_id,
            ':user_id' => $user_id
        ]);
    }
    
    /**
     * Marquer toutes les notifications comme lues
     */
    public function markAllAsRead($user_id) {
        $sql = "UPDATE notifications SET est_lu = TRUE 
                WHERE user_id = :user_id AND est_lu = FALSE";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':user_id' => $user_id]);
    }
    
    /**
     * Récupérer les notifications non lues
     */
    public function getUnreadNotifications($user_id) {
        $sql = "SELECT * FROM notifications 
                WHERE user_id = :user_id AND est_lu = FALSE 
                ORDER BY date_creation DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $user_id]);
        return $stmt->fetchAll();
    }
    
    /**
     * Récupérer toutes les notifications d'un utilisateur
     */
    public function getUserNotifications($user_id, $limit = 50) {
        $sql = "SELECT * FROM notifications 
                WHERE user_id = :user_id 
                ORDER BY date_creation DESC 
                LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Compter les notifications non lues
     */
    public function countUnread($user_id) {
        $sql = "SELECT COUNT(*) FROM notifications 
                WHERE user_id = :user_id AND est_lu = FALSE";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $user_id]);
        return $stmt->fetchColumn();
    }
    
    /**
     * Compter le total des notifications
     */
    public function countTotal($user_id) {
        $sql = "SELECT COUNT(*) FROM notifications 
                WHERE user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $user_id]);
        return $stmt->fetchColumn();
    }
    
    /**
     * Supprimer les anciennes notifications
     */
    public function cleanupOldNotifications($days = 30) {
        $sql = "DELETE FROM notifications 
                WHERE date_creation < DATE_SUB(NOW(), INTERVAL :days DAY)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':days' => $days]);
    }
}
?>