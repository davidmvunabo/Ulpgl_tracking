<?php
session_start();
require_once '../includes/session.php';
require_once '../includes/functions.php';
require_once '../classes/Admin.php';

verifierConnexion();
verifierRole('admin');

$admin = new Admin();

// Récupérer les paramètres
$db = Database::getInstance()->getConnection();
$sql = "SELECT * FROM parametres ORDER BY cle";
$stmt = $db->query($sql);
$settings = $stmt->fetchAll();

// Traitement mise à jour
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST['settings'] as $cle => $valeur) {
        $sql = "UPDATE parametres SET valeur = :valeur WHERE cle = :cle";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':cle' => $cle,
            ':valeur' => is_array($valeur) ? json_encode($valeur) : $valeur
        ]);
    }
    
    $_SESSION['message'] = "Paramètres mis à jour avec succès";
    $_SESSION['message_type'] = 'success';
    header('Location: settings.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paramètres système - Administration</title>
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
                        <a href="roles.php" class="list-group-item list-group-item-action border-0">
                            <i class="fas fa-shield-alt me-2"></i> Rôles & Permissions
                        </a>
                        <a href="logs.php" class="list-group-item list-group-item-action border-0">
                            <i class="fas fa-history me-2"></i> Logs d'activité
                        </a>
                        <a href="backup.php" class="list-group-item list-group-item-action border-0">
                            <i class="fas fa-database me-2"></i> Sauvegardes
                        </a>
                        <a href="settings.php" class="list-group-item list-group-item-action active border-0 rounded-0">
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
                        <i class="fas fa-cogs"></i>
                        Paramètres du système
                    </h1>
                </div>
                
                <?php if (isset($_SESSION['message'])): ?>
                    <div class="alert alert-<?= $_SESSION['message_type'] ?> alert-dismissible fade show">
                        <i class="fas fa-check-circle me-2"></i>
                        <?= $_SESSION['message'] ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
                <?php endif; ?>
                
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <h5 class="mb-0"><i class="fas fa-sliders-h text-primary me-2"></i>Configuration</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="row">
                                <?php foreach ($settings as $setting): ?>
                                    <div class="col-md-6 mb-4">
                                        <label for="<?= htmlspecialchars($setting['cle']) ?>" class="form-label">
                                            <i class="fas fa-cog text-primary me-1"></i>
                                            <?= ucfirst(str_replace('_', ' ', htmlspecialchars($setting['cle']))) ?>
                                        </label>
                                        
                                        <?php if ($setting['type'] == 'boolean'): ?>
                                            <select class="form-select" id="<?= htmlspecialchars($setting['cle']) ?>" 
                                                    name="settings[<?= htmlspecialchars($setting['cle']) ?>]">
                                                <option value="true" <?= $setting['valeur'] == 'true' ? 'selected' : '' ?>>Oui</option>
                                                <option value="false" <?= $setting['valeur'] == 'false' ? 'selected' : '' ?>>Non</option>
                                            </select>
                                            
                                        <?php elseif ($setting['type'] == 'json'): ?>
                                            <?php $valeurs = json_decode($setting['valeur'], true); ?>
                                            <?php if (is_array($valeurs)): ?>
                                                <div class="border p-2 rounded">
                                                    <?php foreach ($valeurs as $index => $val): ?>
                                                        <div class="input-group mb-2">
                                                            <input type="text" class="form-control" 
                                                                   name="settings[<?= htmlspecialchars($setting['cle']) ?>][]" 
                                                                   value="<?= htmlspecialchars($val) ?>">
                                                            <button type="button" class="btn btn-danger" onclick="this.parentElement.remove()">
                                                                <i class="fas fa-times"></i>
                                                            </button>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                                <button type="button" class="btn btn-sm btn-success mt-2" 
                                                        onclick="addJsonValue('<?= htmlspecialchars($setting['cle']) ?>')">
                                                    <i class="fas fa-plus me-1"></i> Ajouter
                                                </button>
                                            <?php endif; ?>
                                            
                                        <?php elseif ($setting['type'] == 'number'): ?>
                                            <input type="number" class="form-control" id="<?= htmlspecialchars($setting['cle']) ?>" 
                                                   name="settings[<?= htmlspecialchars($setting['cle']) ?>]" 
                                                   value="<?= htmlspecialchars($setting['valeur']) ?>">
                                                
                                        <?php else: ?>
                                            <input type="text" class="form-control" id="<?= htmlspecialchars($setting['cle']) ?>" 
                                                   name="settings[<?= htmlspecialchars($setting['cle']) ?>]" 
                                                   value="<?= htmlspecialchars($setting['valeur']) ?>">
                                        <?php endif; ?>
                                        
                                        <small class="text-muted"><?= htmlspecialchars($setting['description']) ?></small>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                La modification de certains paramètres peut nécessiter un redémarrage du système.
                            </div>
                            
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Enregistrer les modifications
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    function addJsonValue(key) {
        const container = document.createElement('div');
        container.className = 'input-group mb-2';
        container.innerHTML = `
            <input type="text" class="form-control" name="settings[${key}][]" value="">
            <button type="button" class="btn btn-danger" onclick="this.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        `;
        
        document.querySelector(`[name="settings[${key}][]"]`).parentElement.parentElement.appendChild(container);
    }
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
