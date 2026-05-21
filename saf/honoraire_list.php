<?php
session_start();
require_once '../includes/session.php';
require_once '../includes/functions.php';
require_once '../classes/DossierHonoraire.php';
require_once '../classes/PaiementHonoraire.php';

verifierConnexion();

// Verifier que seul le role approprie peut acceder a cette page
$allowed_roles = ['saf', 'doyen', 'sga', 'admin_budget', 'recteur', 'comptable'];
if (!in_array($_SESSION['role'], $allowed_roles)) {
    $_SESSION['error'] = 'Vous navez pas acces a cette interface';
    header('Location: ../dashboard.php');
    exit();
}

$dossier = new DossierHonoraire();
$paiement = new PaiementHonoraire();

// Récupérer les dossiers selon le rôle
$dossiers = $dossier->getDossiersByRole($_SESSION['role'], $_SESSION['user_id']);

// Statistiques pour le comptable
$stats = [];
if ($_SESSION['role'] == 'comptable') {
    $stats = $paiement->getStats();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dossiers honoraires - ULPGL-Goma</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/modern-style.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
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
                <span class="nav-link text-dark"><?= htmlspecialchars($_SESSION['role']) ?>: <?= htmlspecialchars($_SESSION['nom']) ?></span>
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
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i>
                <?= $_SESSION['success'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-money-bill-wave"></i>
                Gestion des dossiers honoraires
            </h1>
            <?php if ($_SESSION['role'] == 'saf'): ?>
                <a href="honoraire_create.php" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Nouveau dossier honoraire
                </a>
            <?php endif; ?>
        </div>
        
        <?php if ($_SESSION['role'] == 'comptable' && !empty($stats)): ?>
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon primary">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?= number_format($stats['total_mois'], 2, ',', ' ') ?></h3>
                            <p>Total payé ce mois (FC)</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?= $stats['nombre_mois'] ?></h3>
                            <p>Paiements ce mois</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon warning">
                            <i class="fas fa-hourglass-half"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?= $stats['en_attente'] ?></h3>
                            <p>En attente de paiement</p>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0"><i class="fas fa-list text-primary me-2"></i>Liste des dossiers</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="dossiersTable">
                        <thead>
                            <tr>
                                <th><i class="fas fa-id-card me-1"></i>Référence</th>
                                <th><i class="fas fa-user me-1"></i>Enseignant</th>
                                <th><i class="fas fa-book me-1"></i>Unité d'enseignement</th>
                                <th><i class="fas fa-money-bill me-1"></i>Montant</th>
                                <th><i class="fas fa-flag me-1"></i>Statut</th>
                                <th><i class="fas fa-calendar me-1"></i>Date création</th>
                                <th><i class="fas fa-cogs me-1"></i>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($dossiers as $d): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($d['reference']) ?></strong></td>
                                    <td><?= htmlspecialchars($d['prenom'] . ' ' . $d['nom']) ?></td>
                                    <td><?= htmlspecialchars($d['unite_enseignment'] ?? '') ?></td>
                                    <td><?= number_format($d['prix_total'], 2, ',', ' ') ?> FC</td>
                                    <td>
                                        <?php
                                        $badge_class = match($d['statut']) {
                                            'paye' => 'success',
                                            'valide' => 'info',
                                            'rejete' => 'danger',
                                            'en_attente_doyen' => 'warning',
                                            'en_attente_sga' => 'warning',
                                            'en_attente_ab' => 'warning',
                                            'en_attente_recteur' => 'warning',
                                            'en_attente_comptable' => 'primary',
                                            'brouillon' => 'secondary',
                                            default => 'warning'
                                        };
                                        $statut_libelle = match($d['statut']) {
                                            'en_attente_doyen' => 'En attente Doyen',
                                            'en_attente_sga' => 'En attente SGA',
                                            'en_attente_ab' => 'En attente Admin Budget',
                                            'en_attente_recteur' => 'En attente Recteur',
                                            'en_attente_comptable' => 'En attente paiement',
                                            'paye' => 'Payé',
                                            'valide' => 'Validé',
                                            'rejete' => 'Rejeté',
                                            'brouillon' => 'Brouillon',
                                            default => str_replace('_', ' ', htmlspecialchars($d['statut']))
                                        };
                                        ?>
                                        <span class="badge bg-<?= $badge_class ?>">
                                            <?= $statut_libelle ?>
                                        </span>
                                    </td>
                                    <td><small class="text-muted"><?= date('d/m/Y', strtotime($d['date_creation'])) ?></small></td>
                                    <td>
                                        <a href="honoraire_view.php?id=<?= $d['id'] ?>" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i> Voir
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script>
    $(document).ready(function() {
        $('#dossiersTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/fr-FR.json'
            },
            order: [[5, 'desc']]
        });
    });
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
