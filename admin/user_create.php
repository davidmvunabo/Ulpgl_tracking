<?php
session_start();
require_once '../includes/session.php';
require_once '../includes/functions.php';
require_once '../classes/Admin.php';

verifierConnexion();
verifierRole('admin');

$admin = new Admin();
$roles = $admin->getAllRoles();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $admin->createUser($_POST, $_SESSION['user_id']);
    
    if ($result['success']) {
        $_SESSION['message'] = $result['message'] . " - Mot de passe temporaire: " . $result['password'];
        $_SESSION['message_type'] = 'success';
        header('Location: users.php');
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
    <title>Créer un utilisateur - Administration</title>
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
                        <i class="fas fa-user-plus"></i>
                        Créer un nouvel utilisateur
                    </h1>
                </div>
                
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-0">
                                <h5 class="mb-0"><i class="fas fa-user-plus text-primary me-2"></i>Informations de l'utilisateur</h5>
                            </div>
                            <div class="card-body">
                                <?php if (isset($error)): ?>
                                    <div class="alert alert-danger">
                                        <i class="fas fa-exclamation-circle me-2"></i>
                                        <?= htmlspecialchars($error) ?>
                                    </div>
                                <?php endif; ?>
                                
                                <form method="POST">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="matricule" class="form-label">
                                                <i class="fas fa-id-card text-primary me-1"></i>Matricule *
                                            </label>
                                            <input type="text" class="form-control" id="matricule" name="matricule" 
                                                   value="<?= $_POST['matricule'] ?? '' ?>" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="role_id" class="form-label">
                                                <i class="fas fa-user-tag text-primary me-1"></i>Rôle *
                                            </label>
                                            <select class="form-select" id="role_id" name="role_id" required>
                                                <option value="">Sélectionnez...</option>
                                                <?php foreach ($roles as $role): ?>
                                                    <option value="<?= $role['id'] ?>" <?= (isset($_POST['role_id']) && $_POST['role_id'] == $role['id']) ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($role['nom']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="nom" class="form-label">
                                                <i class="fas fa-user text-primary me-1"></i>Nom *
                                            </label>
                                            <input type="text" class="form-control" id="nom" name="nom" 
                                                   value="<?= $_POST['nom'] ?? '' ?>" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="prenom" class="form-label">
                                                <i class="fas fa-user text-primary me-1"></i>Prénom *
                                            </label>
                                            <input type="text" class="form-control" id="prenom" name="prenom" 
                                                   value="<?= $_POST['prenom'] ?? '' ?>" required>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="email" class="form-label">
                                                <i class="fas fa-envelope text-primary me-1"></i>Email *
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                                <input type="email" class="form-control" id="email" name="email" 
                                                       value="<?= $_POST['email'] ?? '' ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="telephone" class="form-label">
                                                <i class="fas fa-phone text-primary me-1"></i>Téléphone
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                                <input type="tel" class="form-control" id="telephone" name="telephone" 
                                                       value="<?= $_POST['telephone'] ?? '' ?>">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="adresse" class="form-label">
                                            <i class="fas fa-map-marker-alt text-primary me-1"></i>Adresse
                                        </label>
                                        <textarea class="form-control" id="adresse" name="adresse" rows="2"><?= $_POST['adresse'] ?? '' ?></textarea>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="password" class="form-label">
                                                <i class="fas fa-lock text-primary me-1"></i>Mot de passe (optionnel)
                                            </label>
                                            <input type="text" class="form-control" id="password" name="password" 
                                                   placeholder="Laisser vide pour générer automatiquement">
                                            <small class="text-muted">Si laissé vide, un mot de passe sera généré</small>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <div class="form-check mt-4">
                                                <input class="form-check-input" type="checkbox" id="est_actif" name="est_actif" value="1" checked>
                                                <label class="form-check-label" for="est_actif">
                                                    <i class="fas fa-check-circle text-success me-1"></i>Compte actif
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Un email de bienvenue sera envoyé à l'utilisateur avec ses identifiants.
                                    </div>
                                    
                                    <div class="d-flex justify-content-between">
                                        <a href="users.php" class="btn btn-secondary">
                                            <i class="fas fa-arrow-left me-1"></i> Annuler
                                        </a>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-1"></i> Créer l'utilisateur
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
