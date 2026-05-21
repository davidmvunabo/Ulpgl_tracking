<?php
session_start();
require_once 'includes/session.php';
require_once 'includes/functions.php';
require_once 'classes/Notification.php';

verifierConnexion();

$notification = new Notification();

// Marquer une notification comme lue
if (isset($_GET['read'])) {
    $notification->markAsRead($_GET['read'], $_SESSION['user_id']);
    header('Location: notifications.php');
    exit();
}

// Marquer toutes comme lues
if (isset($_GET['read_all'])) {
    $notification->markAllAsRead($_SESSION['user_id']);
    header('Location: notifications.php');
    exit();
}

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

$notifications = $notification->getUserNotifications($_SESSION['user_id'], $limit, $offset);
$total = $notification->countTotal($_SESSION['user_id']);
$totalPages = ceil($total / $limit);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes notifications - ULPGL-Goma</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/modern-style.css">
    <style>
        body { background: #f8f9fa; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-graduation-cap"></i>
                ADUL
            </a>
            <div class="navbar-nav ms-auto">
                <span class="nav-link text-dark"><?= htmlspecialchars($_SESSION['nom']) ?> (<?= htmlspecialchars($_SESSION['role']) ?>)</span>
                <a class="nav-link" href="profil.php">
                    <i class="fas fa-user me-1"></i> Profil
                </a>
                <a class="nav-link" href="logout.php">
                    <i class="fas fa-sign-out-alt me-1"></i> Déconnexion
                </a>
            </div>
        </div>
    </nav>

    <div class="main-content">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-bell"></i>
                Mes notifications
            </h1>
            <?php if (!empty($notifications)): ?>
                <a href="?read_all=1" class="btn btn-outline-primary">
                    <i class="fas fa-check-double me-1"></i> Tout marquer comme lu
                </a>
            <?php endif; ?>
        </div>
        
        <div class="card border-0">
            <div class="card-body p-0">
                <?php if (empty($notifications)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-bell-slash text-muted" style="font-size: 64px;"></i>
                        <h4 class="mt-3 text-muted">Aucune notification</h4>
                        <p class="text-muted">Vous n'avez pas de notification pour le moment.</p>
                        <a href="dashboard.php" class="btn btn-primary mt-2">
                            <i class="fas fa-home me-1"></i> Retour au tableau de bord
                        </a>
                    </div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($notifications as $notif): ?>
                            <div class="list-group-item list-group-item-action <?= !$notif['est_lu'] ? 'bg-primary bg-opacity-10' : '' ?> border-0">
                                <div class="d-flex w-100 justify-content-between align-items-start mb-2">
                                    <h6 class="mb-0">
                                        <?php if (!$notif['est_lu']): ?>
                                            <span class="badge bg-danger me-2">Nouveau</span>
                                        <?php endif; ?>
                                        <?= htmlspecialchars($notif['titre']) ?>
                                    </h6>
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>
                                        <?= date('d/m/Y H:i', strtotime($notif['date_creation'])) ?>
                                    </small>
                                </div>
                                <p class="mb-2 text-muted"><?= nl2br(htmlspecialchars($notif['message'])) ?></p>
                                <?php if (!$notif['est_lu']): ?>
                                    <a href="?read=<?= $notif['id'] ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-check me-1"></i> Marquer comme lu
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if ($totalPages > 1): ?>
                        <nav class="mt-4 px-4 pb-4">
                            <ul class="pagination justify-content-center">
                                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?page=<?= $page - 1 ?>">
                                        <i class="fas fa-chevron-left me-1"></i> Précédent
                                    </a>
                                </li>
                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                    </li>
                                <?php endfor; ?>
                                <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?page=<?= $page + 1 ?>">
                                        Suivant <i class="fas fa-chevron-right ms-1"></i>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
