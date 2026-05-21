<?php
session_start();
require_once '../includes/session.php';
require_once '../classes/DossierHonoraire.php';

verifierConnexion();

$doc_id = $_GET['id'] ?? 0;

$db = Database::getInstance()->getConnection();
$sql = "SELECT * FROM documents_honoraires WHERE id = :id";
$stmt = $db->prepare($sql);
$stmt->execute([':id' => $doc_id]);
$doc = $stmt->fetch();

if ($doc && file_exists($doc['chemin_fichier'])) {
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $doc['nom_fichier'] . '"');
    header('Content-Length: ' . filesize($doc['chemin_fichier']));
    readfile($doc['chemin_fichier']);
    exit();
} else {
    $_SESSION['error'] = "Document non trouvé";
    header('Location: ' . $_SERVER['HTTP_REFERER']);
}
?>