<?php
session_start();
require_once 'includes/session.php';
require_once 'classes/Demande.php';
require_once 'classes/Notification.php';
verifierConnexion();

// Rediriger Admin Budget et Recteur vers les dossiers honoraires
if ($_SESSION['role'] === 'admin_budget' || $_SESSION['role'] === 'recteur') {
    header('Location: saf/honoraire_list.php');
    exit();
}

$notification = new Notification();
$unread_count = $notification->countUnread($_SESSION['user_id']);
$recent_notifications = $notification->getUnreadNotifications($_SESSION['user_id']);
$demande = new Demande();
$demandes = $demande->getDemandesByUser($_SESSION['user_id'], $_SESSION['role']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - ULPGL-Goma</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/modern-style.css">
    <style>
        body {
            background: #f8f9fa;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="#">
                <i class="fas fa-graduation-cap"></i>
                ADUL
            </a>
            
            <!-- Menu responsive -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <!-- Menu étudiant -->
                    <?php if ($_SESSION['role'] === 'etudiant'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                <i class="fas fa-tachometer-alt"></i> Tableau de bord
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="demande.php">
                                <i class="fas fa-plus-circle"></i> Nouvelle demande
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <!-- Menu SAF -->
                    <?php if ($_SESSION['role'] === 'saf'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                <i class="fas fa-tachometer-alt"></i> Tableau de bord
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="saf/honoraire_list.php">
                                <i class="fas fa-money-bill-wave"></i> Dossiers honoraires
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="saf/honoraire_create.php">
                                <i class="fas fa-plus-circle"></i> Nouveau dossier
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <!-- Menu Comptable -->
                    <?php if ($_SESSION['role'] === 'comptable'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                <i class="fas fa-tachometer-alt"></i> Tableau de bord
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="saf/honoraire_list.php">
                                <i class="fas fa-money-bill-wave"></i> Dossiers honoraires
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <!-- Menu Doyen -->
                    <?php if ($_SESSION['role'] === 'doyen'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                <i class="fas fa-tachometer-alt"></i> Tableau de bord
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="saf/honoraire_list.php">
                                <i class="fas fa-money-bill-wave"></i> Dossiers honoraires
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <!-- Menu SGA -->
                    <?php if ($_SESSION['role'] === 'sga'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                <i class="fas fa-tachometer-alt"></i> Tableau de bord
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="saf/honoraire_list.php">
                                <i class="fas fa-money-bill-wave"></i> Dossiers honoraires
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <!-- Menu Admin Budget (AB) -->
                    <?php if ($_SESSION['role'] === 'admin_budget'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="saf/honoraire_list.php">
                                <i class="fas fa-money-bill-wave"></i> Dossiers honoraires
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <!-- Menu Recteur -->
                    <?php if ($_SESSION['role'] === 'recteur'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="saf/honoraire_list.php">
                                <i class="fas fa-money-bill-wave"></i> Dossiers honoraires
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <!-- Menu Bibliothèque -->
                    <?php if ($_SESSION['role'] === 'bibliotheque'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                <i class="fas fa-tachometer-alt"></i> Tableau de bord
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <!-- Menu Direction Scolarité -->
                    <?php if ($_SESSION['role'] === 'direction_scolarite'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                <i class="fas fa-tachometer-alt"></i> Tableau de bord
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <!-- Menu Admin -->
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                <i class="fas fa-tachometer-alt"></i> Tableau de bord
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="admin/dashboard.php">
                                <i class="fas fa-shield-alt"></i> Administration
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
                
                <ul class="navbar-nav ms-auto">
                    <!-- Notifications dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle position-relative" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-bell"></i>
                            <?php if ($unread_count > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    <?= $unread_count ?>
                                </span>
                            <?php endif; ?>
                            Notifications
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" style="width: 300px;">
                            <li><h6 class="dropdown-header">Notifications</h6></li>
                            <?php if (empty($recent_notifications)): ?>
                                <li><span class="dropdown-item-text text-muted">Aucune notification</span></li>
                            <?php else: ?>
                                <?php foreach ($recent_notifications as $notif): ?>
                                    <li>
                                        <a class="dropdown-item" href="notifications.php?read=<?= $notif['id'] ?>">
                                            <div class="d-flex flex-column">
                                                <strong><?= htmlspecialchars($notif['titre']) ?></strong>
                                                <small class="text-muted"><?= substr(htmlspecialchars($notif['message']), 0, 50) ?>...</small>
                                                <small class="text-muted"><?= date('d/m/Y H:i', strtotime($notif['date_creation'])) ?></small>
                                            </div>
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                <?php endforeach; ?>
                                <li>
                                    <a class="dropdown-item text-center" href="notifications.php">
                                        Voir toutes les notifications
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item text-center text-primary" href="#" 
                                    onclick="markAllAsRead()">
                                        Marquer tout comme lu
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </li>
                    
                    <!-- User info and logout -->
                    <li class="nav-item">
                        <span class="nav-link text-dark"><?= htmlspecialchars($_SESSION['nom']) ?> (<?= htmlspecialchars($_SESSION['role']) ?>)</span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">
                            <i class="fas fa-sign-out-alt"></i> Déconnexion
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="main-content">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-tachometer-alt"></i>
                Tableau de bord
            </h1>
            <?php if ($_SESSION['role'] === 'etudiant'): ?>
                <a href="demande.php" class="btn btn-success">
                    <i class="fas fa-plus-circle"></i> Nouvelle demande
                </a>
            <?php endif; ?>
        </div>
        
        <div class="content-box">
            <div class="card border-0">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0"><i class="fas fa-list-alt text-primary"></i> Liste des demandes</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Référence</th>
                                    <?php if ($_SESSION['role'] !== 'etudiant'): ?>
                                        <th>Étudiant</th>
                                    <?php endif; ?>
                                    <th>Description</th>
                                    <th>Statut</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($demandes as $d): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($d['reference']) ?></strong></td>
                                        <?php if ($_SESSION['role'] !== 'etudiant'): ?>
                                            <td><?= htmlspecialchars($d['prenom'] . ' ' . $d['nom']) ?> (<?= htmlspecialchars($d['matricule']) ?>)</td>
                                        <?php endif; ?>
                                        <td><?= htmlspecialchars(substr($d['description'], 0, 50)) ?>...</td>
                                        <td>
                                            <?php
                                            $badges = [
                                                'en_attente_saf' => 'warning',
                                                'en_attente_comptable' => 'info',
                                                'en_attente_bibliotheque' => 'secondary',
                                                'en_attente_scolarite' => 'primary',
                                                'en_attente_doyen' => 'dark',
                                                'en_attente_sga' => 'light',
                                                'valide' => 'success',
                                                'rejete' => 'danger',
                                                'finalise' => 'success'
                                            ];
                                            $badge_class = $badges[$d['statut']] ?? 'secondary';
                                            ?>
                                            <span class="badge bg-<?= $badge_class ?>">
                                                <?= str_replace('_', ' ', htmlspecialchars($d['statut'])) ?>
                                            </span>
                                        </td>
                                        <td><small class="text-muted"><?= date('d/m/Y H:i', strtotime($d['date_soumission'])) ?></small></td>
                                        <td>
                                            <a href="details_demande.php?id=<?= $d['id'] ?>" 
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
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function markAllAsRead() {
            fetch('api/mark_notifications_read.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        }
    </script>
</body>
</html>