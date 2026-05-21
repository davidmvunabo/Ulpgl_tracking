<?php
/**
 * Script de test pour vérifier la création d'un dossier honoraire
 * avec enregistrement de l'enseignant
 */

require_once 'config/database.php';
require_once 'classes/Database.php';
require_once 'classes/Enseignant.php';
require_once 'classes/DossierHonoraire.php';

echo "<h1>Test de création d'un dossier honoraire</h1>";

try {
    // Simuler les données du formulaire (avec les bons noms de champs)
    $postData = [
        'enseignant_nom' => 'Test Enseignant',
        'enseignant_prenom' => 'Paul',
        'enseignant_email' => 'paul.test.enseignant' . time() . '@test.com',
        'enseignant_telephone' => '+243123456789',
        'enseignant_grade' => 'Professeur',
        'enseignant_specialite' => 'Physique',
        'unite_vement' => 'Physique L1',
        'prix_horaire' => 5000,
        'nombre_heures' => 20,
        'description' => 'Test de création de dossier honoraire'
    ];
    
    // Simuler un fichier (juste pour le test, sans upload réel)
    $fichier = null;
    
    // ID de l'utilisateur SAF (5 = Pierre Mbaki)
    $user_id = 5;
    
    echo "<h2>Données soumises:</h2>";
    echo "<pre>";
    print_r($postData);
    echo "</pre>";
    
    // Créer le dossier
    $dossier = new DossierHonoraire();
    $result = $dossier->create($postData, $fichier, $user_id);
    
    echo "<h2>Résultat:</h2>";
    if ($result['success']) {
        echo "<p style='color: green;'>✓ {$result['message']}</p>";
        echo "<p>Référence: {$result['reference']}</p>";
        echo "<p>ID du dossier: {$result['dossier_id']}</p>";
        
        // Vérifier que l'enseignant a bien été enregistré
        echo "<h2>Vérification de l'enseignant:</h2>";
        
        // Chercher l'enseignant par email
        $db = Database::getInstance()->getConnection();
        $sql = "SELECT * FROM enseignants WHERE email = :email";
        $stmt = $db->prepare($sql);
        $stmt->execute([':email' => $postData['enseignant_email']]);
        $enseignant = $stmt->fetch();
        
        if ($enseignant) {
            echo "<p style='color: green;'>✓ Enseignant trouvé dans la base de données!</p>";
            echo "<ul>";
            echo "<li>ID: {$enseignant['id']}</li>";
            echo "<li>Nom: {$enseignant['nom']}</li>";
            echo "<li>Prénom: {$enseignant['prenom']}</li>";
            echo "<li>Email: {$enseignant['email']}</li>";
            echo "<li>Grade: {$enseignant['grade']}</li>";
            echo "<li>Spécialité: {$enseignant['specialite']}</li>";
            echo "</ul>";
        } else {
            echo "<p style='color: red;'>✗ Enseignant NON trouvé dans la base de données!</p>";
        }
        
        // Vérifier que le dossier a bien été créé
        echo "<h2>Vérification du dossier:</h2>";
        $sql = "SELECT * FROM dossiers_honoraires WHERE id = :id";
        $stmt = $db->prepare($sql);
        $stmt->execute([':id' => $result['dossier_id']]);
        $dossierData = $stmt->fetch();
        
        if ($dossierData) {
            echo "<p style='color: green;'>✓ Dossier trouvé dans la base de données!</p>";
            echo "<ul>";
            echo "<li>ID: {$dossierData['id']}</li>";
            echo "<li>Référence: {$dossierData['reference']}</li>";
            echo "<li>Enseignant ID: {$dossierData['enseignant_id']}</li>";
            echo "<li>Prix total: {$dossierData['prix_total']}</li>";
            echo "<li>Statut: {$dossierData['statut']}</li>";
            echo "</ul>";
        } else {
            echo "<p style='color: red;'>✗ Dossier NON trouvé!</p>";
        }
        
    } else {
        echo "<p style='color: red;'>✗ {$result['message']}</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Erreur: " . $e->getMessage() . "</p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}
?>
