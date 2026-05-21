<?php
// Script pour suivre l'évolution des données dans la base de données
require_once 'config/database.php';
require_once 'classes/Database.php';
require_once 'classes/Demande.php';
require_once 'classes/DossierHonoraire.php';
require_once 'classes/Enseignant.php';

// Configuration
$totalIterations = 20; // Nombre total d'itérations
$interval = 30; // Intervalle entre chaque vérification en secondes

echo "<h1>Suivi des données dans la base de données</h1>";

// Création de données de test
echo "<h2>Étape 1: Création des données de test</h2>";
echo "<p>" . date('d/m/Y H:i:s') . "</p>";

// Création d'une nouvelle demande
$demande = new Demande();
$demandeId = $demande->creer(
    1, // Etudiant_id (doit exister dans la base)
    "Demande de relevé de notes pour l'inscription en master (test suivi données)",
    null,
    'normale',
    null
);

echo "<p>Demande créée (ID: $demandeId)</p>";

// Création d'un nouveau dossier honoraire
$dossierHonoraire = new DossierHonoraire();

// Création d'un enseignant de test via le formulaire de données attendu par DossierHonoraire
$dataDossier = [
    'enseignant_nom' => 'Doe',
    'enseignant_prenom' => 'John',
    'enseignant_email' => 'john.doe@ulpgl.cd',
    'enseignant_telephone' => '+243 123 456 789',
    'enseignant_grade' => 'Professeur',
    'enseignant_specialite' => 'Informatique',
    'unite_enseignement' => 'Gestion de projets',
    'prix_horaire' => 5000,
    'nombre_heures' => 20,
    'description' => 'Dossier honoraire pour le cours de gestion de projets (test suivi données)'
];

// Aucun fichier à télécharger
$fichier = null;

// Utilisateur test (ID 1)
$userId = 1;

$resultatDossier = $dossierHonoraire->create($dataDossier, $fichier, $userId);
if ($resultatDossier['success']) {
    $dossierId = $resultatDossier['dossier_id'];
}

echo "<p>Dossier honoraire créé (ID: $dossierId)</p>";

// Vérification initiale des données
echo "<h2>Étape 2: Vérification initiale des données</h2>";
vérifierDonnées($demandeId, $dossierId);

// Suivi des données au cours du temps
echo "<h2>Étape 3: Suivi des données au cours du temps</h2>";
for ($i = 1; $i <= $totalIterations; $i++) {
    sleep($interval);
    echo "<h3>Itération $i - " . date('H:i:s') . "</h3>";
    vérifierDonnées($demandeId, $dossierId);
}

// Fonction pour vérifier la présence des données
function vérifierDonnées($demandeId, $dossierId) {
    try {
        $db = Database::getInstance()->getConnection();
        
        // Vérifier la demande
        $stmt = $db->prepare("SELECT * FROM demandes WHERE id = ?");
        $stmt->execute([$demandeId]);
        $demande = $stmt->fetch();
        
        if ($demande) {
            echo "<p style='color: green;'>✅ Demande ID $demandeId existe</p>";
        } else {
            echo "<p style='color: red;'>❌ Demande ID $demandeId n'existe pas</p>";
        }
        
        // Vérifier le dossier honoraire
        $stmt = $db->prepare("SELECT * FROM dossiers_honoraires WHERE id = ?");
        $stmt->execute([$dossierId]);
        $dossier = $stmt->fetch();
        
        if ($dossier) {
            echo "<p style='color: green;'>✅ Dossier honoraire ID $dossierId existe</p>";
        } else {
            echo "<p style='color: red;'>❌ Dossier honoraire ID $dossierId n'existe pas</p>";
        }
        
        // Vérifier l'enseignant
        $stmt = $db->prepare("SELECT * FROM enseignants WHERE id = ?");
        $stmt->execute([$dossier['enseignant_id']]);
        $enseignant = $stmt->fetch();
        
        if ($enseignant) {
            echo "<p style='color: green;'>✅ Enseignant ID {$dossier['enseignant_id']} existe</p>";
        } else {
            echo "<p style='color: red;'>❌ Enseignant ID {$dossier['enseignant_id']} n'existe pas</p>";
        }
        
        // Vérifier les validations associées
        $stmt = $db->prepare("SELECT COUNT(*) FROM validations WHERE demande_id = ?");
        $stmt->execute([$demandeId]);
        $nbValidations = $stmt->fetchColumn();
        
        echo "<p>Nombre de validations pour la demande ID $demandeId: $nbValidations</p>";
        
        $stmt = $db->prepare("SELECT COUNT(*) FROM validations_honoraires WHERE dossier_id = ?");
        $stmt->execute([$dossierId]);
        $nbValidationsHonoraires = $stmt->fetchColumn();
        
        echo "<p>Nombre de validations pour le dossier ID $dossierId: $nbValidationsHonoraires</p>";
        
        echo "<hr>";
        
    } catch (Exception $e) {
        echo "<p style='color: red;'>Erreur: " . $e->getMessage() . "</p>";
        error_log("Erreur vérification données: " . $e->getMessage());
    }
}
