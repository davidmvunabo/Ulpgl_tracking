<?php
session_start();
require_once '../includes/session.php';
require_once '../includes/functions.php';
require_once '../classes/Document.php';

verifierConnexion();
verifierRole('direction_scolarite');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['document'])) {
    
    $demande_id = (int)$_POST['demande_id'];
    
    // Valider le fichier
    $errors = validateFile($_FILES['document']);
    
    if (!empty($errors)) {
        $_SESSION['error'] = implode('<br>', $errors);
        redirect("/details_demande.php?id=$demande_id");
    }
    
    $document = new Document();
    $resultat = $document->uploadDocument($demande_id, $_FILES['document']);
    
    if ($resultat['success']) {
        logActivity($_SESSION['user_id'], "Upload document", "Demande #$demande_id");
        redirect("/details_demande.php?id=$demande_id", 'Document uploadé avec succès', 'success');
    } else {
        redirect("/details_demande.php?id=$demande_id", $resultat['message'], 'error');
    }
} else {
    redirect('/dashboard.php');
}
?>