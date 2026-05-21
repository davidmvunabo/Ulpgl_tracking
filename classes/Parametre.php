<?php
require_once 'Database.php';

class Parametre {
    private $db;
    private $table = 'parametres';
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Récupérer la valeur d'un paramètre
     */
    public function get($cle, $default = null) {
        $sql = "SELECT valeur, type FROM {$this->table} WHERE cle = :cle";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':cle' => $cle]);
        $result = $stmt->fetch();
        
        if (!$result) {
            return $default;
        }
        
        // Convertir la valeur selon le type
        return $this->convertValue($result['valeur'], $result['type'], $default);
    }
    
    /**
     * Définir la valeur d'un paramètre
     */
    public function set($cle, $valeur, $type = 'text', $description = null) {
        try {
            $this->db->beginTransaction();
            
            // Vérifier si le paramètre existe
            $sql = "SELECT id FROM {$this->table} WHERE cle = :cle";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':cle' => $cle]);
            $parametre = $stmt->fetch();
            
            if ($parametre) {
                // Mise à jour
                $sql = "UPDATE {$this->table} SET valeur = :valeur, type = :type, description = :description, date_modif = NOW() WHERE id = :id";
                $stmt = $this->db->prepare($sql);
                $result = $stmt->execute([
                    ':valeur' => $this->serializeValue($valeur, $type),
                    ':type' => $type,
                    ':description' => $description,
                    ':id' => $parametre['id']
                ]);
            } else {
                // Création
                $sql = "INSERT INTO {$this->table} (cle, valeur, type, description, modifiable, date_modif) 
                        VALUES (:cle, :valeur, :type, :description, 1, NOW())";
                $stmt = $this->db->prepare($sql);
                $result = $stmt->execute([
                    ':cle' => $cle,
                    ':valeur' => $this->serializeValue($valeur, $type),
                    ':type' => $type,
                    ':description' => $description
                ]);
            }
            
            $this->db->commit();
            return $result;
            
        } catch (PDOException $e) {
            $this->db->rollBack();
            error_log("Erreur Parametre::set: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Récupérer tous les paramètres
     */
    public function getAll($modifiable = null) {
        $sql = "SELECT * FROM {$this->table}";
        
        if ($modifiable !== null) {
            $sql .= " WHERE modifiable = :modifiable";
        }
        
        $sql .= " ORDER BY cle";
        
        $stmt = $this->db->prepare($sql);
        
        if ($modifiable !== null) {
            $stmt->execute([':modifiable' => $modifiable]);
        } else {
            $stmt->execute();
        }
        
        $params = $stmt->fetchAll();
        
        // Convertir les valeurs
        return array_map(function($param) {
            $param['valeur'] = $this->convertValue($param['valeur'], $param['type']);
            return $param;
        }, $params);
    }
    
    /**
     * Supprimer un paramètre
     */
    public function delete($cle) {
        $sql = "DELETE FROM {$this->table} WHERE cle = :cle AND modifiable = 1";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':cle' => $cle]);
    }
    
    /**
     * Convertir la valeur selon le type
     */
    private function convertValue($valeur, $type, $default = null) {
        switch ($type) {
            case 'boolean':
                return filter_var($valeur, FILTER_VALIDATE_BOOLEAN);
            case 'number':
                return is_numeric($valeur) ? (float)$valeur : $default;
            case 'json':
                $decoded = json_decode($valeur, true);
                return $decoded !== null ? $decoded : $default;
            case 'array':
                return explode(',', $valeur);
            case 'text':
            default:
                return $valeur;
        }
    }
    
    /**
     * Sérialiser la valeur selon le type
     */
    private function serializeValue($valeur, $type) {
        switch ($type) {
            case 'json':
                return json_encode($valeur);
            case 'array':
                return implode(',', $valeur);
            case 'boolean':
                return $valeur ? 'true' : 'false';
            case 'number':
                return (string)$valeur;
            case 'text':
            default:
                return $valeur;
        }
    }
    
    /**
     * Récupérer les paramètres par module
     */
    public function getByModule($module) {
        $sql = "SELECT * FROM {$this->table} WHERE cle LIKE :module ORDER BY cle";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':module' => "$module.%"]);
        
        $params = $stmt->fetchAll();
        
        return array_map(function($param) {
            $param['valeur'] = $this->convertValue($param['valeur'], $param['type']);
            return $param;
        }, $params);
    }
    
    /**
     * Vérifier si un paramètre existe
     */
    public function exists($cle) {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE cle = :cle";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':cle' => $cle]);
        return $stmt->fetchColumn() > 0;
    }
    
    /**
     * Récupérer les paramètres modifiables
     */
    public function getModifiable() {
        return $this->getAll(true);
    }
}
?>