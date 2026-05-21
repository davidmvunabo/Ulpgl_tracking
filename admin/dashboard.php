<?php
session_start();
require_once '../includes/session.php';
require_once '../includes/functions.php';
require_once '../classes/Admin.php';
require_once '../classes/Audit.php';

verifierConnexion();
verifierRole('admin'); // Seul l'admin (role_id=1) peut accéder

$admin = new Admin();
$audit = new Audit();

// Statistiques générales
$stats = [
    'users' => [
        'total' => $admin->countUsers(),
        'actifs' => $admin->countUsers(['est_actif' => 1]),
        'nouveaux' => $admin->countUsers(['date' => 'today'])
    ],
    'demandes' => [
        'total' => $admin->countDemandes(),
        'en_cours' => $admin->countDemandes(['statut' => 'en_cours']),
        'finalisees' => $admin->countDemandes(['statut' => 'finalise'])
    ],
    'honoraires' => [
        'total' => $admin->countHonoraires(),
        'montant_total' => $admin->sumHonoraires(),
        'en_attente' => $admin->countHonoraires(['statut' => 'en_attente'])
    ]
];

// Derniers logs
$recent_logs = $audit->getLogs([], 10, 0);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - ULPGL-Goma</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/modern-style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                <a class="nav-link" href="../dashboard.php">
                    <i class="fas fa-tachometer-alt me-1"></i> Retour au dashboard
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
                        <a href="dashboard.php" class="list-group-item list-group-item-action active border-0 rounded-0">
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
                        <i class="fas fa-cog"></i>
                        Tableau de bord administrateur
                    </h1>
                </div>
                
                <!-- Statistiques -->
                <div class="row g-4 mb-4">
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-icon primary">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?= $stats['users']['total'] ?></h3>
                                <p>Utilisateurs total</p>
                                <small class="text-success"><i class="fas fa-check me-1"></i><?= $stats['users']['actifs'] ?> actifs</small>
                                <span class="text-muted">|</span>
                                <small class="text-primary"><i class="fas fa-plus me-1"></i><?= $stats['users']['nouveaux'] ?> nouveaux</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-icon success">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?= $stats['demandes']['total'] ?></h3>
                                <p>Demandes total</p>
                                <small class="text-warning"><i class="fas fa-clock me-1"></i><?= $stats['demandes']['en_cours'] ?> en cours</small>
                                <span class="text-muted">|</span>
                                <small class="text-success"><i class="fas fa-check me-1"></i><?= $stats['demandes']['finalisees'] ?> finalisées</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-icon warning">
                                <i class="fas fa-money-bill-wave"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?= $stats['honoraires']['total'] ?></h3>
                                <p>Dossiers honoraires</p>
                                <small class="text-danger"><i class="fas fa-hourglass-half me-1"></i><?= $stats['honoraires']['en_attente'] ?> en attente</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-icon danger">
                                <i class="fas fa-dollar-sign"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?= number_format($stats['honoraires']['montant_total'], 0, ',', ' ') ?></h3>
                                <p>Montant total (FC)</p>
                                <small class="text-muted">Honoraires à payer</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Graphiques -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-0">
                                <h5 class="mb-0"><i class="fas fa-chart-line text-primary me-2"></i>Évolution des demandes</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="demandesChart"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-0">
                                <h5 class="mb-0"><i class="fas fa-chart-pie text-primary me-2"></i>Répartition par rôle</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="rolesChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Derniers logs -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-history text-primary me-2"></i>Dernières activités</h5>
                        <a href="logs.php" class="btn btn-sm btn-primary">Voir tout</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th><i class="fas fa-calendar me-1"></i>Date</th>
                                        <th><i class="fas fa-user me-1"></i>Utilisateur</th>
                                        <th><i class="fas fa-bolt me-1"></i>Action</th>
                                        <th><i class="fas fa-align-left me-1"></i>Description</th>
                                        <th><i class="fas fa-globe me-1"></i>IP</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_logs as $log): ?>
                                        <tr>
                                            <td><small><?= date('d/m/Y H:i', strtotime($log['date_log'])) ?></small></td>
                                            <td><?= htmlspecialchars(($log['prenom'] ?? '') . ' ' . ($log['nom'] ?? 'Système')) ?></td>
                                            <td><span class="badge bg-info"><?= htmlspecialchars($log['action']) ?></span></td>
                                            <td><?= htmlspecialchars($log['description']) ?></td>
                                            <td><small class="text-muted"><?= htmlspecialchars($log['ip_address']) ?></small></td>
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
    
    <script>
    // Graphique des demandes
    const ctx1 = document.getElementById('demandesChart').getContext('2d');
    new Chart(ctx1, {
        type: 'line',
        data: {
            labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun', 'Jul', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc'],
            datasets: [{
                label: 'Demandes',
                data: [12, 19, 3, 5, 2, 3, 10, 15, 8, 12, 18, 22],
                borderColor: '#1a73e8',
                backgroundColor: 'rgba(26, 115, 232, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            }
        }
    });
    
    // Graphique des rôles
    const ctx2 = document.getElementById('rolesChart').getContext('2d');
    new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: ['Étudiants', 'SAF', 'Comptables', 'Doyens', 'SGA', 'Autres'],
            datasets: [{
                data: [150, 5, 3, 4, 2, 10],
                backgroundColor: [
                    '#1a73e8',
                    '#34a853',
                    '#f59e0b',
                    '#0ea5e9',
                    '#dc2626',
                    '#6b7280'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true,
                    position: 'right'
                }
            }
        }
    });
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
