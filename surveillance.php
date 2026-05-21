<?php
// Script de surveillance des données dans la base de données
require_once 'config/database.php';
require_once 'classes/Database.php';
require_once 'classes/Demande.php';
require_once 'classes/DossierHonoraire.php';

// Configuration
$intervalle = 60; // Vérifier toutes les 60 secondes
$duree = 300; // Surveiller pendant 5 minutes
$debut = time();

echo "<h1>Surveillance des données dans la base de données</h1>";
echo "<p>Début de la surveillance: " . date('d/m/Y H:i:s') . "</p>";
echo "<p>Intervalle: " . $intervalle . " secondes</p>";
echo "<p>Durée: " . $duree / 60 . " minutes</p>";
echo "<hr>";

// Vérification initiale
echo "<h2>État initial</h2>";
$nbDemandesInitial = compterDemandes();
$nbDossiersInitial = compterDossiersHonoraires();
echo "<p>Nombre de demandes: <strong>$nbDemandesInitial</strong></p>";
echo "<p>Nombre de dossiers honoraires: <strong>$nbDossiersInitial</strong></p>";
echo "<hr>";

// Début de la surveillance
$compteur = 0;
while (time() - $debut < $duree) {
    $compteur++;
    
    // Attendre l'intervalle
    sleep($intervalle);
    
    // Vérifier les données
    $nbDemandes = compterDemandes();
    $nbDossiers = compterDossiersHonoraires();
    
    // Afficher les résultats
    echo "<h3>Observation $compteur - " . date('H:i:s') . "</h3>";
    echo "<p>Nombre de demandes: <strong>$nbDemandes</strong>" . ($nbDemandes !== $nbDemandesInitial ? " (CHANGÉ !)" : "") . "</p>";
    echo "<p>Nombre de dossiers honoraires: <strong>$nbDossiers</strong>" . ($nbDossiers !== $nbDossiersInitial ? " (CHANGÉ !)" : "") . "</p>";
    echo "<hr>";
    
    // Si les données ont changé, arrêter la surveillance
    if ($nbDemandes !== $nbDemandesInitial || $nbDossiers !== $nbDossiersInitial) {
        echo "<div style='color: red; font-weight: bold;'>⚠️ Les données ont changé !</div>";
        
        // Afficher les détails des demandes
        echo "<h4>Détails des demandes:</h4>";
        afficherDemandes();
        
        // Afficher les détails des dossiers
        echo "<h4>Détails des dossiers honoraires:</h4>";
        afficherDossiersHonoraires();
        
        break;
    }
}

// Fin de la surveillance
echo "<p style='color: green; font-weight: bold;'>✅ Surveillance terminée sans changement</p>";

// Fonction pour compter les demandes
function compterDemandes() {
    try {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("SELECT COUNT(*) FROM demandes");
        return $stmt->fetchColumn();
    } catch (Exception $e) {
        error_log("Erreur comptage demandes: " . $e->getMessage());
        return -1;
    }
}

// Fonction pour compter les dossiers honoraires
function compterDossiersHonoraires() {
    try {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("SELECT COUNT(*) FROM dossiers_honoraires");
        return $stmt->fetchColumn();
    } catch (Exception $e) {
        error_log("Erreur comptage dossiers: " . $e->getMessage());
        return -1;
    }
}

// Fonction pour afficher les demandes
function afficherDemandes() {
    try {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("SELECT d.*, u.nom, u.prenom, r.nom as role 
                           FROM demandes d 
                           JOIN utilisateurs u ON d.etudiant_id = u.id 
                           JOIN roles r ON u.role_id = r.id 
                           ORDER BY d.date_soumission DESC");
        
        if ($stmt->rowCount() > 0) {
            echo "<table border='1' style='border-collapse: collapse; width: 100%; margin-top: 10px;'>";
            echo "<tr><th>ID</th><th>Référence</th><th>Étudiant</th><th>Rôle</th><th>Statut</th><th>Date</th></tr>";
            
            while ($row = $stmt->fetch()) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['reference'] . "</td>";
                echo "<td>" . $row['prenom'] . " " . $row['nom'] . "</td>";
                echo "<td>" . $row['role'] . "</td>";
                echo "<td>" . $row['statut'] . "</td>";
                echo "<td>" . date('d/m/Y H:i', strtotime($row['date_soumission'])) . "</td>";
                echo "</tr>";
            }
            
            echo "</table>";
        } else {
            echo "<p>Aucune demande trouvée</p>";
        }
    } catch (Exception $e) {
        error_log("Erreur affichage demandes: " . $e->getMessage());
        echo "<p style='color: red;'>Erreur: " . $e->getMessage() . "</p>";
    }
}

// Fonction pour afficher les dossiers honoraires
function afficherDossiersHonoraires() {
    try {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("SELECT dh.*, e.nom, e.prenom, u.nom as createur_nom, u.prenom as createur_prenom 
                           FROM dossiers_honoraires dh 
                           JOIN enseignants e ON dh.enseignant_id = e.id 
                           JOIN utilisateurs u ON dh.cree_par = u.id 
                           ORDER BY dh.date_creation DESC");
        
        if ($stmt->rowCount() > 0) {
            echo "<table border='1' style='border-collapse: collapse; width: 100%; margin-top: 10px;'>";
            echo "<tr><th>ID</th><th>Référence</th><th>Enseignant</th><th>Créé par</th><th>Statut</th><th>Date</th></tr>";
            
            while ($row = $stmt->fetch()) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['reference'] . "</td>";
                echo "<td>" . $row['prenom'] . " " . $row['nom'] . "</td>";
                echo "<td>" . $row['createur_prenom'] . " " . $row['createur_nom'] . "</td>";
                echo "<td>" . $row['statut'] . "</td>";
                echo "<td>" . date('d/m/Y H:i', strtotime($row['date_creation'])) . "</td>";
                echo "</tr>";
            }
            
            echo "</table>";
        } else {
            echo "<p>Aucun dossier honoraire trouvé</p>";
        }
    } catch (Exception $e) {
        error_log("Erreur affichage dossiers: " . $e->getMessage());
        echo "<p style='color: red;'>Erreur: " . $e->getMessage() . "</p>";
    }
}
