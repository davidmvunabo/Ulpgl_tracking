<?php
session_start();
require_once '../includes/session.php';
require_once '../includes/functions.php';
require_once '../classes/Admin.php';

verifierConnexion();
verifierRole('admin');

$admin = new Admin();

// Traitement des actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'block':
                $result = $admin->blockUser($_POST['user_id'], $_SESSION['user_id'], $_POST['duree'] ?? 30);
                $_SESSION['message'] = $result['message'];
                $_SESSION['message_type'] = $result['success'] ? 'success' : 'danger';
                break;
                
            case 'unblock':
                $result = $admin->unblockUser($_POST['user_id'], $_SESSION['user_id']);
                $_SESSION['message'] = $result['message'];
                $_SESSION['message_type'] = $result['success'] ? 'success' : 'danger';
                break;
                
            case 'reset_password':
                $result = $admin->resetPassword($_POST['user_id'], $_SESSION['user_id']);
                if ($result['success']) {
                    $_SESSION['message'] = $result['message'] . " - Nouveau mot de passe: " . $result['password'];
                } else {
                    $_SESSION['message'] = $result['message'];
                }
                $_SESSION['message_type'] = $result['success'] ? 'success' : 'danger';
                break;
        }
        header('Location: users.php');
        exit();
    }
}

// Filtres
$filters = [];
if (isset($_GET['role']) && !empty($_GET['role'])) {
    $filters['role'] = $_GET['role'];
}
if (isset($_GET['est_actif'])) {
    $filters['est_actif'] = $_GET['est_actif'];
}
if (isset($_GET['search'])) {
    $filters['search'] = $_GET['search'];
}

