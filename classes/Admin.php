<?php
require_once 'Database.php';
require_once 'Audit.php';

class Admin {
    private $db;
    private $audit;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
        $this->audit = new Audit();
    }
    
    // ==================== GESTION DES UTILISATEURS ====================
    
    public function createUser($data, $created_by) {
        try {
            // Vérifications
            if ($this->userExists($data['matricule'], 'matricule')) {
                return ['success' => false, 'message' => 'Ce matricule existe déjà'];
            }
            
            if ($this->userExists($data['email'], 'email')) {
                return ['success' => false, 'message' => 'Cet email est déjà utilisé'];
            }
            
            // Générer un mot de passe aléatoire si non fourni
            if (empty($data['password'])) {
                $password = $this->generateRandomPassword();
                $data['password'] = $password;
            } else {
                $password = $data['password'];
            }
            
            $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => HASH_COST]);
            
            $sql = "INSERT INTO utilisateurs 
                    (matricule, nom, prenom, email, password, role_id, telephone, 
                     adresse, est_actif, created_by, date_activation, photo_profil) 
                    VALUES 
                    (:matricule, :nom, :prenom, :email, :password, :role_id, :telephone,
                     :adresse, :est_actif, :created_by, NOW(), :photo_profil)";
            
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([
                ':matricule' => $data['matricule'],
                ':nom' => $data['nom'],
                ':prenom' => $data['prenom'],
                ':email' => $data['email'],
                ':password' => $hashedPassword,
                ':role_id' => $data['role_id'],
                ':telephone' => $data['telephone'] ?? null,
                ':adresse' => $data['adresse'] ?? null,
                ':est_actif' => $data['est_actif'] ?? 1,
                ':created_by' => $created_by,
                ':photo_profil' => $data['photo_profil'] ?? null
            ]);
            
            if ($result) {
                $user_id = $this->db->lastInsertId();
                
                // Audit log
                $this->audit->log($created_by, 'user_create', "Création utilisateur #$user_id", [
                    'matricule' => $data['matricule'],
                    'email' => $data['email'],
                    'role_id' => $data['role_id']
                ]);
                
                // Envoyer email de bienvenue avec mot de passe
                $this->sendWelcomeEmail($data['email'], $data['prenom'], $data['matricule'], $password);
                
                return [
                    'success' => true,
                    'message' => 'Utilisateur créé avec succès',
                    'user_id' => $user_id,
                    'password' => $password // À ne montrer qu'une fois
                ];
            }
            
            return ['success' => false, 'message' => 'Erreur lors de la création'];
            
        } catch (PDOException $e) {
            error_log("Erreur création utilisateur: " . $e->getMessage());
            return ['success' => false, 'message' => 'Erreur technique'];
        }
    }
    
    public function updateUser($id, $data, $updated_by) {
        try {
            $sql = "UPDATE utilisateurs 
                    SET nom = :nom, prenom = :prenom, email = :email,
                        telephone = :telephone, adresse = :adresse,
                        role_id = :role_id, est_actif = :est_actif
                    WHERE id = :id";
            
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([
                ':id' => $id,
                ':nom' => $data['nom'],
                ':prenom' => $data['prenom'],
                ':email' => $data['email'],
                ':telephone' => $data['telephone'] ?? null,
                ':adresse' => $data['adresse'] ?? null,
                ':role_id' => $data['role_id'],
                ':est_actif' => $data['est_actif'] ?? 1
            ]);
            
            if ($result) {
                $this->audit->log($updated_by, 'user_update', "Modification utilisateur #$id", $data);
                
                return ['success' => true, 'message' => 'Utilisateur modifié avec succès'];
            }
            
            return ['success' => false, 'message' => 'Erreur lors de la modification'];
            
        } catch (PDOException $e) {
            error_log("Erreur modification utilisateur: " . $e->getMessage());
            return ['success' => false, 'message' => 'Erreur technique'];
        }
    }
    
    public function deleteUser($id, $deleted_by) {
        try {
            // Vérifier si l'utilisateur a des dépendances
            $checks = [
                'demandes' => "SELECT COUNT(*) FROM demandes WHERE etudiant_id = :id",
                'dossiers' => "SELECT COUNT(*) FROM dossiers_honoraires WHERE cree_par = :id",
                'validations' => "SELECT COUNT(*) FROM validations WHERE validateur_id = :id"
            ];
            
            foreach ($checks as $table => $sql) {
                $stmt = $this->db->prepare($sql);
                $stmt->execute([':id' => $id]);
                if ($stmt->fetchColumn() > 0) {
                    return ['success' => false, 'message' => "Impossible de supprimer : l'utilisateur a des enregistrements dans $table"];
                }
            }
            
            // Soft delete ou désactivation
            $sql = "UPDATE utilisateurs SET est_actif = 0, email = CONCAT(email, '_deleted_', id) WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([':id' => $id]);
            
            if ($result) {
                $this->audit->log($deleted_by, 'user_delete', "Suppression utilisateur #$id");
                return ['success' => true, 'message' => 'Utilisateur désactivé avec succès'];
            }
            
            return ['success' => false, 'message' => 'Erreur lors de la suppression'];
            
        } catch (PDOException $e) {
            error_log("Erreur suppression utilisateur: " . $e->getMessage());
            return ['success' => false, 'message' => 'Erreur technique'];
        }
    }
    
    public function blockUser($id, $blocked_by, $duree_minutes = 30) {
        try {
            $bloque_jusqua = date('Y-m-d H:i:s', strtotime("+$duree_minutes minutes"));
            
            $sql = "UPDATE utilisateurs SET est_actif = 0, bloque_jusqua = :bloque_jusqua WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([
                ':id' => $id,
                ':bloque_jusqua' => $bloque_jusqua
            ]);
            
            if ($result) {
                $this->audit->log($blocked_by, 'user_block', "Blocage utilisateur #$id jusqu'au $bloque_jusqua");
                return ['success' => true, 'message' => 'Utilisateur bloqué avec succès'];
            }
            
            return ['success' => false, 'message' => 'Erreur lors du blocage'];
            
        } catch (PDOException $e) {
            error_log("Erreur blocage utilisateur: " . $e->getMessage());
            return ['success' => false, 'message' => 'Erreur technique'];
        }
    }
    
    public function unblockUser($id, $unblocked_by) {
        try {
            $sql = "UPDATE utilisateurs SET est_actif = 1, bloque_jusqua = NULL, tentative_connexion = 0 WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([':id' => $id]);
            
            if ($result) {
                $this->audit->log($unblocked_by, 'user_unblock', "Déblocage utilisateur #$id");
                return ['success' => true, 'message' => 'Utilisateur débloqué avec succès'];
            }
            
            return ['success' => false, 'message' => 'Erreur lors du déblocage'];
            
        } catch (PDOException $e) {
            error_log("Erreur déblocage utilisateur: " . $e->getMessage());
            return ['success' => false, 'message' => 'Erreur technique'];
        }
    }
    
    public function resetPassword($id, $reset_by) {
        try {
            $new_password = $this->generateRandomPassword();
            $hashedPassword = password_hash($new_password, PASSWORD_BCRYPT, ['cost' => HASH_COST]);
            
            $sql = "UPDATE utilisateurs SET password = :password WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([
                ':id' => $id,
                ':password' => $hashedPassword
            ]);
            
            if ($result) {
                // Récupérer l'email de l'utilisateur
                $sql = "SELECT email, prenom FROM utilisateurs WHERE id = :id";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([':id' => $id]);
                $user = $stmt->fetch();
                
                // Envoyer email avec nouveau mot de passe
                $this->sendPasswordResetEmail($user['email'], $user['prenom'], $new_password);
                
                $this->audit->log($reset_by, 'user_password_reset', "Réinitialisation mot de passe #$id");
                
                return [
                    'success' => true,
                    'message' => 'Mot de passe réinitialisé avec succès',
                    'password' => $new_password
                ];
            }
            
            return ['success' => false, 'message' => 'Erreur lors de la réinitialisation'];
            
        } catch (PDOException $e) {
            error_log("Erreur reset password: " . $e->getMessage());
            return ['success' => false, 'message' => 'Erreur technique'];
        }
    }
    
    public function getOneUser($id) {
        $sql = "SELECT u.*, r.nom as role_nom, r.id as role_id
                FROM utilisateurs u
                JOIN roles r ON u.role_id = r.id
                WHERE u.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    
    public function getAllUsers($filters = []) {
        $sql = "SELECT u.*, r.nom as role_nom, r.id as role_id,
                       creator.nom as creator_nom, creator.prenom as creator_prenom
                FROM utilisateurs u
                JOIN roles r ON u.role_id = r.id
                LEFT JOIN utilisateurs creator ON u.created_by = creator.id
                WHERE 1=1";
        
        $params = [];
        
        if (!empty($filters['role'])) {
            $sql .= " AND r.nom = :role";
            $params[':role'] = $filters['role'];
        }
        
        if (isset($filters['est_actif'])) {
            $sql .= " AND u.est_actif = :est_actif";
            $params[':est_actif'] = $filters['est_actif'];
        }
        
        if (!empty($filters['search'])) {
            $sql .= " AND (u.nom LIKE :search OR u.prenom LIKE :search OR u.email LIKE :search OR u.matricule LIKE :search)";
            $params[':search'] = "%{$filters['search']}%";
        }
        
        $sql .= " ORDER BY u.date_creation DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    private function userExists($value, $field) {
        $sql = "SELECT id FROM utilisateurs WHERE $field = :value";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':value' => $value]);
        return $stmt->fetch() !== false;
    }
    
    private function generateRandomPassword($length = 10) {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()';
        return substr(str_shuffle($chars), 0, $length);
    }
    
    private function sendWelcomeEmail($email, $prenom, $matricule, $password) {
        $subject = "Bienvenue sur ADUL - Vos identifiants de connexion";
        $message = "
        <html>
        <body>
            <h2>Bienvenue sur la plateforme de suivi de documents</h2>
            <p>Bonjour $prenom,</p>
            <p>Votre compte a été créé avec succès. Voici vos identifiants de connexion :</p>
            <ul>
                <li><strong>Matricule :</strong> $matricule</li>
                <li><strong>Mot de passe temporaire :</strong> $password</li>
            </ul>
            <p>Nous vous recommandons de changer votre mot de passe lors de votre première connexion.</p>
            <p><a href='" . BASE_URL . "/login.php' style='background-color: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Se connecter</a></p>
            <p>Cordialement,<br>L'équipe ULPGL-Goma</p>
        </body>
        </html>
        ";
        
        return $this->sendEmail($email, $subject, $message);
    }
    
    private function sendPasswordResetEmail($email, $prenom, $new_password) {
        $subject = "ULPGL-Goma - Réinitialisation de votre mot de passe";
        $message = "
        <html>
        <body>
            <h2>Réinitialisation de mot de passe</h2>
            <p>Bonjour $prenom,</p>
            <p>Votre mot de passe a été réinitialisé par l'administrateur.</p>
            <p><strong>Nouveau mot de passe :</strong> $new_password</p>
            <p>Nous vous recommandons de changer ce mot de passe dès votre prochaine connexion.</p>
            <p><a href='" . BASE_URL . "/login.php' style='background-color: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Se connecter</a></p>
            <p>Cordialement,<br>L'équipe ULPGL-Goma</p>
        </body>
        </html>
        ";
        
        return $this->sendEmail($email, $subject, $message);
    }
    
    private function sendEmail($to, $subject, $htmlBody) {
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
            $mail->addAddress($to);
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $htmlBody;
            
            $mail->send();
            return true;
            
        } catch (Exception $e) {
            error_log("Erreur envoi email: " . $e->getMessage());
            return false;
        }
    }
    
    // ==================== GESTION DES RÔLES ET PERMISSIONS ====================
    
    // ==================== STATISTIQUES ====================
    
    public function countUsers($filters = []) {
        $sql = "SELECT COUNT(*) FROM utilisateurs WHERE 1=1";
        $params = [];
        
        if (isset($filters['est_actif'])) {
            $sql .= " AND est_actif = :est_actif";
            $params[':est_actif'] = $filters['est_actif'];
        }
        
        if (isset($filters['date']) && $filters['date'] === 'today') {
            $sql .= " AND DATE(date_creation) = CURDATE()";
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }
    
    public function countDemandes($filters = []) {
        $sql = "SELECT COUNT(*) FROM demandes WHERE 1=1";
        $params = [];
        
        if (!empty($filters['statut'])) {
            if ($filters['statut'] === 'en_cours') {
                $sql .= " AND statut NOT IN ('finalise', 'rejete')";
            } else {
                $sql .= " AND statut = :statut";
                $params[':statut'] = $filters['statut'];
            }
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }
    
    public function countHonoraires($filters = []) {
        $sql = "SELECT COUNT(*) FROM dossiers_honoraires WHERE 1=1";
        $params = [];
        
        if (!empty($filters['statut'])) {
            $sql .= " AND statut = :statut";
            $params[':statut'] = $filters['statut'];
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }
    
    public function sumHonoraires() {
        $sql = "SELECT SUM(prix_total) FROM dossiers_honoraires";
        $stmt = $this->db->query($sql);
        return $stmt->fetchColumn() ?: 0;
    }
    
    // ==================== GESTION DES RÔLES ET PERMISSIONS ====================
    
    public function getAllRoles() {
        $sql = "SELECT r.*, COUNT(u.id) as nb_users 
                FROM roles r
                LEFT JOIN utilisateurs u ON r.id = u.role_id
                GROUP BY r.id
                ORDER BY r.id";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    public function createRole($nom, $description) {
        try {
            $sql = "INSERT INTO roles (nom, description) VALUES (:nom, :description)";
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([
                ':nom' => $nom,
                ':description' => $description
            ]);
            
            if ($result) {
                return [
                    'success' => true,
                    'message' => 'Rôle créé avec succès',
                    'role_id' => $this->db->lastInsertId()
                ];
            }
            
            return ['success' => false, 'message' => 'Erreur lors de la création'];
            
        } catch (PDOException $e) {
            error_log("Erreur création rôle: " . $e->getMessage());
            return ['success' => false, 'message' => 'Erreur technique'];
        }
    }
    
    public function updateRole($id, $nom, $description) {
        try {
            $sql = "UPDATE roles SET nom = :nom, description = :description WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([
                ':id' => $id,
                ':nom' => $nom,
                ':description' => $description
            ]);
            
            if ($result) {
                return ['success' => true, 'message' => 'Rôle modifié avec succès'];
            }
            
            return ['success' => false, 'message' => 'Erreur lors de la modification'];
            
        } catch (PDOException $e) {
            error_log("Erreur modification rôle: " . $e->getMessage());
            return ['success' => false, 'message' => 'Erreur technique'];
        }
    }
    
    public function deleteRole($id) {
        try {
            // Vérifier si des utilisateurs sont associés
            $sql = "SELECT COUNT(*) FROM utilisateurs WHERE role_id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $id]);
            if ($stmt->fetchColumn() > 0) {
                return ['success' => false, 'message' => 'Impossible de supprimer : des utilisateurs sont associés à ce rôle'];
            }
            
            $sql = "DELETE FROM roles WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([':id' => $id]);
            
            if ($result) {
                return ['success' => true, 'message' => 'Rôle supprimé avec succès'];
            }
            
            return ['success' => false, 'message' => 'Erreur lors de la suppression'];
            
        } catch (PDOException $e) {
            error_log("Erreur suppression rôle: " . $e->getMessage());
            return ['success' => false, 'message' => 'Erreur technique'];
        }
    }
    
    public function getAllPermissions() {
        $sql = "SELECT * FROM permissions ORDER BY module, nom";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    public function getRolePermissions($role_id) {
        $sql = "SELECT p.* 
                FROM permissions p
                JOIN role_permissions rp ON p.id = rp.permission_id
                WHERE rp.role_id = :role_id
                ORDER BY p.module, p.nom";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':role_id' => $role_id]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    
    public function updateRolePermissions($role_id, $permission_ids) {
        try {
            $this->db->beginTransaction();
            
            // Supprimer les anciennes permissions
            $sql = "DELETE FROM role_permissions WHERE role_id = :role_id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':role_id' => $role_id]);
            
            // Ajouter les nouvelles permissions
            if (!empty($permission_ids)) {
                $sql = "INSERT INTO role_permissions (role_id, permission_id) VALUES ";
                $values = [];
                $params = [];
                
                foreach ($permission_ids as $index => $perm_id) {
                    $values[] = "(:role_id, :perm_$index)";
                    $params[":perm_$index"] = $perm_id;
                }
                
                $sql .= implode(', ', $values);
                $params[':role_id'] = $role_id;
                
                $stmt = $this->db->prepare($sql);
                $stmt->execute($params);
            }
            
            $this->db->commit();
            return ['success' => true, 'message' => 'Permissions mises à jour avec succès'];
            
        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Erreur mise à jour permissions: " . $e->getMessage());
            return ['success' => false, 'message' => 'Erreur technique'];
        }
    }
}
?>