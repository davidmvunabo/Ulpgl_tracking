<?php
/**
 * Script d'installation de la base de données ULPGL Document Tracking
 * Exécute le script SQL pour créer la base de données et les données initiales
 */

// Configuration de la connexion root (à adapter selon votre environnement)
$rootConfig = [
    'host' => 'localhost',
    'user' => 'root',
    'pass' => '',
    'charset' => 'utf8mb4'
];

// Fichier SQL à exécuter
$sqlFile = 'sql/structure.sql';

// Vérifier l'existence du fichier SQL
if (!file_exists($sqlFile)) {
    die("Erreur: Le fichier SQL $sqlFile n'a pas été trouvé.");
}

// Lire le contenu du fichier SQL
$sqlContent = file_get_contents($sqlFile);
if ($sqlContent === false) {
    die("Erreur: Impossible de lire le fichier SQL.");
}

// Nettoyer le contenu SQL pour PDO (supprimer les DELIMITER qui causent des erreurs)
$sqlContent = preg_replace('/DELIMITER \$\$.*?\$\$ DELIMITER ;/s', '', $sqlContent);

try {
    // Connexion à MySQL sans spécifier la base de données
    $dsn = "mysql:host={$rootConfig['host']};charset={$rootConfig['charset']}";
    $pdo = new PDO($dsn, $rootConfig['user'], $rootConfig['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    
    // Exécuter le script SQL
    $pdo->exec($sqlContent);
    
    echo "=== Installation de la base de données terminée avec succès ===\n\n";
    echo "Base de données 'ulpgl_document_tracking' créé.\n";
    echo "Tables et données initiales insérées.\n\n";
    
    echo "=== Identifiants de connexion par défaut ===\n";
    echo "Administrateur :\n";
    echo "  Matricule: ADMIN001\n";
    echo "  Email: admin@ulpgl.cd\n";
    echo "  Mot de passe: Password@123\n\n";
    
    echo "=== Instructions ===\n";
    echo "1. Vérifiez la configuration dans config/database.php\n";
    echo "2. Modifiez les paramètres SMTP dans la table 'parametres' après connexion\n";
    echo "3. Pour accéder à l'interface, ouvrez http://localhost/ulpgl-document-tracking\n\n";
    
} catch (PDOException $e) {
    echo "Erreur: " . $e->getMessage() . "\n";
    exit(1);
}
?>