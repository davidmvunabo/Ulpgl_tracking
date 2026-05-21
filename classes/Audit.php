<?php
require_once 'Database.php';

class Audit {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function log($user_id, $action, $description, $details = null) {
        try {
            $sql = "INSERT INTO logs (user_id, action, description, details, ip_address, user_agent) 
                    VALUES (:user_id, :action, :description, :details, :ip, :ua)";
            
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':user_id' => $user_id,
                ':action' => $action,
                ':description' => $description,
                ':details' => $details ? json_encode($details, JSON_UNESCAPED_UNICODE) : null,
                ':ip' => $_SERVER['REMOTE_ADDR'] ?? null,
                ':ua' => $_SERVER['HTTP_USER_AGENT'] ?? null
            ]);
            
        } catch (PDOException $e) {
            error_log("Erreur audit log: " . $e->getMessage());
            return false;
        }
    }
    
    public function getLogs($filters = [], $limit = 100, $offset = 0) {
        $sql = "SELECT l.*, u.nom, u.prenom, u.matricule 
                FROM logs l
                LEFT JOIN utilisateurs u ON l.user_id = u.id
                WHERE 1=1";
        
        $params = [];
        
        if (!empty($filters['user_id'])) {
            $sql .= " AND l.user_id = :user_id";
            $params[':user_id'] = $filters['user_id'];
        }
        
        if (!empty($filters['action'])) {
            $sql .= " AND l.action LIKE :action";
            $params[':action'] = "%{$filters['action']}%";
        }
        
        if (!empty($filters['date_debut'])) {
            $sql .= " AND l.date_log >= :date_debut";
            $params[':date_debut'] = $filters['date_debut'];
        }
        
        if (!empty($filters['date_fin'])) {
            $sql .= " AND l.date_log <= :date_fin";
            $params[':date_fin'] = $filters['date_fin'];
        }
        
        $sql .= " ORDER BY l.date_log DESC LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function getStats() {
        $stats = [];
        
        // Nombre total de logs
        $sql = "SELECT COUNT(*) FROM logs";
        $stmt = $this->db->query($sql);
        $stats['total'] = $stmt->fetchColumn();
        
        // Logs par action
        $sql = "SELECT action, COUNT(*) as nb FROM logs GROUP BY action ORDER BY nb DESC LIMIT 10";
        $stmt = $this->db->query($sql);
        $stats['par_action'] = $stmt->fetchAll();
        
        // Logs par jour (7 derniers jours)
        $sql = "SELECT DATE(date_log) as jour, COUNT(*) as nb 
                FROM logs 
                WHERE date_log >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                GROUP BY DATE(date_log)
                ORDER BY jour DESC";
        $stmt = $this->db->query($sql);
        $stats['par_jour'] = $stmt->fetchAll();
        
        // Utilisateurs les plus actifs
        $sql = "SELECT u.nom, u.prenom, COUNT(*) as nb 
                FROM logs l
                JOIN utilisateurs u ON l.user_id = u.id
                GROUP BY l.user_id
                ORDER BY nb DESC
                LIMIT 5";
        $stmt = $this->db->query($sql);
        $stats['top_users'] = $stmt->fetchAll();
        
        return $stats;
    }
    
    public function cleanup($days = 90) {
        $sql = "DELETE FROM logs WHERE date_log < DATE_SUB(NOW(), INTERVAL :days DAY)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':days' => $days]);
    }
    
    public function export($format = 'csv', $filters = []) {
        $logs = $this->getLogs($filters, 10000, 0);
        
        switch ($format) {
            case 'csv':
                return $this->exportToCSV($logs);
            case 'json':
                return $this->exportToJSON($logs);
            default:
                return false;
        }
    }
    
    private function exportToCSV($logs) {
        $filename = 'logs_' . date('Y-m-d_His') . '.csv';
        $handle = fopen('php://temp', 'w');
        
        // En-têtes
        fputcsv($handle, ['Date', 'Utilisateur', 'Action', 'Description', 'IP', 'User Agent']);
        
        // Données
        foreach ($logs as $log) {
            fputcsv($handle, [
                $log['date_log'],
                ($log['prenom'] ?? '') . ' ' . ($log['nom'] ?? 'Système'),
                $log['action'],
                $log['description'],
                $log['ip_address'],
                $log['user_agent']
            ]);
        }
        
        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);
        
        return [
            'filename' => $filename,
            'content' => $content,
            'type' => 'text/csv'
        ];
    }
    
    private function exportToJSON($logs) {
        $filename = 'logs_' . date('Y-m-d_His') . '.json';
        
        return [
            'filename' => $filename,
            'content' => json_encode($logs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            'type' => 'application/json'
        ];
    }
}
?>