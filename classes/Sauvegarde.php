<?php
require_once 'Database.php';

class Sauvegarde {
    private $db;
    private $table = 'sauvegardes';
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Créer une sauvegarde de la base de données
     */
    public function creer($type = 'manuelle', $created_by = null, $commentaire = null) {
        try {
            $this->db->beginTransaction();
            
            // Configuration
            $backupDir = $this->getBackupDirectory();
            $filename = 'backup_' . date('Y-m-d_H-i-s') . '.sql.gz';
            $chemin = $backupDir . DIRECTORY_SEPARATOR . $filename;
            
            // Vérifier le répertoire de sauvegarde
            if (!is_dir($backupDir)) {
                mkdir($backupDir, 0755, true);
            }
            
            // Créer la sauvegarde
            $this->createDatabaseBackup($chemin);
            
            // Enregistrer dans la base de données
            $sql = "INSERT INTO {$this->table} 
                    (nom_fichier, chemin, taille, type, statut, commentaire, created_by) 
                    VALUES 
                    (:nom_fichier, :chemin, :taille, :type, 'termine', :commentaire, :created_by)";
                    
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([
                ':nom_fichier' => $filename,
                ':chemin' => $chemin,
                ':taille' => filesize($chemin),
                ':type' => $type,
                ':commentaire' => $commentaire,
                ':created_by' => $created_by
            ]);
            
            // Nettoyer les anciennes sauvegardes
            $this->cleanupOldBackups();
            
            $this->db->commit();
            return [
                'success' => true,
                'message' => 'Sauvegarde créée avec succès',
                'filename' => $filename,
                'chemin' => $chemin,
                'taille' => filesize($chemin)
            ];
            
        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Erreur Sauvegarde::creer: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erreur lors de la création de la sauvegarde: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Restaurer une sauvegarde
     */
    public function restaurer($id, $restored_by = null) {
        try {
            $this->db->beginTransaction();
            
            // Récupérer les informations de la sauvegarde
            $sql = "SELECT * FROM {$this->table} WHERE id = :id AND statut = 'termine'";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $id]);
            $sauvegarde = $stmt->fetch();
            
            if (!$sauvegarde) {
                throw new Exception("Sauvegarde non trouvée ou invalide");
            }
            
            // Vérifier que le fichier existe
            if (!file_exists($sauvegarde['chemin'])) {
                throw new Exception("Fichier de sauvegarde introuvable");
            }
            
            // Restaurer la base de données
            $this->restoreDatabaseBackup($sauvegarde['chemin']);
            
            // Marquer la sauvegarde comme utilisée
            $sql = "UPDATE {$this->table} SET statut = 'restaure' WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $id]);
            
            $this->db->commit();
            return [
                'success' => true,
                'message' => 'Sauvegarde restaurée avec succès'
            ];
            
        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Erreur Sauvegarde::restaurer: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erreur lors de la restauration: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Supprimer une sauvegarde
     */
    public function supprimer($id) {
        try {
            $this->db->beginTransaction();
            
            // Récupérer les informations de la sauvegarde
            $sql = "SELECT * FROM {$this->table} WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $id]);
            $sauvegarde = $stmt->fetch();
            
            if (!$sauvegarde) {
                throw new Exception("Sauvegarde non trouvée");
            }
            
            // Supprimer le fichier
            if (file_exists($sauvegarde['chemin'])) {
                unlink($sauvegarde['chemin']);
            }
            
            // Supprimer de la base de données
            $sql = "DELETE FROM {$this->table} WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $id]);
            
            $this->db->commit();
            return [
                'success' => true,
                'message' => 'Sauvegarde supprimée avec succès'
            ];
            
        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Erreur Sauvegarde::supprimer: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erreur lors de la suppression: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Récupérer toutes les sauvegardes
     */
    public function getAll($filters = []) {
        $sql = "SELECT s.*, u.nom, u.prenom 
                FROM {$this->table} s
                LEFT JOIN utilisateurs u ON s.created_by = u.id";
                
        $params = [];
        
        if (!empty($filters['type'])) {
            $sql .= " WHERE s.type = :type";
            $params[':type'] = $filters['type'];
        }
        
        $sql .= " ORDER BY s.date_creation DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Récupérer une sauvegarde par ID
     */
    public function getById($id) {
        $sql = "SELECT s.*, u.nom, u.prenom 
                FROM {$this->table} s
                LEFT JOIN utilisateurs u ON s.created_by = u.id
                WHERE s.id = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    
    /**
     * Créer une sauvegarde SQL
     */
    private function createDatabaseBackup($chemin) {
        $host = DB_HOST;
        $dbname = DB_NAME;
        $user = DB_USER;
        $password = DB_PASS;
        
        $command = "mysqldump -h $host -u $user" . ($password ? " -p$password" : "") . " $dbname | gzip > $chemin";
        
        $output = [];
        $return_var = 0;
        exec($command, $output, $return_var);
        
        if ($return_var !== 0) {
            throw new Exception("Erreur lors de la création de la sauvegarde: " . implode("\n", $output));
        }
    }
    
    /**
     * Restaurer une sauvegarde SQL
     */
    private function restoreDatabaseBackup($chemin) {
        $host = DB_HOST;
        $dbname = DB_NAME;
        $user = DB_USER;
        $password = DB_PASS;
        
        $command = "gunzip < $chemin | mysql -h $host -u $user" . ($password ? " -p$password" : "") . " $dbname";
        
        $output = [];
        $return_var = 0;
        exec($command, $output, $return_var);
        
        if ($return_var !== 0) {
            throw new Exception("Erreur lors de la restauration: " . implode("\n", $output));
        }
    }
    
    /**
     * Nettoyer les anciennes sauvegardes
     */
    private function cleanupOldBackups() {
        // Récupérer la configuration
        $parametre = new Parametre();
        $maxBackups = $parametre->get('backup.auto_conserver', 30);
        
        if (!$maxBackups) {
            return;
        }
        
        // Récupérer les sauvegardes à conserver
        $sql = "SELECT id, chemin FROM {$this->table} 
                WHERE type = 'automatique' 
                ORDER BY date_creation DESC 
                LIMIT $maxBackups, 1000";
        
        $stmt = $this->db->query($sql);
        $oldBackups = $stmt->fetchAll();
        
        foreach ($oldBackups as $backup) {
            if (file_exists($backup['chemin'])) {
                unlink($backup['chemin']);
            }
            
            $sql = "DELETE FROM {$this->table} WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $backup['id']]);
        }
    }
    
    /**
     * Obtenir le répertoire de sauvegarde
     */
    private function getBackupDirectory() {
        $parametre = new Parametre();
        $backupDir = $parametre->get('backup.chemin', 'backups');
        
        // Assurer le chemin absolu
        if (!is_dir($backupDir) && !is_dir(__DIR__ . '/../' . $backupDir)) {
            $backupDir = __DIR__ . '/../backups';
        }
        
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }
        
        return $backupDir;
    }
    
    /**
     * Récupérer les statistiques de sauvegarde
     */
    public function getStats() {
        $sql = "SELECT 
                    COUNT(*) as total,
                    COUNT(CASE WHEN type = 'automatique' THEN 1 END) as automatiques,
                    COUNT(CASE WHEN type = 'manuelle' THEN 1 END) as manuelles,
                    COUNT(CASE WHEN statut = 'termine' THEN 1 END) as terminees,
                    COUNT(CASE WHEN statut = 'en_cours' THEN 1 END) as encours,
                    COUNT(CASE WHEN statut = 'echoue' THEN 1 END) as echouees,
                    MAX(date_creation) as derniere,
                    SUM(taille) as taille_totale
                FROM {$this->table}";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetch();
    }
    
    /**
     * Vérifier l'espace disponible pour les sauvegardes
     */
    public function checkAvailableSpace() {
        $backupDir = $this->getBackupDirectory();
        $stat = disk_free_space($backupDir);
        
        return [
            'disponible' => $stat,
            'formate' => $this->formatBytes($stat)
        ];
    }
    
    /**
     * Formater la taille des fichiers
     */
    private function formatBytes($bytes, $precision = 2) {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
}
?>