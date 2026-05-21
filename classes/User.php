<?php
require_once 'Database.php';

class User {
    private $db;
    private $table = 'utilisateurs';
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function login($matricule, $password) {
        try {
            $sql = "SELECT u.*, r.nom as role_nom 
                    FROM {$this->table} u
                    JOIN roles r ON u.role_id = r.id
                    WHERE u.matricule = :matricule";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':matricule' => $matricule]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['matricule'] = $user['matricule'];
                $_SESSION['nom'] = $user['nom'];
                $_SESSION['prenom'] = $user['prenom'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role_nom'];
                $_SESSION['role_id'] = $user['role_id'];
                $_SESSION['logged_in'] = true;
                $_SESSION['login_time'] = time();
                
                // Mettre à jour la dernière connexion
                $this->updateLastLogin($user['id']);
                
                return true;
            }
            
            return false;
            
        } catch (PDOException $e) {
            error_log("Erreur de connexion: " . $e->getMessage());
            return false;
        }
    }
    
    private function updateLastLogin($user_id) {
        $sql = "UPDATE {$this->table} SET derniere_connexion = NOW() WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $user_id]);
    }
    
    public function register($data) {
        try {
            // Vérifier si le matricule existe déjà
            if ($this->matriculeExists($data['matricule'])) {
                return ['success' => false, 'message' => 'Ce matricule existe déjà'];
            }
            
            // Vérifier si l'email existe déjà
            if ($this->emailExists($data['email'])) {
                return ['success' => false, 'message' => 'Cet email est déjà utilisé'];
            }
            
            // Hasher le mot de passe
            $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => HASH_COST]);
            
            $sql = "INSERT INTO {$this->table} 
                    (matricule, nom, prenom, email, password, role_id, telephone, adresse) 
                    VALUES 
                    (:matricule, :nom, :prenom, :email, :password, :role_id, :telephone, :adresse)";
            
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([
                ':matricule' => $data['matricule'],
                ':nom' => $data['nom'],
                ':prenom' => $data['prenom'],
                ':email' => $data['email'],
                ':password' => $hashedPassword,
                ':role_id' => $data['role_id'] ?? ROLE_ETUDIANT,
                ':telephone' => $data['telephone'] ?? null,
                ':adresse' => $data['adresse'] ?? null
            ]);
            
            if ($result) {
                return ['success' => true, 'message' => 'Inscription réussie', 'user_id' => $this->db->lastInsertId()];
            }
            
            return ['success' => false, 'message' => 'Erreur lors de l\'inscription'];
            
        } catch (PDOException $e) {
            error_log("Erreur d'inscription: " . $e->getMessage());
            return ['success' => false, 'message' => 'Erreur technique'];
        }
    }
    
    public function matriculeExists($matricule) {
        $sql = "SELECT id FROM {$this->table} WHERE matricule = :matricule";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':matricule' => $matricule]);
        return $stmt->fetch() !== false;
    }
    
    public function emailExists($email) {
        $sql = "SELECT id FROM {$this->table} WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);
        return $stmt->fetch() !== false;
    }
    
    public function getUserById($id) {
        $sql = "SELECT u.*, r.nom as role_nom 
                FROM {$this->table} u
                JOIN roles r ON u.role_id = r.id
                WHERE u.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    
    public function updateProfile($id, $data) {
        try {
            $sql = "UPDATE {$this->table} 
                    SET nom = :nom, prenom = :prenom, telephone = :telephone, 
                        adresse = :adresse, email = :email
                    WHERE id = :id";
            
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':id' => $id,
                ':nom' => $data['nom'],
                ':prenom' => $data['prenom'],
                ':telephone' => $data['telephone'],
                ':adresse' => $data['adresse'],
                ':email' => $data['email']
            ]);
            
        } catch (PDOException $e) {
            error_log("Erreur mise à jour profil: " . $e->getMessage());
            return false;
        }
    }
    
    public function changePassword($id, $old_password, $new_password) {
        try {
            // Vérifier l'ancien mot de passe
            $sql = "SELECT password FROM {$this->table} WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $id]);
            $user = $stmt->fetch();
            
            if (!password_verify($old_password, $user['password'])) {
                return ['success' => false, 'message' => 'Ancien mot de passe incorrect'];
            }
            
            // Mettre à jour le mot de passe
            $hashedPassword = password_hash($new_password, PASSWORD_BCRYPT, ['cost' => HASH_COST]);
            $sql = "UPDATE {$this->table} SET password = :password WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $id, ':password' => $hashedPassword]);
            
            return ['success' => true, 'message' => 'Mot de passe modifié avec succès'];
            
        } catch (PDOException $e) {
            error_log("Erreur changement mot de passe: " . $e->getMessage());
            return ['success' => false, 'message' => 'Erreur technique'];
        }
    }
    
    public function getAllUsers($role = null) {
        $sql = "SELECT u.*, r.nom as role_nom 
                FROM {$this->table} u
                JOIN roles r ON u.role_id = r.id";
        
        if ($role) {
            $sql .= " WHERE r.nom = :role";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':role' => $role]);
        } else {
            $stmt = $this->db->query($sql);
        }
        
        return $stmt->fetchAll();
    }
    
    public function logout() {
        session_unset();
        session_destroy();
        return true;
    }
}
?>