$users = $admin->getAllUsers($filters);
$roles = $admin->getAllRoles();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des utilisateurs - Administration</title>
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
    <nav class="navbar navbar-expand-lg sticky-top" style="background: #1f2937 !important;">
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="#">
                <i class="fas fa-shield-alt me-2"></i>Administration ADUL
            </a>
            <div class="navbar-nav ms-auto">
                <span class="nav-link text-white">
                    <i class="fas fa-user-circle me-1"></i>Admin: <?= htmlspecialchars($_SESSION['nom']) ?>
                </span>
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                </a>
                <a class="nav-link" href="../logout.php">
                    <i class="fas fa-sign-out-alt me-1"></i> Déconnexion
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-2 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="list-group list-group-flush">
                        <a href="dashboard.php" class="list-group-item list-group-item-action border-0">
                            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                        </a>
                        <a href="users.php" class="list-group-item list-group-item-action active border-0 rounded-0">
                            <i class="fas fa-users me-2"></i> Utilisateurs
                        </a>
                        <a href="roles.php" class="list-group-item list-group-item-action border-0">
                            <i class="fas fa-shield-alt me-2"></i> Rôles & Permissions
                        </a>
                        <a href="logs.php" class="list-group-item list-group-item-action border-0">
                            <i class="fas fa-history me-2"></i> Logs d'activité
                        </a>
                        <a href="backup.php" class="list-group-item list-group-item-action border-0">
                            <i class="fas fa-database me-2"></i> Sauvegardes
                        </a>
                        <a href="settings.php" class="list-group-item list-group-item-action border-0">
                            <i class="fas fa-cogs me-2"></i> Paramètres
                        </a>
                        <a href="reports.php" class="list-group-item list-group-item-action border-0">
                            <i class="fas fa-chart-bar me-2"></i> Rapports
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Main content -->
            <div class="col-lg-10">
                <div class="page-header">
                    <h1 class="page-title">
                        <i class="fas fa-users"></i>
                        Gestion des utilisateurs
                    </h1>
                    <a href="user_create.php" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i> Nouvel utilisateur
                    </a>
                </div>
                
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <?php if (isset($_SESSION['message'])): ?>
                            <div class="alert alert-<?= $_SESSION['message_type'] ?> alert-dismissible fade show">
                                <i class="fas fa-<?= $_SESSION['message_type'] === 'success' ? 'check-circle' : 'exclamation-circle' ?> me-2"></i>
                                <?= $_SESSION['message'] ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                            <?php unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
                        <?php endif; ?>
                        
                        <!-- Filtres -->
                        <form method="GET" class="row g-3 mb-4">
                            <div class="col-md-3">
                                <select name="role" class="form-select">
                                    <option value="">Tous les rôles</option>
                                    <?php foreach ($roles as $role): ?>
                                        <option value="<?= $role['nom'] ?>" <?= (isset($_GET['role']) && $_GET['role'] == $role['nom']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($role['nom']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select name="est_actif" class="form-select">
                                    <option value="">Tous</option>
                                    <option value="1" <?= (isset($_GET['est_actif']) && $_GET['est_actif'] == '1') ? 'selected' : '' ?>>Actifs</option>
                                    <option value="0" <?= (isset($_GET['est_actif']) && $_GET['est_actif'] == '0') ? 'selected' : '' ?>>Inactifs</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="search" class="form-control" placeholder="Rechercher..." value="<?= $_GET['search'] ?? '' ?>">
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter me-1"></i> Filtrer
                                </button>
                                <a href="users.php" class="btn btn-secondary">
                                    <i class="fas fa-redo me-1"></i> Réinitialiser
                                </a>
                            </div>
                        </form>
                        
                        <div class="table-responsive">
                            <table class="table table-hover" id="usersTable">
                                <thead>
                                    <tr>
                                        <th><i class="fas fa-id-card me-1"></i>Matricule</th>
                                        <th><i class="fas fa-user me-1"></i>Nom & Prénom</th>
                                        <th><i class="fas fa-envelope me-1"></i>Email</th>
                                        <th><i class="fas fa-user-tag me-1"></i>Rôle</th>
                                        <th><i class="fas fa-toggle-on me-1"></i>Statut</th>
                                        <th><i class="fas fa-clock me-1"></i>Dernière connexion</th>
                                        <th><i class="fas fa-calendar me-1"></i>Date création</th>
                                        <th><i class="fas fa-cogs me-1"></i>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($users as $user): ?>
                                        <tr>
                                            <td><strong><?= htmlspecialchars($user['matricule']) ?></strong></td>
                                            <td><?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?></td>
                                            <td><?= htmlspecialchars($user['email']) ?></td>
                                            <td><span class="badge bg-info"><?= htmlspecialchars($user['role_nom']) ?></span></td>
                                            <td>
                                                <?php if ($user['est_actif']): ?>
                                                    <span class="badge bg-success"><i class="fas fa-check me-1"></i>Actif</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger"><i class="fas fa-ban me-1"></i>Inactif</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><small class="text-muted"><?= $user['derniere_connexion'] ? date('d/m/Y H:i', strtotime($user['derniere_connexion'])) : 'Jamais' ?></small></td>
                                            <td><small class="text-muted"><?= date('d/m/Y', strtotime($user['date_creation'])) ?></small></td>
                                            <td>
                                                <div class="action-buttons">
                                                    <a href="user_edit.php?id=<?= $user['id'] ?>" class="action-btn edit" title="Modifier">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <?php if ($user['est_actif']): ?>
                                                        <button type="button" class="action-btn delete" title="Bloquer" data-bs-toggle="modal" data-bs-target="#blockModal<?= $user['id'] ?>">
                                                            <i class="fas fa-lock"></i>
                                                        </button>
                                                    <?php else: ?>
                                                        <form method="POST" style="display: inline;">
                                                            <input type="hidden" name="action" value="unblock">
                                                            <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                                            <button type="submit" class="action-btn" style="background: #ecfdf5; color: #059669;" onclick="return confirm('Débloquer cet utilisateur ?')">
                                                                <i class="fas fa-unlock"></i>
                                                            </button>
                                                        </form>
                                                    <?php endif; ?>
                                                    <button type="button" class="action-btn view" title="Reset mot de passe" data-bs-toggle="modal" data-bs-target="#resetModal<?= $user['id'] ?>">
                                                        <i class="fas fa-key"></i>
                                                    </button>
                                                </div>
                                                
                                                <!-- Modal Blocage -->
                                                <div class="modal fade" id="blockModal<?= $user['id'] ?>" tabindex="-1">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <form method="POST">
                                                                <input type="hidden" name="action" value="block">
                                                                <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title"><i class="fas fa-lock me-2"></i>Bloquer l'utilisateur</h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <p>Voulez-vous bloquer <strong><?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?></strong> ?</p>
                                                                    <div class="mb-3">
                                                                        <label for="duree" class="form-label">Durée de blocage (minutes)</label>
                                                                        <input type="number" class="form-control" name="duree" value="30" min="1" max="1440">
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                                    <button type="submit" class="btn btn-danger">Bloquer</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <!-- Modal Reset Password -->
                                                <div class="modal fade" id="resetModal<?= $user['id'] ?>" tabindex="-1">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <form method="POST">
                                                                <input type="hidden" name="action" value="reset_password">
                                                                <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title"><i class="fas fa-key me-2"></i>Réinitialiser le mot de passe</h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <p>Voulez-vous réinitialiser le mot de passe de <strong><?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?></strong> ?</p>
                                                                    <div class="alert alert-warning">
                                                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                                                        Un nouveau mot de passe sera généré et envoyé par email.
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                                    <button type="submit" class="btn btn-warning">Réinitialiser</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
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
    </div>
    
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    $(document).ready(function() {
        $('#usersTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/fr-FR.json'
            },
            pageLength: 25,
            order: [[6, 'desc']]
        });
    });
    </script>
</body>
</html>
