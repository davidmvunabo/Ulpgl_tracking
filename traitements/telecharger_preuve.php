<?php
/**
 * Script de téléchargement sécurisé des preuves
 */
session_start();
require_once '../includes/session.php';
require_once '../classes/Database.php';

verifierConnexion();

$proof_id = $_GET['id'] ?? 0;
$demande_id = $_GET['demande_id'] ?? 0;

if (!$proof_id && !$demande_id) {
    http_response_code(400);
    echo "Paramètres manquants";
    exit();
}

try {
    $db = Database::getInstance()->getConnection();
    
    if ($demande_id) {
        // Récupérer le fichier par ID de demande
        $sql = "SELECT preuve_fichier, preuve_nom_fichier, preuve_type_fichier, preuve_taille, preuve_date_upload 
                FROM demandes 
                WHERE id = :id";
        $stmt = $db->prepare($sql);
        $stmt->execute([':id' => $demande_id]);
        $file = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        // Récupérer le fichier par ID de preuve
        $sql = "SELECT preuve_fichier, preuve_nom_fichier, preuve_type_fichier, preuve_taille, preuve_date_upload 
                FROM demandes 
                WHERE preuve_id = :id";
        $stmt = $db->prepare($sql);
        $stmt->execute([':id' => $proof_id]);
        $file = $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    if (!$file) {
        http_response_code(404);
        echo "Demande non trouvée";
        exit();
    }
    
    // Utiliser les vrais noms de colonnes de la base de données
    $file_path = $file['preuve_fichier'] ?? null;
    $file_name = $file['preuve_nom_fichier'] ?? 'paque';
    $mime_type = $file['proof_type'] ?? $file['proof_type_fichier'] ?? 'application/octet-stream';
    $file_size = $file['proof_taille'] ?? $file[' preuve_taille'] ?? 0;
    
    // Debug: afficher les valeurs reçues
    error_log("Données reçues: " . print_r($file, true));
    error_log("Chemin du fichier de preuve: " . $file_path);
    
    if (empty($file_path)) {
        http_response_code(404);
        echo "Aucune preuve jointe à cette demande";
        exit();
    }
    
    // Vérifier que le fichier existe - tester plusieurs chemins possibles
    $paths_to_check = [
        $file_path,
        __DIR__ . '/../' . $file_path,
        __DIR__ . '/../../' . $file_path,
        '../' . $file_path,
        '../../' . $file_path
    ];
    
    $found_path = null;
    foreach ($paths_to_check as $path) {
        error_log("Vérification du chemin: " . $path);
        if (file_exists($path)) {
            $found_path = $path;
            error_log("Fichier trouvé: " . $path);
            break;
        }
    }
    
    if (!$found_path) {
        http_response_code(404);
        echo "Fichier physique non trouvé. Chemins testés: " . implode(', ', $paths_to_check);
        exit();
    }
    
    // Envoyer les en-têtes appropriés
    header('Content-Description: File Transfer');
    header('Content-Type: ' . $mime_type);
    header('Content-Disposition: inline; filename="' . $file_name . '"');
    header('Content-Transfer-Encoding: binary');
    header('Expires: 0');
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header('Pragma: public');
    header('Content-Length: ' . $file_size);
    
    // Lire et envoyer le fichier
    readfile($found_path);
    exit();
    
} catch (Exception $e) {
    http_response_code(500);
    echo "Erreur: " . $e->getMessage();
    exit();
}
