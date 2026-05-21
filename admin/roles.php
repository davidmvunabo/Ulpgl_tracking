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
            case 'create_role':
                $result = $admin->createRole($_POST['nom'], $_POST['description']);
                $_SESSION['message'] = $result['message'];
                $_SESSION['message_type'] = $result['success'] ? 'success' : 'danger';
                break;
                
            case 'update_role':
                $result = $admin->updateRole($_POST['role_id'], $_POST['nom'], $_POST['description']);
                $_SESSION['message'] = $result['message'];
                $_SESSION['message_type'] = $result['success'] ? 'success' : 'danger';
                break;
                
            case 'update_permissions':
                $permission_ids = $_POST['permissions'] ?? [];
                $result = $admin->updateRolePermissions($_POST['role_id'], $permission_ids);
                $_SESSION['message'] = $result['message'];
                $_SESSION['message_type'] = $result['success'] ? 'success' : 'danger';
                break;
        }
        header('Location: roles.php');
        exit();
    }
}

$roles = $admin->getAllRoles();
$permissions = $admin->getAllPermissions();
$grouped_permissions = [];
foreach ($permissions as $perm) {
    $grouped_permissions[$perm['module']][] = $perm;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des rôles - Administration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/modern-style.css">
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
                        <a href="users.php" class="list-group-item list-group-item-action border-0">
                            <i class="fas fa-users me-2"></i> Utilisateurs
                        </a>
                        <a href="roles.php" class="list-group-item list-group-item-action active border-0 rounded-0">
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
                        <i class="fas fa-shield-alt"></i>
                        Gestion des rôles et permissions
                    </h1>
                </div>
                
                <?php if (isset($_SESSION['message'])): ?>
                    <div class="alert alert-<?= $_SESSION['message_type'] ?> alert-dismissible fade show">
                        <i class="fas fa-<?= $_SESSION['message_type'] === 'success' ? 'check-circle' : 'exclamation-circle' ?> me-2"></i>
                        <?= $_SESSION['message'] ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
                <?php endif; ?>
                
                <div class="row g-4">
                    <!-- Liste des rôles -->
                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-0">
                                <h5 class="mb-0"><i class="fas fa-list text-primary me-2"></i>Rôles existants</h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="p-3">
                                    <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#createRoleModal">
                                        <i class="fas fa-plus me-1"></i> Nouveau rôle
                                    </button>
                                </div>
                                
                                <div class="list-group list-group-flush">
                                    <?php foreach ($roles as $role): ?>
                                        <div class="list-group-item border-0">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <strong><?= htmlspecialchars($role['nom']) ?></strong>
                                                    <br>
                                                    <small class="text-muted"><?= htmlspecialchars($role['description']) ?></small>
                                                    <br>
                                                    <small class="text-primary"><?= $role['nb_users'] ?> utilisateur(s)</small>
                                                </div>
                                                <div>
                                                    <button class="btn btn-sm btn-warning me-1" data-bs-toggle="modal" 
                                                            data-bs-target="#editRoleModal<?= $role['id'] ?>">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" 
                                                            data-bs-target="#permModal<?= $role['id'] ?>">
                                                        <i class="fas fa-shield-alt"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Aide -->
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-0">
                                <h5 class="mb-0"><i class="fas fa-info-circle text-info me-2"></i>Gestion des permissions</h5>
                            </div>
                            <div class="card-body">
                                <p>Les permissions permettent de contrôler précisément ce que chaque rôle peut faire dans le système.</p>
                                
                                <h6>Modules disponibles :</h6>
                                <ul class="list-group list-group-flush">
                                    <?php foreach (array_keys($grouped_permissions) as $module): ?>
                                        <li class="list-group-item border-0">
                                            <i class="fas fa-folder text-primary me-2"></i><strong><?= ucfirst($module) ?></strong> : 
                                            <?php 
                                            $perms = array_map(function($p) { return $p['nom']; }, $grouped_permissions[$module]);
                                            echo implode(', ', $perms);
                                            ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                                
                                <div class="alert alert-warning mt-3">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    Attention : La modification des permissions peut affecter le fonctionnement du système pour les utilisateurs concernés.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal Création Rôle -->
    <div class="modal fade" id="createRoleModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <input type="hidden" name="action" value="create_role">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>Créer un nouveau rôle</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nom" class="form-label">
                                <i class="fas fa-tag text-primary me-1"></i>Nom du rôle *
                            </label>
                            <input type="text" class="form-control" id="nom" name="nom" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">
                                <i class="fas fa-align-left text-primary me-1"></i>Description
                            </label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Créer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Modals Édition Rôles -->
    <?php foreach ($roles as $role): ?>
        <!-- Modal Édition -->
        <div class="modal fade" id="editRoleModal<?= $role['id'] ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="POST">
                        <input type="hidden" name="action" value="update_role">
                        <input type="hidden" name="role_id" value="<?= $role['id'] ?>">
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Modifier le rôle</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="nom<?= $role['id'] ?>" class="form-label">Nom du rôle *</label>
                                <input type="text" class="form-control" id="nom<?= $role['id'] ?>" 
                                       name="nom" value="<?= htmlspecialchars($role['nom']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="description<?= $role['id'] ?>" class="form-label">Description</label>
                                <textarea class="form-control" id="description<?= $role['id'] ?>" 
                                          name="description" rows="3"><?= htmlspecialchars($role['description']) ?></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-warning">Modifier</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Modal Permissions -->
        <div class="modal fade" id="permModal<?= $role['id'] ?>" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form method="POST">
                        <input type="hidden" name="action" value="update_permissions">
                        <input type="hidden" name="role_id" value="<?= $role['id'] ?>">
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="fas fa-shield-alt me-2"></i>Permissions pour le rôle "<?= htmlspecialchars($role['nom']) ?>"</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <?php 
                            $role_perms = $admin->getRolePermissions($role['id']);
                            ?>
                            
                            <?php foreach ($grouped_permissions as $module => $perms): ?>
                                <div class="card mb-3">
                                    <div class="card-header bg-light">
                                        <i class="fas fa-folder text-primary me-2"></i><strong><?= ucfirst($module) ?></strong>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <?php foreach ($perms as $perm): ?>
                                                <div class="col-md-6">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" 
                                                               name="permissions[]" value="<?= $perm['id'] ?>" 
                                                               id="perm<?= $role['id'] ?>_<?= $perm['id'] ?>"
                                                               <?= in_array($perm['id'], $role_perms) ? 'checked' : '' ?>>
                                                        <label class="form-check-label" for="perm<?= $role['id'] ?>_<?= $perm['id'] ?>">
                                                            <strong><?= htmlspecialchars($perm['nom']) ?></strong>
                                                            <br>
                                                            <small class="text-muted"><?= htmlspecialchars($perm['description']) ?></small>
                                                        </label>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-primary">Enregistrer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
