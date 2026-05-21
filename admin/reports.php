<?php
session_start();
require_once '../includes/session.php';
require_once '../includes/functions.php';
require_once '../classes/Audit.php';

verifierConnexion();
verifierRole('admin');

$audit = new Audit();

// Récupérer les données pour les rapports
$stats = $audit->getStats();

// Récupérer les logs du jour
$today_logs = $audit->getLogs([
    'date_debut' => date('Y-m-d 00:00:00'),
    'date_fin' => date('Y-m-d 23:59:59')
], 100);

// Récupérer les logs des 7 derniers jours
$week_logs = $audit->getLogs([
    'date_debut' => date('Y-m-d H:i:s', strtotime('-7 days')),
    'date_fin' => date('Y-m-d H:i:s')
], 100);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapports - Administration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/modern-style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                <h4 class="fw-bold text-dark mb-1">Rapports et statistiques</h4>
                <p class="text-muted mb-0">Tableau de bord analytique</p>
            </div>
        </div>

        <!-- Statistiques générales -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon bg-primary-light">
                        <i class="fas fa-list text-primary"></i>
                    </div>
                    <div class="stat-content">
                        <p class="text-muted mb-0">Total des logs</p>
                        <h4 class="fw-bold mb-0"><?= $stats['total'] ?></h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon bg-success-light">
                        <i class="fas fa-tasks text-success"></i>
                    </div>
                    <div class="stat-content">
                        <p class="text-muted mb-0">Actions différentes</p>
                        <h4 class="fw-bold mb-0"><?= count($stats['par_action']) ?></h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon bg-warning-light">
                        <i class="fas fa-calendar-check text-warning"></i>
                    </div>
                    <div class="stat-content">
                        <p class="text-muted mb-0">Journées actives (7j)</p>
                        <h4 class="fw-bold mb-0"><?= count($stats['par_jour']) ?></h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon bg-info-light">
                        <i class="fas fa-users text-info"></i>
                    </div>
                    <div class="stat-content">
                        <p class="text-muted mb-0">Utilisateurs actifs</p>
                        <h4 class="fw-bold mb-0"><?= count($stats['top_users']) ?></h4>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Graphiques -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <h5 class="fw-bold mb-0"><i class="fas fa-chart-bar me-2 text-primary"></i>Actions les plus effectuées</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="actionsChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <h5 class="fw-bold mb-0"><i class="fas fa-chart-line me-2 text-success"></i>Activité quotidienne (7 derniers jours)</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="dailyChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Top utilisateurs -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0">
                <h5 class="fw-bold mb-0"><i class="fas fa-user-clock me-2 text-info"></i>Utilisateurs les plus actifs</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Utilisateur</th>
                                <th>Nombre d'actions</th>
                                <th>Dernière activité</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($stats['top_users'] as $user): ?>
                                <tr>
                                    <td class="ps-4 fw-medium">
                                        <i class="fas fa-user text-muted me-2"></i>
                                        <?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?>
                                    </td>
                                    <td><span class="badge badge-primary"><?= $user['nb'] ?></span></td>
                                    <td><?= date('d/m/Y', strtotime($user['date_log'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Logs du jour -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0">
                <h5 class="fw-bold mb-0"><i class="fas fa-calendar-day me-2 text-success"></i>Activité du jour</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Date</th>
                                <th>Utilisateur</th>
                                <th>Action</th>
                                <th>Description</th>
                                <th>IP</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($today_logs as $log): ?>
                                <tr>
                                    <td class="ps-4"><?= date('H:i:s', strtotime($log['date_log'])) ?></td>
                                    <td><?= htmlspecialchars($log['prenom'] . ' ' . $log['nom']) ?></td>
                                    <td><span class="badge badge-info"><?= htmlspecialchars($log['action']) ?></span></td>
                                    <td><?= htmlspecialchars($log['description']) ?></td>
                                    <td class="text-muted"><?= htmlspecialchars($log['ip_address']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Logs de la semaine -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h5 class="fw-bold mb-0"><i class="fas fa-calendar-week me-2 text-warning"></i>Activité des 7 derniers jours</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Date</th>
                                <th>Utilisateur</th>
                                <th>Action</th>
                                <th>Description</th>
                                <th>IP</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($week_logs as $log): ?>
                                <tr>
                                    <td class="ps-4"><?= date('d/m/Y H:i', strtotime($log['date_log'])) ?></td>
                                    <td><?= htmlspecialchars($log['prenom'] . ' ' . $log['nom']) ?></td>
                                    <td><span class="badge badge-info"><?= htmlspecialchars($log['action']) ?></span></td>
                                    <td><?= htmlspecialchars($log['description']) ?></td>
                                    <td class="text-muted"><?= htmlspecialchars($log['ip_address']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    // Graphique des actions les plus effectuées
    const ctx1 = document.getElementById('actionsChart').getContext('2d');
    new Chart(ctx1, {
        type: 'bar',
        data: {
            labels: [<?php foreach ($stats['par_action'] as $action): ?>"<?= htmlspecialchars($action['action']) ?>",<?php endforeach; ?>],
            datasets: [{
                label: "Nombre d'actions",
                data: [<?php foreach ($stats['par_action'] as $action): ?><?= $action['nb'] ?>,<?php endforeach; ?>],
                backgroundColor: 'rgba(26, 115, 232, 0.5)',
                borderColor: 'rgba(26, 115, 232, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
    
    // Graphique de l'activité quotidienne
    const ctx2 = document.getElementById('dailyChart').getContext('2d');
    new Chart(ctx2, {
        type: 'line',
        data: {
            labels: [<?php foreach ($stats['par_jour'] as $jour): ?>"<?= date('d/m', strtotime($jour['jour'])) ?>",<?php endforeach; ?>],
            datasets: [{
                label: 'Nombre de logins',
                data: [<?php foreach ($stats['par_jour'] as $jour): ?><?= $jour['nb'] ?>,<?php endforeach; ?>],
                borderColor: 'rgba(56, 161, 105, 1)',
                backgroundColor: 'rgba(56, 161, 105, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
