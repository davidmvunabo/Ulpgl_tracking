<?php
session_start();
require_once '../includes/session.php';
require_once '../classes/Document.php';

verifierConnexion();

$demande_id = $_GET['demande_id'] ?? 0;

$document = new Document();
$doc_info = $document->getDocumentInfo($demande_id);

if ($doc_info && file_exists($doc_info['chemin_fichier'])) {
    header('Content-Type: application/pdf');
    header('Content-Disposition: inline; filename="' . $doc_info['nom_fichier'] . '"');
    readfile($doc_info['chemin_fichier']);
} else {
    echo "Document non trouvé";
}
?>