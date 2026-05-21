<?php
session_start();
require_once 'includes/session.php';
require_once 'includes/functions.php';
require_once 'classes/User.php';

verifierConnexion();

$user = new User();
$user_info = $user->getUserById($_SESSION['user_id']);

// Traitement du formulaire de mise à jour
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $data = [
            'nom' => sanitizeInput($_POST['nom']),
            'prenom' => sanitizeInput($_POST['prenom']),
            'email' => sanitizeInput($_POST['email']),
            'telephone' => sanitizeInput($_POST['telephone']),
            'adresse' => sanitizeInput($_POST['adresse'])
        ];
        
        if ($user->updateProfile($_SESSION['user_id'], $data)) {
            $_SESSION['nom'] = $data['nom'];
            $_SESSION['prenom'] = $data['prenom'];
            $_SESSION['email'] = $data['email'];
            
            $success = "Profil mis à jour avec succès";
            $user_info = $user->getUserById($_SESSION['user_id']);
        } else {
            $error = "Erreur lors de la mise à jour";
        }
    }
    
    if (isset($_POST['change_password'])) {
        $result = $user->changePassword(
            $_SESSION['user_id'],
            $_POST['old_password'],
            $_POST['new_password']
        );
        
        if ($result['success']) {
            $success = $result['message'];
        } else {
            $error = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil - ULPGL-Goma</title>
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
                <i class="fas fa-user-circle"></i>
                Mon Profil
            </h1>
        </div>
        
        <?php if (isset($success)): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i>
                <?= htmlspecialchars($success) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?= htmlspecialchars($error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-id-card me-2"></i>Informations personnelles</h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <div class="avatar avatar-lg mx-auto mb-3" style="width: 80px; height: 80px; font-size: 32px;">
                                <?= strtoupper(substr($user_info['prenom'], 0, 1) . substr($user_info['nom'], 0, 1)) ?>
                            </div>
                            <h5><?= htmlspecialchars($user_info['prenom'] . ' ' . $user_info['nom']) ?></h5>
                            <span class="badge bg-info"><?= htmlspecialchars($user_info['role_nom']) ?></span>
                        </div>
                        <hr>
                        <p><i class="fas fa-id-card text-primary me-2"></i><strong>Matricule:</strong> <?= htmlspecialchars($user_info['matricule']) ?></p>
                        <p><i class="fas fa-envelope text-primary me-2"></i><strong>Email:</strong> <?= htmlspecialchars($user_info['email']) ?></p>
                        <p><i class="fas fa-phone text-primary me-2"></i><strong>Téléphone:</strong> <?= htmlspecialchars($user_info['telephone'] ?? 'Non renseigné') ?></p>
                        <p><i class="fas fa-calendar text-primary me-2"></i><strong>Date inscription:</strong> <?= date('d/m/Y', strtotime($user_info['date_creation'])) ?></p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0">
                        <h5 class="mb-0"><i class="fas fa-edit text-primary me-2"></i>Modifier mon profil</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nom" class="form-label">
                                        <i class="fas fa-user text-primary me-1"></i>Nom
                                    </label>
                                    <input type="text" class="form-control" id="nom" name="nom" 
                                           value="<?= htmlspecialchars($user_info['nom']) ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="prenom" class="form-label">
                                        <i class="fas fa-user text-primary me-1"></i>Prénom
                                    </label>
                                    <input type="text" class="form-control" id="prenom" name="prenom" 
                                           value="<?= htmlspecialchars($user_info['prenom']) ?>" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope text-primary me-1"></i>Email
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="<?= htmlspecialchars($user_info['email']) ?>" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="telephone" class="form-label">
                                    <i class="fas fa-phone text-primary me-1"></i>Téléphone
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                    <input type="tel" class="form-control" id="telephone" name="telephone" 
                                           value="<?= htmlspecialchars($user_info['telephone'] ?? '') ?>">
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label for="adresse" class="form-label">
                                    <i class="fas fa-map-marker-alt text-primary me-1"></i>Adresse
                                </label>
                                <textarea class="form-control" id="adresse" name="adresse" rows="3"><?= htmlspecialchars($user_info['adresse'] ?? '') ?></textarea>
                            </div>
                            
                            <button type="submit" name="update_profile" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Mettre à jour
                            </button>
                        </form>
                    </div>
                </div>
                
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <h5 class="mb-0"><i class="fas fa-key text-warning me-2"></i>Changer mon mot de passe</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label for="old_password" class="form-label">
                                    <i class="fas fa-lock text-primary me-1"></i>Ancien mot de passe
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-key"></i></span>
                                    <input type="password" class="form-control" id="old_password" name="old_password" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="new_password" class="form-label">
                                    <i class="fas fa-lock text-primary me-1"></i>Nouveau mot de passe
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-key"></i></span>
                                    <input type="password" class="form-control" id="new_password" name="new_password" required>
                                </div>
                                <small class="text-muted">Minimum 8 caractères</small>
                            </div>
                            
                            <div class="mb-4">
                                <label for="confirm_password" class="form-label">
                                    <i class="fas fa-lock text-primary me-1"></i>Confirmer le mot de passe
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-key"></i></span>
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                </div>
                            </div>
                            
                            <button type="submit" name="change_password" class="btn btn-warning">
                                <i class="fas fa-key me-1"></i> Changer le mot de passe
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
