<?php
session_start();
require_once '../includes/session.php';
require_once '../classes/Demande.php';
require_once '../classes/Document.php';

verifierConnexion();

// Vérifier que l'utilisateur est soit doyen soit SGA
if (!in_array($_SESSION['role'], ['doyen', 'sga'])) {
    header('Location: ../dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['demande_id'])) {
    $document = new Document();
    $demande_id = $_POST['demande_id'];
    $x = $_POST['x'] ?? 120;
    $y = $_POST['y'] ?? 250;
    
    if ($_SESSION['role'] === 'doyen') {
        $resultat = $document->signerDocumentDoyen($demande_id, $_SESSION['user_id'], $x, $y);
    } else {
        $resultat = $document->signerDocumentSGA($demande_id, $_SESSION['user_id'], $x, $y);
    }
    
    if ($resultat['success']) {
        $_SESSION['success'] = "Document signé avec succès";
        
        // Si c'est le SGA qui signe, le processus est terminé
        if ($_SESSION['role'] === 'sga') {
            // Mettre à jour le statut final
            $demande = new Demande();
            $demande->traiter($demande_id, $_SESSION['user_id'], $_SESSION['role'], 'finalise', 'Document finalisé et signé');
            
            $_SESSION['success'] = "Document finalisé avec succès. L'étudiant peut maintenant le télécharger.";
        }
    } else {
        $_SESSION['error'] = "Erreur lors de la signature: " . $resultat['message'];
    }
    
    header('Location: ../details_demande.php?id=' . $demande_id);
    exit();
}
?>