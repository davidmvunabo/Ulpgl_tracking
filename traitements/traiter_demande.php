<?php
session_start();
require_once '../includes/session.php';
require_once '../includes/functions.php';
require_once '../classes/Demande.php';
require_once '../classes/User.php';

verifierConnexion();

// Vérifier que l'utilisateur a le droit de traiter
$roles_validateurs = ['saf', 'comptable', 'bibliotheque', 'direction_scolarite', 'doyen', 'sga'];
if (!in_array($_SESSION['role'], $roles_validateurs)) {
    redirect('/dashboard.php', 'Accès non autorisé', 'error');
}

// Vérifier le token CSRF
if (!isset($_POST['csrf_token']) || !verifyCsrfToken($_POST['csrf_token'])) {
    redirect('/dashboard.php', 'Erreur de sécurité', 'error');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['demande_id'])) {
    
    $demande_id = (int)$_POST['demande_id'];
    $action = $_POST['action'] ?? '';
    $commentaire = sanitizeInput($_POST['commentaire'] ?? '');
    
    // Valider l'action (accepter les deux formats: valider/valide et rejeter/rejete)
    if (!in_array($action, ['valider', 'valide', 'rejeter', 'rejete'])) {
        redirect("/details_demande.php?id=$demande_id", 'Action non valide', 'error');
    }
    
    $demande = new Demande();
    
    // Vérifier que la demande existe et est dans le bon statut
    $info_demande = $demande->getDemandeById($demande_id);
    if (!$info_demande) {
        redirect('/dashboard.php', 'Demande introuvable', 'error');
    }
    
    // Vérifier le statut en fonction du rôle
    $statut_attendu = 'en_attente_' . $_SESSION['role'];
    if ($info_demande['statut'] !== $statut_attendu) {
        redirect("/details_demande.php?id=$demande_id", 'Cette demande n\'est pas en attente de votre validation', 'error');
    }
    
    // Convertir l'action pour la base de données (accepter les deux formats)
    $action_bd = in_array($action, ['valide', 'valider']) ? 'valide' : 'rejete';
    $resultat = $demande->traiter($demande_id, $_SESSION['user_id'], $_SESSION['role'], $action_bd, $commentaire);
    
    if ($resultat) {
        // Journaliser l'action
        logActivity($_SESSION['user_id'], "Demande $action", "Demande #$demande_id");
        
        // Envoyer une notification par email (à implémenter)
        // sendEmailNotification($info_demande['etudiant_email'], "Mise à jour demande", "...");
        
        $message = $action === 'valider' 
            ? 'Demande validée avec succès' 
            : 'Demande rejetée';
        
        redirect("/details_demande.php?id=$demande_id", $message, 'success');
    } else {
        redirect("/details_demande.php?id=$demande_id", 'Erreur lors du traitement', 'error');
    }
} else {
    redirect('/dashboard.php');
}
?>