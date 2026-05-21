<?php
// Script pour vérifier la configuration MySQL
require_once 'config/database.php';
require_once 'classes/Database.php';

echo "<h1>Configuration MySQL du serveur</h1>";

try {
    $db = Database::getInstance()->getConnection();
    
    // Vérifier le mode SQL
    $stmt = $db->query("SELECT @@sql_mode");
    $sqlMode = $stmt->fetchColumn();
    
    echo "<h2>Mode SQL</h2>";
    echo "<p>" . $sqlMode . "</p>";
    
    // Vérifier les variables de configuration liées à l'autocommit
    $stmt = $db->query("SELECT @@autocommit");
    $autocommit = $stmt->fetchColumn();
    
    echo "<h2>Autocommit</h2>";
    echo "<p>" . ($autocommit ? "Activé" : "Désactivé") . "</p>";
    
    // Vérifier le moteur de stockage par défaut
    $stmt = $db->query("SELECT @@default_storage_engine");
    $defaultEngine = $stmt->fetchColumn();
    
    echo "<h2>Moteur de stockage par défaut</h2>";
    echo "<p>" . $defaultEngine . "</p>";
    
    // Vérifier le chiffrement des tables
    $stmt = $db->query("SHOW TABLE STATUS LIKE 'demandes'");
    $tableInfo = $stmt->fetch();
    
    if ($tableInfo) {
        echo "<h2>Informations sur la table 'demandes'</h2>";
        echo "<p><strong>Moteur:</strong> " . $tableInfo['Engine'] . "</p>";
        echo "<p><strong>Taille:</strong> " . round($tableInfo['Data_length'] / 1024) . " KB</p>";
        echo "<p><strong>Index:</strong> " . round($tableInfo['Index_length'] / 1024) . " KB</p>";
        echo "<p><strong>Collation:</strong> " . $tableInfo['Collation'] . "</p>";
    }
    
    // Vérifier la structure des tables
    echo "<h2>Structure des tables</h2>";
    
    $tables = ['demandes', 'dossiers_honoraires', 'enseignants', 'utilisateurs', 'validations', 'validations_honoraires'];
    
    foreach ($tables as $table) {
        $stmt = $db->query("DESCRIBE $table");
        $columns = $stmt->fetchAll();
        
        echo "<h3>Table '$table'</h3>";
        
        if (empty($columns)) {
            echo "<p style='color: red;'>Table '$table' n'existe pas</p>";
            continue;
        }
        
        echo "<table border='1' style='border-collapse: collapse; width: 100%; margin-top: 10px;'>";
        echo "<tr><th>Champ</th><th>Type</th><th>Null</th><th>Clef</th><th>Default</th><th>Extra</th></tr>";
        
        foreach ($columns as $column) {
            echo "<tr>";
            echo "<td>" . $column['Field'] . "</td>";
            echo "<td>" . $column['Type'] . "</td>";
            echo "<td>" . $column['Null'] . "</td>";
            echo "<td>" . $column['Key'] . "</td>";
            echo "<td>" . $column['Default'] . "</td>";
            echo "<td>" . $column['Extra'] . "</td>";
            echo "</tr>";
        }
        
        echo "</table>";
        echo "<hr>";
    }
    
    // Vérifier les données récentes
    echo "<h2>Données récentes</h2>";
    
    $stmt = $db->query("SELECT d.*, u.nom, u.prenom 
                       FROM demandes d 
                       JOIN utilisateurs u ON d.etudiant_id = u.id 
                       ORDER BY d.date_soumission DESC LIMIT 10");
    $demandes = $stmt->fetchAll();
    
    if (!empty($demandes)) {
        echo "<h3>10 dernières demandes</h3>";
        echo "<table border='1' style='border-collapse: collapse; width: 100%; margin-top: 10px;'>";
        echo "<tr><th>ID</th><th>Référence</th><th>Étudiant</th><th>Statut</th><th>Date</th></tr>";
        
        foreach ($demandes as $demande) {
            echo "<tr>";
            echo "<td>" . $demande['id'] . "</td>";
            echo "<td>" . $demande['reference'] . "</td>";
            echo "<td>" . $demande['prenom'] . " " . $demande['nom'] . "</td>";
            echo "<td>" . $demande['statut'] . "</td>";
            echo "<td>" . date('d/m/Y H:i', strtotime($demande['date_soumission'])) . "</td>";
            echo "</tr>";
        }
        
        echo "</table>";
    }
    
    $stmt = $db->query("SELECT dh.*, e.nom, e.prenom, u.nom as createur_nom, u.prenom as createur_prenom 
                       FROM dossiers_honoraires dh 
                       JOIN enseignants e ON dh.enseignant_id = e.id 
                       JOIN utilisateurs u ON dh.cree_par = u.id 
                       ORDER BY dh.date_creation DESC LIMIT 10");
    $dossiers = $stmt->fetchAll();
    
    if (!empty($dossiers)) {
        echo "<h3>10 derniers dossiers honoraires</h3>";
        echo "<table border='1' style='border-collapse: collapse; width: 100%; margin-top: 10px;'>";
        echo "<tr><th>ID</th><th>Référence</th><th>Enseignant</th><th>Créé par</th><th>Statut</th><th>Date</th></tr>";
        
        foreach ($dossiers as $dossier) {
            echo "<tr>";
            echo "<td>" . $dossier['id'] . "</td>";
            echo "<td>" . $dossier['reference'] . "</td>";
            echo "<td>" . $dossier['prenom'] . " " . $dossier['nom'] . "</td>";
            echo "<td>" . $dossier['createur_prenom'] . " " . $dossier['createur_nom'] . "</td>";
            echo "<td>" . $dossier['statut'] . "</td>";
            echo "<td>" . date('d/m/Y H:i', strtotime($dossier['date_creation'])) . "</td>";
            echo "</tr>";
        }
        
        echo "</table>";
    }
    
    // Vérifier les logs de l'application
    echo "<h2>Logs de l'application</h2>";
    
    $errorLogPath = $_SERVER['DOCUMENT_ROOT'] . '/error_log';
    if (file_exists($errorLogPath)) {
        $logContent = file_get_contents($errorLogPath);
        $logLines = explode("\n", $logContent);
        
        echo "<h3>Dernieres entrées du error_log</h3>";
        echo "<textarea style='width: 100%; height: 200px; font-family: monospace;' readonly>";
        
        for ($i = max(0, count($logLines) - 20); $i < count($logLines); $i++) {
            if (!empty(trim($logLines[$i]))) {
                echo $logLines[$i] . "\n";
            }
        }
        
        echo "</textarea>";
    } else {
        echo "<p>Fichier error_log introuvable</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Erreur: " . $e->getMessage() . "</p>";
    error_log("Erreur vérification MySQL: " . $e->getMessage());
}
