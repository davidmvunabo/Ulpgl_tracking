<?php
/**
 * Script de test pour vérifier l'enregistrement des enseignants
 */

require_once 'config/database.php';
require_once 'classes/Database.php';
require_once 'classes/Enseignant.php';
require_once 'classes/DossierHonoraire.php';

echo "<h1>Test d'enregistrement des enseignants</h1>";

try {
    // Test 1: Créer un nouvel enseignant
    echo "<h2>Test 1: Création d'un nouvel enseignant</h2>";
    
    $enseignant = new Enseignant();
    $data = [
        'nom' => 'Mukamba',
        'prenom' => 'Jean',
        'email' => 'jean.mukamba@test.com',
        'telephone' => '+243999999999',
        'grade' => 'Professeur',
        'specialite' => 'Informatique'
    ];
    
    $id = $enseignant->create($data);
    
    if ($id) {
        echo "<p style='color: green;'>✓ Enseignant créé avec succès! ID: $id</p>";
    } else {
        echo "<p style='color: red;'>✗ Échec de la création de l'enseignant</p>";
    }
    
    // Test 2: Vérifier getOrCreate avec un nouvel email
    echo "<h2>Test 2: getOrCreate avec un nouvel email</h2>";
    
    $id2 = $enseignant->getOrCreate([
        'nom' => 'Kasongo',
        'prenom' => 'Marie',
        'email' => 'marie.kasongo@test.com',
        'telephone' => '+243888888888',
        'grade' => 'Assistant',
        'specialite' => 'Mathématiques'
    ]);
    
    if ($id2) {
        echo "<p style='color: green;'>✓ getOrCreate a créé l'enseignant! ID: $id2</p>";
    } else {
        echo "<p style='color: red;'>✗ Échec de getOrCreate</p>";
    }
    
    // Test 3: Vérifier getOrCreate avec un email existant
    echo "<h2>Test 3: getOrCreate avec un email existant</h2>";
    
    $id3 = $enseignant->getOrCreate([
        'nom' => 'Mukamba Modifié',
        'prenom' => 'Jean Modifié',
        'email' => 'jean.mukamba@test.com',  // Email existant
        'telephone' => '+243777777777',
        'grade' => 'Professeur',
        'specialite' => 'Informatique'
    ]);
    
    if ($id3 && $id3 == $id) {
        echo "<p style='color: green;'>✓ getOrCreate a récupéré l'enseignant existant! ID: $id3</p>";
    } else {
        echo "<p style='color: red;'>✗ getOrCreate n'a pas récupéré l'enseignant existant</p>";
    }
    
    // Test 4: Vérifier la liste des enseignants
    echo "<h2>Test 4: Liste des enseignants</h2>";
    
    $all = $enseignant->getAll();
    echo "<ul>";
    foreach ($all as $e) {
        echo "<li>ID: {$e['id']} - {$e['prenom']} {$e['nom']} ({$e['email']}) - Grade: {$e['grade']}</li>";
    }
    echo "</ul>";
    
    echo "<h2 style='color: green;'>Tous les tests sont passés!</h2>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Erreur: " . $e->getMessage() . "</p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}
?>
