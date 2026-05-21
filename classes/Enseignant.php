<?php
require_once 'Database.php';

class Enseignant {
    private $db;
    private $table = 'enseignants';
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function create($data) {
        try {
            $sql = "INSERT INTO {$this->table} 
                    (nom, prenom, email, telephone, grade, specialite) 
                    VALUES 
                    (:nom, :prenom, :email, :telephone, :grade, :specialite)";
            
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([
                ':nom' => $data['nom'],
                ':prenom' => $data['prenom'],
                ':email' => $data['email'],
                ':telephone' => $data['telephone'] ?? null,
                ':grade' => $data['grade'] ?? null,
                ':specialite' => $data['specialite'] ?? null
            ]);
            
            if ($result) {
                return $this->db->lastInsertId();
            }
            return false;
            
        } catch (PDOException $e) {
            error_log("Erreur création enseignant: " . $e->getMessage());
            return false;
        }
    }
    
    public function getOrCreate($data) {
        // Vérifier si l'enseignant existe déjà par email
        $sql = "SELECT id FROM {$this->table} WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $data['email']]);
        $enseignant = $stmt->fetch();
        
        if ($enseignant) {
            return $enseignant['id'];
        }
        
        // Sinon, créer un nouvel enseignant
        return $this->create($data);
    }
    
    public function getById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    
    public function getAll($search = null) {
        if ($search) {
            $sql = "SELECT * FROM {$this->table} 
                    WHERE nom LIKE :search OR prenom LIKE :search OR email LIKE :search
                    ORDER BY nom, prenom";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':search' => "%$search%"]);
        } else {
            $sql = "SELECT * FROM {$this->table} ORDER BY nom, prenom";
            $stmt = $this->db->query($sql);
        }
        return $stmt->fetchAll();
    }
    
    public function update($id, $data) {
        $sql = "UPDATE {$this->table} 
                SET nom = :nom, prenom = :prenom, email = :email, 
                    telephone = :telephone, grade = :grade, specialite = :specialite
                WHERE id = :id";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':nom' => $data['nom'],
            ':prenom' => $data['prenom'],
            ':email' => $data['email'],
            ':telephone' => $data['telephone'] ?? null,
            ':grade' => $data['grade'] ?? null,
            ':specialite' => $data['specialite'] ?? null
        ]);
    }
}
?>