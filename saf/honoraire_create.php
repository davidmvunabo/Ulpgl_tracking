<?php
session_start();
require_once '../includes/session.php';
require_once '../includes/functions.php';
require_once '../classes/DossierHonoraire.php';

verifierConnexion();
verifierRole('saf');

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dossier = new DossierHonoraire();
    $resultat = $dossier->create($_POST, $_FILES['document'] ?? null, $_SESSION['user_id']);
    
    if ($resultat['success']) {
        $_SESSION['success'] = $resultat['message'];
        header('Location: honoraire_list.php');
        exit();
    } else {
        $error = $resultat['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau dossier honoraire - ULPGL-Goma</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/modern-style.css">
    <style>
        body { background: #f8f9fa; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="../dashboard.php">
                <i class="fas fa-graduation-cap"></i>
                ADUL
            </a>
            <div class="navbar-nav ms-auto">
                <span class="nav-link text-dark">SAF: <?= htmlspecialchars($_SESSION['nom']) ?></span>
                <a class="nav-link" href="../profil.php">
                    <i class="fas fa-user me-1"></i> Profil
                </a>
                <a class="nav-link" href="../logout.php">
                    <i class="fas fa-sign-out-alt me-1"></i> Déconnexion
                </a>
            </div>
        </div>
    </nav>

    <div class="main-content">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-plus-circle"></i>
                Créer un dossier honoraire
            </h1>
            <a href="honoraire_list.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-1"></i> Retour
            </a>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0"><i class="fas fa-file-contract text-primary me-2"></i>Nouveau dossier honoraire</h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data" id="honoraireForm">
                    <div class="row">
                        <div class="col-md-12">
                            <h6 class="bg-light p-3 rounded"><i class="fas fa-user me-2"></i>Informations de l'enseignant</h6>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="enseignant_nom" class="form-label">
                                <i class="fas fa-user text-primary me-1"></i>Nom *
                            </label>
                            <input type="text" class="form-control" id="enseignant_nom" 
                                   name="enseignant_nom" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="enseignant_prenom" class="form-label">
                                <i class="fas fa-user text-primary me-1"></i>Prénom *
                            </label>
                            <input type="text" class="form-control" id="enseignant_prenom" 
                                   name="enseignant_prenom" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="enseignant_email" class="form-label">
                                <i class="fas fa-envelope text-primary me-1"></i>Email *
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email" class="form-control" id="enseignant_email" 
                                       name="enseignant_email" required>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="enseignant_telephone" class="form-label">
                                <i class="fas fa-phone text-primary me-1"></i>Téléphone
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                <input type="tel" class="form-control" id="enseignant_telephone" 
                                       name="enseignant_telephone">
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="enseignant_grade" class="form-label">
                                <i class="fas fa-graduation-cap text-primary me-1"></i>Grade
                            </label>
                            <select class="form-select" id="enseignant_grade" name="enseignant_grade">
                                <option value="">Sélectionnez...</option>
                                <option value="Assistant">Assistant</option>
                                <option value="Chef de travaux">Chef de travaux</option>
                                <option value="Professeur">Professeur</option>
                                <option value="Professeur ordinaire">Professeur ordinaire</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="enseignant_specialite" class="form-label">
                                <i class="fas fa-book text-primary me-1"></i>Spécialité
                            </label>
                            <input type="text" class="form-control" id="enseignant_specialite" 
                                   name="enseignant_specialite">
                        </div>
                        
                        <div class="col-md-12">
                            <h6 class="bg-light p-3 rounded mt-3"><i class="fas fa-briefcase me-2"></i>Informations de la prestation</h6>
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label for="unite_'enseignement" class="form-label">
                                <i class="fas fa-book-open text-primary me-1"></i>Unité d'enseignement *
                            </label>
                            <input type="text" class="form-control" id="unite_enseignment" 
                                   name="unite_enseignment" required>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="prix_horaire" class="form-label">
                                <i class="fas fa-money-bill text-primary me-1"></i>Prix horaire (FC) *
                            </label>
                            <input type="number" step="0.01" class="form-control" id="prix_horaire" 
                                   name="prix_horaire" required>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="nombre_heures" class="form-label">
                                <i class="fas fa-clock text-primary me-1"></i>Nombre d'heures prestées *
                            </label>
                            <input type="number" class="form-control" id="nombre_heures" 
                                   name="nombre_heures" required>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="prix_total" class="form-label">
                                <i class="fas fa-calculator text-primary me-1"></i>Prix total (FC)
                            </label>
                            <input type="text" class="form-control" id="prix_total" 
                                   name="prix_total" readonly>
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label for="description" class="form-label">
                                <i class="fas fa-align-left text-primary me-1"></i>Description / Observations
                            </label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label for="document" class="form-label">
                                <i class="fas fa-file-pdf text-primary me-1"></i>Document justificatif *
                            </label>
                            <input type="file" class="form-control" id="document" name="document" 
                                   accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required>
                            <small class="text-muted">Formats acceptés: PDF, DOC, DOCX, JPG, PNG (max 5MB)</small>
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Après soumission, le dossier sera transmis au doyen pour validation.
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="honoraire_list.php" class="btn btn-secondary">
                            <i class="fas fa-times me-1"></i> Annuler
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-1"></i> Soumettre le dossier
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
    // Calcul automatique du prix total
    document.getElementById('prix_horaire').addEventListener('input', calculateTotal);
    document.getElementById('nombre_heures').addEventListener('input', calculateTotal);
    
    function calculateTotal() {
        const prix = parseFloat(document.getElementById('prix_horaire').value) || 0;
        const heures = parseFloat(document.getElementById('nombre_heures').value) || 0;
        const total = prix * heures;
        document.getElementById('prix_total').value = total.toFixed(2);
    }
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
