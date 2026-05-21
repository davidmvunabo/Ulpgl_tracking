<?php
session_start();
require_once '../includes/session.php';
require_once '../includes/functions.php';
require_once '../classes/DossierHonoraire.php';
require_once '../classes/PaiementHonoraire.php';

verifierConnexion();

// Vérifier que seul le rôle approprié peut accéder à cette page
$allowed_roles = ['saf', 'doyen', 'sga', 'admin_budget', 'recteur', 'comptable'];
if (!in_array($_SESSION['role'], $allowed_roles)) {
    $_SESSION['error'] = 'Vous n avez pas accès à cette interface';
    header('Location: ../dashboard.php');
    exit();
}

$dossier_id = $_GET['id'] ?? 0;
$dossier = new DossierHonoraire();
$paiement = new PaiementHonoraire();

$info_dossier = $dossier->getDossierById($dossier_id);
$documents = $dossier->getDocuments($dossier_id);
$validations = $dossier->getValidations($dossier_id);

if (!$info_dossier) {
    $_SESSION['error'] = "Dossier non trouvé";
    header('Location: honoraire_list.php');
    exit();
}

// Traitement validation/rejet
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $commentaire = $_POST['commentaire'] ?? '';
    
    $result = $dossier->valider(
        $dossier_id,
        $_SESSION['user_id'],
        $_SESSION['role'],
        $action,
        $commentaire
    );
    
    if ($result['success']) {
        $_SESSION['success'] = $result['message'];
        header("Location: honoraire_view.php?id=$dossier_id");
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
    <title>Dossier honoraire - <?= htmlspecialchars($info_dossier['reference']) ?> - ULPGL-Goma</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/modern-style.css">
    <style>
        body { background: #f8f9fa; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="../dashboard.php">
                <i class="fas fa-graduation-cap"></i>
                ADUL
            </a>
            <div class="navbar-nav ms-auto">
                <span class="nav-link text-dark"><?= htmlspecialchars($_SESSION['role']) ?>: <?= htmlspecialchars($_SESSION['nom']) ?></span>
                <a class="nav-link" href="../profil.php">
                    <i class="fas fa-user me-1"></i> Profil
                </a>
                <a class="nav-link" href="../logout.php">
                    <i class="fas fa-sign-out-alt me-1"></i> Déconnexion
                </a>
            </div>
        </div>
    </nav>

    <div class="main-content">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i>
                <?= $_SESSION['success'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-folder-open"></i>
                Dossier #<?= htmlspecialchars($info_dossier['reference']) ?>
            </h1>
            <span class="badge bg-<?= 
                $info_dossier['statut'] == 'paye' ? 'success' : 
                ($info_dossier['statut'] == 'rejete' ? 'danger' : 'warning') 
            ?>">
                <?= str_replace('_', ' ', htmlspecialchars($info_dossier['statut'])) ?>
            </span>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0">
                        <h5 class="mb-0"><i class="fas fa-info-circle text-primary me-2"></i>Détails du dossier</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="bg-light p-3 rounded"><i class="fas fa-user me-2"></i>Informations enseignant</h6>
                                <p><i class="fas fa-user text-primary me-2"></i><strong>Nom complet:</strong> <?= htmlspecialchars($info_dossier['prenom'] . ' ' . $info_dossier['nom']) ?></p>
                                <p><i class="fas fa-envelope text-primary me-2"></i><strong>Email:</strong> <?= htmlspecialchars($info_dossier['email']) ?></p>
                                <p><i class="fas fa-phone text-primary me-2"></i><strong>Téléphone:</strong> <?= htmlspecialchars($info_dossier['telephone'] ?? 'Non renseigné') ?></p>
                                <p><i class="fas fa-graduation-cap text-primary me-2"></i><strong>Grade:</strong> <?= htmlspecialchars($info_dossier['grade'] ?? 'Non renseigné') ?></p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="bg-light p-3 rounded"><i class="fas fa-briefcase me-2"></i>Informations prestation</h6>
                                <p><i class="fas fa-book-open text-primary me-2"></i><strong>Unité d'enseignement:</strong> <?= htmlspecialchars($info_dossier['unite_enseignement']) ?></p>
                                <p><i class="fas fa-money-bill text-primary me-2"></i><strong>Prix horaire:</strong> <?= number_format($info_dossier['prix_horaire'], 2, ',', ' ') ?> FC</p>
                                <p><i class="fas fa-clock text-primary me-2"></i><strong>Nombre d'heures:</strong> <?= $info_dossier['nombre_heures'] ?></p>
                                <p><i class="fas fa-calculator text-primary me-2"></i><strong>Prix total:</strong> <?= number_format($info_dossier['prix_total'], 2, ',', ' ') ?> FC</p>
                            </div>
                        </div>
                        
                        <?php if ($info_dossier['description']): ?>
                            <div class="mt-3">
                                <h6 class="bg-light p-3 rounded"><i class="fas fa-align-left me-2"></i>Description</h6>
                                <p><?= nl2br(htmlspecialchars($info_dossier['description'])) ?></p>
                            </div>
                        <?php endif; ?>
                        
                        <div class="mt-3">
                            <h6 class="bg-light p-3 rounded"><i class="fas fa-file me-2"></i>Documents</h6>
                            <?php if ($documents): ?>
                                <div class="list-group list-group-flush">
                                    <?php foreach ($documents as $doc): ?>
                                        <div class="list-group-item border-0 d-flex justify-content-between align-items-center">
                                            <span><i class="fas fa-file-pdf text-danger me-2"></i><?= htmlspecialchars($doc['nom_fichier']) ?></span>
                                            <div>
                                                <small class="text-muted me-3"><?= date('d/m/Y', strtotime($doc['date_upload'])) ?></small>
                                                <a href="../traitements/download_honoraire.php?id=<?= $doc['id'] ?>" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-download"></i>
                                                </a>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <p class="text-muted">Aucun document joint</p>
                            <?php endif; ?>
                        </div>
                        
                        <?php if ($validations): ?>
                            <div class="mt-3">
                                <h6 class="bg-light p-3 rounded"><i class="fas fa-history me-2"></i>Historique des validations</h6>
                                <?php foreach ($validations as $val): ?>
                                    <div class="d-flex mb-3">
                                        <div class="flex-shrink-0">
                                            <span class="badge bg-<?= $val['action'] == 'valide' ? 'success' : 'danger' ?>">
                                                <?= htmlspecialchars($val['action']) ?>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <strong><?= htmlspecialchars($val['prenom'] . ' ' . $val['nom']) ?></strong> 
                                            (<?= htmlspecialchars($val['role_nom']) ?>)
                                            <br>
                                            <small class="text-muted">
                                                <?= date('d/m/Y H:i', strtotime($val['date_action'])) ?>
                                            </small>
                                            <?php if ($val['commentaire']): ?>
                                                <p class="mb-0 mt-1"><em><?= htmlspecialchars($val['commentaire']) ?></em></p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <!-- Informations de création -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0">
                        <h6 class="mb-0"><i class="fas fa-info-circle text-info me-2"></i>Informations générales</h6>
                    </div>
                    <div class="card-body">
                        <p><i class="fas fa-user-plus text-primary me-2"></i><strong>Créé par:</strong> <?= htmlspecialchars($info_dossier['createur_prenom'] . ' ' . $info_dossier['createur_nom']) ?></p>
                        <p><i class="fas fa-calendar text-primary me-2"></i><strong>Date création:</strong> <?= date('d/m/Y H:i', strtotime($info_dossier['date_creation'])) ?></p>
                        <p><i class="fas fa-clock text-primary me-2"></i><strong>Mise à jour:</strong> <?= date('d/m/Y H:i', strtotime($info_dossier['date_mise_a_jour'])) ?></p>
                    </div>
                </div>
                
                <!-- Timeline du flux de validation -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0">
                        <h6 class="mb-0"><i class="fas fa-route text-primary me-2"></i>Flux de validation</h6>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            <div class="timeline-item <?= in_array($info_dossier['statut'], ['en_attente_doyen', 'en_attente_sga', 'en_attente_ab', 'en_attente_recteur', 'en_attente_comptable', 'valide', 'paye']) ? 'completed' : '' ?>">
                                <div class="timeline-marker"></div>
                                <div class="timeline-content">
                                    <strong>SAF</strong>
                                    <small class="d-block text-muted">Initialisation</small>
                                </div>
                            </div>
                            <div class="timeline-item <?= in_array($info_dossier['statut'], ['en_attente_sga', 'en_attente_ab', 'en_attente_recteur', 'en_attente_comptable', 'valide', 'paye']) ? 'completed' : ($info_dossier['statut'] == 'en_attente_doyen' ? 'active' : '') ?>">
                                <div class="timeline-marker"></div>
                                <div class="timeline-content">
                                    <strong>Doyen</strong>
                                    <small class="d-block text-muted">Validation académique</small>
                                </div>
                            </div>
                            <div class="timeline-item <?= in_array($info_dossier['statut'], ['en_attente_ab', 'en_attente_recteur', 'en_attente_comptable', 'valide', 'paye']) ? 'completed' : ($info_dossier['statut'] == 'en_attente_sga' ? 'active' : '') ?>">
                                <div class="timeline-marker"></div>
                                <div class="timeline-content">
                                    <strong>SGA</strong>
                                    <small class="d-block text-muted">Validation intermédiaire</small>
                                </div>
                            </div>
                            <div class="timeline-item <?= in_array($info_dossier['statut'], ['en_attente_recteur', 'en_attente_comptable', 'valide', 'paye']) ? 'completed' : ($info_dossier['statut'] == 'en_attente_ab' ? 'active' : '') ?>">
                                <div class="timeline-marker"></div>
                                <div class="timeline-content">
                                    <strong>Admin Budget</strong>
                                    <small class="d-block text-muted">Validation budgétaire</small>
                                </div>
                            </div>
                            <div class="timeline-item <?= in_array($info_dossier['statut'], ['en_attente_comptable', 'valide', 'paye']) ? 'completed' : ($info_dossier['statut'] == 'en_attente_recteur' ? 'active' : '') ?>">
                                <div class="timeline-marker"></div>
                                <div class="timeline-content">
                                    <strong>Recteur</strong>
                                    <small class="d-block text-muted">Validation finale</small>
                                </div>
                            </div>
                            <div class="timeline-item <?= $info_dossier['statut'] == 'paye' ? 'completed' : ($info_dossier['statut'] == 'en_attente_comptable' ? 'active' : '') ?>">
                                <div class="timeline-marker"></div>
                                <div class="timeline-content">
                                    <strong>Comptable</strong>
                                    <small class="d-block text-muted">Paiement</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Actions selon le rôle -->
                <?php if ($_SESSION['role'] == 'doyen' && $info_dossier['statut'] == 'en_attente_doyen'): ?>
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-warning">
                            <h6 class="mb-0"><i class="fas fa-check me-2"></i>Validation du doyen</h6>
                        </div>
                        <div class="card-body">
                            <form method="POST" id="form-doyen">
                                <div class="mb-3">
                                    <label for="commentaire" class="form-label">
                                        <i class="fas fa-comment text-primary me-1"></i>Motif <span class="text-danger">(obligatoire si rejet)</span>
                                    </label>
                                    <textarea class="form-control" id="commentaire" name="commentaire" rows="3"></textarea>
                                </div>
                                <div class="d-grid gap-2">
                                    <button type="submit" name="action" value="valide" class="btn btn-success">
                                        <i class="fas fa-check-circle me-1"></i> Approuver
                                    </button>
                                    <button type="button" class="btn btn-danger" onclick="submitRejet('form-doyen', 'rejete')">
                                        <i class="fas fa-times-circle me-1"></i> Rejeter
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>
                
                <?php if ($_SESSION['role'] == 'sga' && $info_dossier['statut'] == 'en_attente_sga'): ?>
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-warning">
                            <h6 class="mb-0"><i class="fas fa-check me-2"></i>Validation du SGA</h6>
                        </div>
                        <div class="card-body">
                            <form method="POST" id="form-sga">
                                <div class="mb-3">
                                    <label for="commentaire" class="form-label">
                                        <i class="fas fa-comment text-primary me-1"></i>Motif <span class="text-danger">(obligatoire si rejet)</span>
                                    </label>
                                    <textarea class="form-control" id="commentaire" name="commentaire" rows="3"></textarea>
                                </div>
                                <div class="d-grid gap-2">
                                    <button type="submit" name="action" value="valide" class="btn btn-success">
                                        <i class="fas fa-check-circle me-1"></i> Approuver
                                    </button>
                                    <button type="button" class="btn btn-danger" onclick="submitRejet('form-sga', 'rejete')">
                                        <i class="fas fa-times-circle me-1"></i> Rejeter
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>
                
                <?php if ($_SESSION['role'] == 'admin_budget' && $info_dossier['statut'] == 'en_attente_ab'): ?>
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-info text-white">
                            <h6 class="mb-0"><i class="fas fa-coins me-2"></i>Validation de l'Administrateur Budget</h6>
                        </div>
                        <div class="card-body">
                            <p class="text-muted small">
                                <i class="fas fa-info-circle"></i>
                                Veuillez vérifier la disponibilité du budget avant de valider.
                            </p>
                            <form method="POST" id="form-admin-budget">
                                <div class="mb-3">
                                    <label for="commentaire" class="form-label">
                                        <i class="fas fa-comment text-primary me-1"></i>Motif <span class="text-danger">(obligatoire si rejet)</span>
                                    </label>
                                    <textarea class="form-control" id="commentaire" name="commentaire" rows="3" placeholder="Vérification budgétaire..."></textarea>
                                </div>
                                <div class="d-grid gap-2">
                                    <button type="submit" name="action" value="valide" class="btn btn-success">
                                        <i class="fas fa-check-circle me-1"></i> Valider le budget
                                    </button>
                                    <button type="button" class="btn btn-danger" onclick="submitRejet('form-admin-budget', 'rejete')">
                                        <i class="fas fa-times-circle me-1"></i> Rejeter
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>
                
                <?php if ($_SESSION['role'] == 'recteur' && $info_dossier['statut'] == 'en_attente_recteur'): ?>
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h6 class="mb-0"><i class="fas fa-gavel me-2"></i>Validation finale du Recteur</h6>
                        </div>
                        <div class="card-body">
                            <p class="text-muted small">
                                <i class="fas fa-info-circle"></i>
                                Validation finale avant transmission au comptable pour paiement.
                            </p>
                            <form method="POST" id="form-recteur">
                                <div class="mb-3">
                                    <label for="commentaire" class="form-label">
                                        <i class="fas fa-comment text-primary me-1"></i>Motif <span class="text-danger">(obligatoire si rejet)</span>
                                    </label>
                                    <textarea class="form-control" id="commentaire" name="commentaire" rows="3" placeholder="Avis final..."></textarea>
                                </div>
                                <div class="d-grid gap-2">
                                    <button type="submit" name="action" value="valide" class="btn btn-success">
                                        <i class="fas fa-check-double me-1"></i> Valider définitivement
                                    </button>
                                    <button type="button" class="btn btn-danger" onclick="submitRejet('form-recteur', 'rejete')">
                                        <i class="fas fa-times-circle me-1"></i> Rejeter
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>
                
                <?php if ($_SESSION['role'] == 'comptable' && $info_dossier['statut'] == 'en_attente_comptable'): ?>
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-success text-white">
                            <h6 class="mb-0"><i class="fas fa-money-bill me-2"></i>Enregistrement du paiement</h6>
                        </div>
                        <div class="card-body">
                            <form action="paiement_honoraire.php" method="POST">
                                <input type="hidden" name="dossier_id" value="<?= $dossier_id ?>">
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-money-bill-wave me-1"></i> Enregistrer le paiement
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>
                
                <?php if ($info_dossier['statut'] == 'paye'): ?>
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-success text-white">
                            <h6 class="mb-0"><i class="fas fa-check-circle me-2"></i>Paiement effectué</h6>
                        </div>
                        <div class="card-body">
                            <p><i class="fas fa-money-bill text-primary me-2"></i><strong>Montant payé:</strong> <?= number_format($info_dossier['montant_paye'], 2, ',', ' ') ?> FC</p>
                            <p><i class="fas fa-calendar text-primary me-2"></i><strong>Date paiement:</strong> <?= date('d/m/Y', strtotime($info_dossier['date_paiement'])) ?></p>
                            <p><i class="fas fa-credit-card text-primary me-2"></i><strong>Mode:</strong> <?= htmlspecialchars($info_dossier['mode_paiement'] ?? 'N/A') ?></p>
                            <p><i class="fas fa-hashtag text-primary me-2"></i><strong>Référence:</strong> <?= htmlspecialchars($info_dossier['reference_paiement'] ?? 'N/A') ?></p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function submitRejet(formId, actionValue) {
            const form = document.getElementById(formId);
            const commentaire = form.querySelector('[name="commentaire"]');
            
            if (!commentaire.value.trim()) {
                alert('Veuillez saisir le motif du rejet');
                commentaire.focus();
                return false;
            }
            
            // Créer un champ hidden pour l'action
            let actionInput = form.querySelector('input[name="action"]');
            if (!actionInput) {
                actionInput = document.createElement('input');
                actionInput.type = 'hidden';
                actionInput.name = 'action';
                form.appendChild(actionInput);
            }
            actionInput.value = actionValue;
            
            // Confirmer le rejet
            if (confirm('Êtes-vous sûr de vouloir rejeter ce dossier? Un email sera envoyé à l\'enseignant avec le motif.')) {
                form.submit();
            }
        }
    </script>
</body>
</html>
