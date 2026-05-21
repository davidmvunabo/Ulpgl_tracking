<?php
session_start();
require_once '../includes/session.php';
require_once '../includes/functions.php';
require_once '../classes/DossierHonoraire.php';
require_once '../classes/PaiementHonoraire.php';

verifierConnexion();
verifierRole('comptable');

$dossier_id = $_POST['dossier_id'] ?? $_GET['id'] ?? 0;

$dossier = new DossierHonoraire();
$paiement = new PaiementHonoraire();

$info_dossier = $dossier->getDossierById($dossier_id);

if (!$info_dossier || $info_dossier['statut'] != 'en_attente_comptable') {
    $_SESSION['error'] = "Dossier non disponible pour paiement";
    header('Location: honoraire_list.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $paiement->enregistrerPaiement(
        $dossier_id,
        $_POST,
        $_FILES['quittance'] ?? null,
        $_SESSION['user_id']
    );
    
    if ($result['success']) {
        $_SESSION['success'] = $result['message'];
        header('Location: honoraire_list.php');
        exit();
    } else {
        $error = $result['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enregistrement paiement - ULPGL-Goma</title>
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
                <span class="nav-link text-dark">Comptable: <?= htmlspecialchars($_SESSION['nom']) ?></span>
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
                <i class="fas fa-money-bill-wave"></i>
                Enregistrement du paiement
            </h1>
            <a href="honoraire_view.php?id=<?= $dossier_id ?>" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-1"></i> Retour
            </a>
        </div>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-file-invoice-dollar me-2"></i>Paiement - <?= htmlspecialchars($info_dossier['reference']) ?></h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <h6><i class="fas fa-info-circle me-2"></i>Récapitulatif du dossier</h6>
                            <p class="mb-1"><i class="fas fa-user text-primary me-2"></i><strong>Enseignant:</strong> <?= htmlspecialchars($info_dossier['prenom'] . ' ' . $info_dossier['nom']) ?></p>
                            <p class="mb-1"><i class="fas fa-book-open text-primary me-2"></i><strong>Unité d'enseignement:</strong> <?= htmlspecialchars($info_dossier['unite_enseignment']) ?></p>
                            <p class="mb-0"><i class="fas fa-money-bill text-primary me-2"></i><strong>Montant à payer:</strong> <?= number_format($info_dossier['prix_total'], 2, ',', ' ') ?> FC</p>
                        </div>
                        
                        <form method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="dossier_id" value="<?= $dossier_id ?>">
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="mode_paiement" class="form-label">
                                        <i class="fas fa-credit-card text-primary me-1"></i>Mode de paiement *
                                    </label>
                                    <select class="form-select" id="mode_paiement" name="mode_paiement" required>
                                        <option value="">Sélectionnez...</option>
                                        <option value="especes">Espèces</option>
                                        <option value="cheque">Chèque</option>
                                        <option value="virement">Virement bancaire</option>
                                        <option value="mobile_money">Mobile Money</option>
                                    </select>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="date_paiement" class="form-label">
                                        <i class="fas fa-calendar text-primary me-1"></i>Date de paiement *
                                    </label>
                                    <input type="date" class="form-control" id="date_paiement" 
                                           name="date_paiement" value="<?= date('Y-m-d') ?>" required>
                                </div>
                                
                                <div class="col-md-12 mb-3">
                                    <label for="reference_paiement" class="form-label">
                                        <i class="fas fa-hashtag text-primary me-1"></i>Référence de paiement
                                    </label>
                                    <input type="text" class="form-control" id="reference_paiement" 
                                           name="reference_paiement" 
                                           placeholder="Numéro de chèque, référence virement, etc.">
                                </div>
                                
                                <div class="col-md-12 mb-3">
                                    <label for="quittance" class="form-label">
                                        <i class="fas fa-file-pdf text-primary me-1"></i>Quittance de paiement (PDF)
                                    </label>
                                    <input type="file" class="form-control" id="quittance" name="quittance" 
                                           accept=".pdf">
                                    <small class="text-muted">Format PDF uniquement (optionnel)</small>
                                </div>
                                
                                <div class="col-md-12 mb-3">
                                    <label for="notes" class="form-label">
                                        <i class="fas fa-sticky-note text-primary me-1"></i>Notes / Observations
                                    </label>
                                    <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <a href="honoraire_view.php?id=<?= $dossier_id ?>" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-1"></i> Retour
                                </a>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-check-circle me-1"></i> Confirmer le paiement
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
