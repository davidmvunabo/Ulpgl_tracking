<?php
session_start();
require_once '../includes/session.php';
require_once '../includes/functions.php';
require_once '../classes/Sauvegarde.php';

verifierConnexion();
verifierRole('admin');

$sauvegarde = new Sauvegarde();

// Traitement des actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                $result = $sauvegarde->creer('manuelle', $_SESSION['user_id'], $_POST['commentaire'] ?? null);
                $_SESSION['message'] = $result['message'];
                $_SESSION['message_type'] = $result['success'] ? 'success' : 'danger';
                break;
                
            case 'restore':
                $result = $sauvegarde->restaurer($_POST['backup_id'], $_SESSION['user_id']);
                $_SESSION['message'] = $result['message'];
                $_SESSION['message_type'] = $result['success'] ? 'success' : 'danger';
                break;
                
            case 'delete':
                $result = $sauvegarde->supprimer($_POST['backup_id']);
                $_SESSION['message'] = $result['message'];
                $_SESSION['message_type'] = $result['success'] ? 'success' : 'danger';
                break;
        }
        header('Location: backup.php');
        exit();
    }
}

$backups = $sauvegarde->getAll();
$stats = $sauvegarde->getStats();
$space = $sauvegarde->checkAvailableSpace();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des sauvegardes - Administration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="../assets/css/modern-style.css">
</head>
<body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-white bg-white border-bottom">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-primary" href="dashboard.php">
                <i class="fas fa-university me-2"></i>ADUL
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <span class="nav-link text-muted">
                            <i class="fas fa-user-circle me-1"></i><?= htmlspecialchars($_SESSION['prenom'] . ' ' . $_SESSION['nom']) ?>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">
                            <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-danger" href="../logout.php">
                            <i class="fas fa-sign-out-alt me-1"></i>Déconnexion
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <!-- En-tête de page -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold text-dark mb-1">Gestion des sauvegardes</h4>
                <p class="text-muted mb-0">Administration du système</p>
            </div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createBackupModal">
                <i class="fas fa-plus me-2"></i>Nouvelle sauvegarde
            </button>
        </div>

        <!-- Messages d'alerte -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?= $_SESSION['message_type'] ?> alert-dismissible fade show">
                <i class="fas fa-<?= $_SESSION['message_type'] === 'success' ? 'check-circle' : 'exclamation-circle' ?> me-2"></i>
                <?= $_SESSION['message'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
        <?php endif; ?>

        <!-- Cartes de statistiques -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon bg-info-light">
                        <i class="fas fa-database text-info"></i>
                    </div>
                    <div class="stat-content">
                        <p class="text-muted mb-0">Total sauvegardes</p>
                        <h4 class="fw-bold mb-0"><?= $stats['total'] ?></h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon bg-success-light">
                        <i class="fas fa-hand-pointer text-success"></i>
                    </div>
                    <div class="stat-content">
                        <p class="text-muted mb-0">Sauvegardes manuelles</p>
                        <h4 class="fw-bold mb-0"><?= $stats['manuelles'] ?></h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon bg-warning-light">
                        <i class="fas fa-clock text-warning"></i>
                    </div>
                    <div class="stat-content">
                        <p class="text-muted mb-0">Sauvegardes automatiques</p>
                        <h4 class="fw-bold mb-0"><?= $stats['automatiques'] ?></h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon bg-primary-light">
                        <i class="fas fa-hard-drive text-primary"></i>
                    </div>
                    <div class="stat-content">
                        <p class="text-muted mb-0">Espace disponible</p>
                        <h4 class="fw-bold mb-0"><?= $space['formate'] ?></h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tableau des sauvegardes -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h5 class="fw-bold mb-0"><i class="fas fa-save me-2 text-primary"></i>Liste des sauvegardes</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="backupsTable">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Nom du fichier</th>
                                <th>Taille</th>
                                <th>Type</th>
                                <th>Statut</th>
                                <th>Date création</th>
                                <th>Créé par</th>
                                <th>Commentaire</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($backups as $backup): ?>
                                <tr>
                                    <td class="ps-4 fw-medium">
                                        <i class="fas fa-file-archive text-muted me-2"></i>
                                        <?= htmlspecialchars($backup['nom_fichier']) ?>
                                    </td>
                                    <td><?= round($backup['taille'] / 1024 / 1024, 2) ?> MB</td>
                                    <td>
                                        <span class="badge badge-<?= $backup['type'] === 'automatique' ? 'info' : 'success' ?>">
                                            <?= $backup['type'] === 'automatique' ? 'Automatique' : 'Manuelle' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-<?= $backup['statut'] === 'termine' ? 'success' : ($backup['statut'] === 'restaure' ? 'warning' : 'danger') ?>">
                                            <?= ucfirst($backup['statut']) ?>
                                        </span>
                                    </td>
                                    <td><?= date('d/m/Y H:i', strtotime($backup['date_creation'])) ?></td>
                                    <td><?= htmlspecialchars($backup['prenom'] . ' ' . $backup['nom']) ?></td>
                                    <td><?= htmlspecialchars($backup['commentaire'] ?? '-') ?></td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" 
                                                    data-bs-target="#restoreModal<?= $backup['id'] ?>" title="Restaurer">
                                                <i class="fas fa-download"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" 
                                                    data-bs-target="#deleteModal<?= $backup['id'] ?>" title="Supprimer">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                
                                <!-- Modal Restauration -->
                                <div class="modal fade" id="restoreModal<?= $backup['id'] ?>">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <form method="POST">
                                                <input type="hidden" name="action" value="restore">
                                                <input type="hidden" name="backup_id" value="<?= $backup['id'] ?>">
                                                <div class="modal-header">
                                                    <h5 class="modal-title fw-bold"><i class="fas fa-download me-2"></i>Restaurer la sauvegarde</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>Êtes-vous sûr de vouloir restaurer la sauvegarde <strong><?= htmlspecialchars($backup['nom_fichier']) ?></strong> ?</p>
                                                    <div class="alert alert-danger">
                                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                                        Cette action est irréversible et remplacera toutes les données actuelles.
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                    <button type="submit" class="btn btn-danger"><i class="fas fa-download me-2"></i>Restaurer</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Modal Suppression -->
                                <div class="modal fade" id="deleteModal<?= $backup['id'] ?>">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <form method="POST">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="backup_id" value="<?= $backup['id'] ?>">
                                                <div class="modal-header">
                                                    <h5 class="modal-title fw-bold"><i class="fas fa-trash me-2"></i>Supprimer la sauvegarde</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>Êtes-vous sûr de vouloir supprimer la sauvegarde <strong><?= htmlspecialchars($backup['nom_fichier']) ?></strong> ?</p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                    <button type="submit" class="btn btn-danger"><i class="fas fa-trash me-2"></i>Supprimer</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal Création Sauvegarde -->
    <div class="modal fade" id="createBackupModal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST">
                    <input type="hidden" name="action" value="create">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold"><i class="fas fa-plus-circle me-2"></i>Nouvelle sauvegarde</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="commentaire" class="form-label fw-medium">Commentaire (optionnel)</label>
                            <textarea class="form-control" id="commentaire" name="commentaire" rows="3" placeholder="Description de la sauvegarde..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Créer la sauvegarde</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    $(document).ready(function() {
        $('#backupsTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/fr-FR.json'
            },
            pageLength: 25,
            order: [[4, 'desc']]
        });
    });
    </script>
</body>
</html>
