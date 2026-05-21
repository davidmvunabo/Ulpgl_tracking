<?php
session_start();
require_once 'includes/session.php';
require_once 'includes/functions.php';
require_once 'classes/Demande.php';
require_once 'classes/Document.php';
require_once 'classes/User.php';
require_once 'classes/Notification.php';


verifierConnexion();
$notification = new Notification();
$unread_count = $notification->countUnread($_SESSION['user_id']);
$recent_notifications = $notification->getUnreadNotifications($_SESSION['user_id']);

$demande_id = $_GET['id'] ?? 0;
$demande = new Demande();
$document = new Document();
$info_demande = $demande->getDemandeById($demande_id);

// Vérifier que l'utilisateur a le droit de voir cette demande
if (!$info_demande) {
    header('Location: dashboard.php');
    exit();
}

// Récupérer les validations
$sql = "SELECT v.*, u.nom, u.prenom, u.matricule, r.nom as role_nom
        FROM validations v
        JOIN utilisateurs u ON v.validateur_id = u.id
        JOIN roles r ON u.role_id = r.id
        WHERE v.demande_id = :demande_id
        ORDER BY v.date_action DESC";
$stmt = Database::getInstance()->getConnection()->prepare($sql);
$stmt->execute([':demande_id' => $demande_id]);
$validations = $stmt->fetchAll();

// Récupérer les infos du document
$doc_info = $document->getDocumentInfo($demande_id);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de la demande - ULPGL-Goma</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/modern-style.css">
    <script src="https://unpkg.com/pdfjs-dist@2.16.105/build/pdf.min.js"></script>
    <script src="https://unpkg.com/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
    <style>
        body { background: #f8f9fa; }
        .workflow-step {
            position: relative;
            padding: 15px;
            margin-bottom: 10px;
            border-left: 3px solid #dee2e6;
            border-radius: 0 8px 8px 0;
        }
        .workflow-step.completed {
            border-left-color: #34a853;
            background-color: #ecfdf5;
        }
        .workflow-step.active {
            border-left-color: #1a73e8;
            background-color: #e8f0fe;
        }
        .workflow-step.rejected {
            border-left-color: #dc2626;
            background-color: #fef2f2;
        }
        .signature-preview {
            border: 2px dashed #1a73e8;
            padding: 20px;
            text-align: center;
            background-color: #f8f9fa;
            margin-top: 20px;
            border-radius: 12px;
        }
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
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle position-relative" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-bell"></i>
                        <?php if ($unread_count > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                <?= $unread_count ?>
                            </span>
                        <?php endif; ?>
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
                                <a class="dropdown-item text-center" href="notifications.php">Voir toutes les notifications</a>
                            </li>
                            <li>
                                <a class="dropdown-item text-center text-primary" href="#" onclick="markAllAsRead()">Marquer tout comme lu</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
                <a class="nav-link" href="logout.php">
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

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?= $_SESSION['error'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
        
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-file-alt"></i>
                Demande #<?= htmlspecialchars($info_demande['reference']) ?>
            </h1>
            <a href="dashboard.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-1"></i> Retour
            </a>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0">
                        <h5 class="mb-0"><i class="fas fa-info-circle text-primary me-2"></i>Détails de la demande</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><i class="fas fa-user text-primary me-2"></i><strong>Étudiant:</strong> <?= htmlspecialchars($info_demande['prenom'] . ' ' . $info_demande['nom']) ?></p>
                                <p><i class="fas fa-id-card text-primary me-2"></i><strong>Matricule:</strong> <?= htmlspecialchars($info_demande['matricule']) ?></p>
                                <p><i class="fas fa-envelope text-primary me-2"></i><strong>Email:</strong> <?= htmlspecialchars($info_demande['email']) ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><i class="fas fa-calendar text-primary me-2"></i><strong>Date de soumission:</strong> <?= date('d/m/Y H:i', strtotime($info_demande['date_soumission'])) ?></p>
                                <p><i class="fas fa-flag text-primary me-2"></i><strong>Statut actuel:</strong> 
                                    <span class="badge bg-<?= $info_demande['statut'] == 'finalise' ? 'success' : 'warning' ?>">
                                        <?= str_replace('_', ' ', htmlspecialchars($info_demande['statut'])) ?>
                                    </span>
                                </p>
                                <p><i class="fas fa-phone text-primary me-2"></i><strong>Téléphone:</strong> <?= htmlspecialchars($info_demande['telephone'] ?? 'Non renseigné') ?></p>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <div class="alert alert-info">
                                <h6 class="alert-heading"><i class="fas fa-graduation-cap me-2"></i>Informations académiques</h6>
                                <p class="mb-1"><i class="fas fa-university me-2"></i><strong>Faculté:</strong> <?= htmlspecialchars($info_demande['faculte'] ?? 'Non renseignée') ?></p>
                                <p class="mb-1"><i class="fas fa-book me-2"></i><strong>Filière:</strong> <?= htmlspecialchars($info_demande['filiere'] ?? 'Non renseignée') ?></p>
                                <p class="mb-0"><i class="fas fa-users me-2"></i><strong>Promotion:</strong> <?= htmlspecialchars($info_demande['promotion'] ?? 'Non renseignée') ?></p>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <h6><i class="fas fa-align-left text-primary me-2"></i>Description de la demande:</h6>
                            <div class="border p-3 bg-light rounded"><?= nl2br(htmlspecialchars($info_demande['description'])) ?></div>
                        </div>
                        
                        <?php if (!empty($info_demande['proof_file'])): ?>
                        <div class="mt-3">
                            <h6><i class="fas fa-paperclip text-primary me-2"></i>Preuve jointe:</h6>
                            <div class="border p-3 bg-light rounded">
                                <p class="mb-2">
                                    <i class="fas fa-file-alt text-info me-2"></i>
                                    <strong>Fichier:</strong> <?= htmlspecialchars($info_demande['proof_nom_fichier']) ?>
                                </p>
                                <p class="mb-2">
                                    <i class="fas fa-weight-hanging text-muted me-2"></i>
                                    <strong>Taille:</strong> <?= number_format($info_demande['proof_taille'] / 1024, 2) ?> Ko
                                </p>
                                <p class="mb-0">
                                    <i class="fas fa-calendar text-muted me-2"></i>
                                    <strong>Date d'upload:</strong> <?= date('d/m/Y H:i', strtotime($info_demande['proof_date_upload'])) ?>
                                </p>
                                <div class="mt-3">
                                    <a href="traitements/telecharger_preuve.php?demande_id=<?= $demande_id ?>" 
                                       class="btn btn-outline-primary" target="_blank">
                                        <i class="fas fa-eye me-1"></i> Visualiser la preuve
                                    </a>
                                    <a href="traitements/telecharger_preuve.php?demande_id=<?= $demande_id ?>&download=1" 
                                       class="btn btn-outline-secondary">
                                        <i class="fas fa-download me-1"></i> Télécharger
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Workflow de validation -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <h5 class="mb-0"><i class="fas fa-tasks text-info me-2"></i>Historique des validations</h5>
                    </div>
                    <div class="card-body">
                        <?php 
                        $etapes = [
                            'en_attente_saf' => 'Validation SAF',
                            'en_attente_comptable' => 'Validation Comptable',
                            'en_attente_bibliotheque' => 'Validation Bibliothèque',
                            'en_attente_scolarite' => 'Direction Scolarité',
                            'en_attente_doyen' => 'Signature Doyen',
                            'en_attente_sga' => 'Signature SGA',
                            'finalise' => 'Document finalisé'
                        ];
                        
                        $statut_actuel = $info_demande['statut'];
                        $statut_atteint = false;
                        
                        foreach ($etapes as $code => $libelle):
                            $classe = 'workflow-step';
                            if ($code === $statut_actuel) {
                                $classe .= ' active';
                                $statut_atteint = true;
                            } elseif (!$statut_atteint) {
                                $classe .= ' completed';
                            }
                            
                            if ($info_demande['statut'] === 'rejete' && $code === $statut_actuel) {
                                $classe .= ' rejected';
                            }
                        ?>
                            <div class="<?= $classe ?>">
                                <div class="d-flex justify-content-between">
                                    <strong><?= $libelle ?></strong>
                                    <?php
                                    // Chercher si cette étape a été validée
                                    $validation = array_filter($validations, function($v) use ($code) {
                                        return strpos($code, str_replace('en_attente_', '', $code)) !== false;
                                    });
                                    if (!empty($validation)):
                                        $v = current($validation);
                                    ?>
                                        <small class="text-muted">
                                            <?= date('d/m/Y H:i', strtotime($v['date_action'])) ?>
                                            par <?= htmlspecialchars($v['prenom'] . ' ' . $v['nom']) ?>
                                        </small>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($validation) && $v['commentaire']): ?>
                                    <small class="text-muted">Commentaire: <?= htmlspecialchars($v['commentaire']) ?></small>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Actions selon le rôle -->
                <?php if ($_SESSION['role'] === 'direction_scolarite' && $info_demande['statut'] === 'en_attente_scolarite'): ?>
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="fas fa-upload me-2"></i>Uploader le relevé de notes</h5>
                        </div>
                        <div class="card-body">
                            <form action="traitements/upload_document.php" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="demande_id" value="<?= $demande_id ?>">
                                
                                <div class="mb-3">
                                    <label for="document" class="form-label">
                                        <i class="fas fa-file-pdf text-primary me-1"></i>Fichier PDF du relevé
                                    </label>
                                    <input type="file" class="form-control" id="document" name="document" 
                                           accept=".pdf" required>
                                    <small class="text-muted">Format PDF uniquement</small>
                                </div>
                                
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="fas fa-upload me-1"></i> Uploader et transmettre
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($_SESSION['role'] === 'doyen' && $info_demande['statut'] === 'en_attente_doyen' && $doc_info): ?>
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fas fa-signature me-2"></i>Signature du Doyen</h5>
                        </div>
                        <div class="card-body">
                            <?php if (!$doc_info['signature_doyen']): ?>
                                <div class="mb-3">
                                    <h6>Visualiseur PDF</h6>
                                    <div id="pdf-viewer-doyen" style="border: 1px solid #ddd; height: 500px; overflow: auto; position: relative;"></div>
                                </div>
                                
                                <div class="mb-3">
                                    <h6>Position de la signature</h6>
                                    <div id="signature-rectangle-doyen" style="position: absolute; width: 80px; height: 40px; border: 2px dashed #1a73e8; background-color: rgba(26, 115, 232, 0.1); cursor: move; display: none;"></div>
                                </div>
                                
                                <form action="traitements/signer_document.php" method="POST" class="mt-3">
                                    <input type="hidden" name="demande_id" value="<?= $demande_id ?>">
                                    <input type="hidden" name="x" id="x-doyen" value="120">
                                    <input type="hidden" name="y" id="y-doyen" value="250">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-signature me-1"></i> Apposer ma signature
                                    </button>
                                </form>
                            <?php else: ?>
                                <div class="signature-preview mb-3">
                                    <i class="fas fa-file-pdf" style="font-size: 3rem; color: #dc2626;"></i>
                                    <p class="mb-0 mt-2">Document signé</p>
                                    <small><?= htmlspecialchars($doc_info['nom_fichier']) ?></small>
                                    <div class="alert alert-success mt-3 mb-0">
                                        <i class="fas fa-check-circle me-2"></i> Déjà signé le <?= date('d/m/Y H:i', strtotime($doc_info['date_signature_doyen'])) ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <a href="traitements/visualiser_document.php?demande_id=<?= $demande_id ?>" 
                               class="btn btn-outline-primary w-100 mt-2" target="_blank">
                                <i class="fas fa-eye me-1"></i> Visualiser le document
                            </a>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($_SESSION['role'] === 'sga' && $info_demande['statut'] === 'en_attente_sga' && $doc_info): ?>
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fas fa-signature me-2"></i>Signature du SGA</h5>
                        </div>
                        <div class="card-body">
                            <?php if ($doc_info['signature_doyen'] && !$doc_info['signature_sga']): ?>
                                <div class="mb-3">
                                    <h6>Visualiseur PDF</h6>
                                    <div id="pdf-viewer-sga" style="border: 1px solid #ddd; height: 500px; overflow: auto;"></div>
                                </div>
                                
                                <div class="mb-3">
                                    <h6>Position de la signature</h6>
                                    <div id="signature-rectangle-sga" style="position: absolute; width: 80px; height: 40px; border: 2px dashed #1a73e8; background-color: rgba(26, 115, 232, 0.1); cursor: move; display: none;"></div>
                                </div>
                                
                                <form action="traitements/signer_document.php" method="POST" class="mt-3">
                                    <input type="hidden" name="demande_id" value="<?= $demande_id ?>">
                                    <input type="hidden" name="x" id="x-sga" value="120">
                                    <input type="hidden" name="y" id="y-sga" value="250">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-signature me-1"></i> Apposer ma signature finale
                                    </button>
                                </form>
                            <?php elseif ($doc_info['signature_sga']): ?>
                                <div class="signature-preview mb-3">
                                    <i class="fas fa-file-pdf" style="font-size: 3rem; color: #34a853;"></i>
                                    <p class="mb-0 mt-2">Document finalisé</p>
                                    <small><?= htmlspecialchars($doc_info['nom_fichier']) ?></small>
                                    <div class="alert alert-success mt-3 mb-0">
                                        <i class="fas fa-check-circle me-2"></i> Document finalisé le <?= date('d/m/Y H:i', strtotime($doc_info['date_signature_sga'])) ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <a href="traitements/visualiser_document.php?demande_id=<?= $demande_id ?>" 
                               class="btn btn-outline-primary w-100 mt-2" target="_blank">
                                <i class="fas fa-eye me-1"></i> Visualiser le document
                            </a>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($_SESSION['role'] === 'etudiant' && $info_demande['statut'] === 'finalise'): ?>
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="fas fa-check-circle me-2"></i>Document prêt</h5>
                        </div>
                        <div class="card-body">
                            <p>Votre relevé de notes est maintenant disponible.</p>
                            <a href="traitements/telecharger_document.php?demande_id=<?= $demande_id ?>" 
                               class="btn btn-success w-100">
                                <i class="fas fa-download me-1"></i> Télécharger le relevé signé
                            </a>
                            
                            <?php if ($doc_info): ?>
                                <div class="mt-3 small">
                                    <p class="mb-1">
                                        <i class="fas fa-check-circle text-success"></i> 
                                        Signé par le Doyen: <?= date('d/m/Y H:i', strtotime($doc_info['date_signature_doyen'])) ?>
                                    </p>
                                    <p class="mb-0">
                                        <i class="fas fa-check-circle text-success"></i> 
                                        Signé par le SGA: <?= date('d/m/Y H:i', strtotime($doc_info['date_signature_sga'])) ?>
                                    </p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Actions pour les validateurs -->
                <?php 
                $role_map = [
                    'saf' => 'en_attente_saf',
                    'comptable' => 'en_attente_comptable',
                    'bibliotheque' => 'en_attente_bibliotheque',
                    'direction_scolarite' => 'en_attente_scolarite',
                    'doyen' => 'en_attente_doyen',
                    'sga' => 'en_attente_sga'
                ];
                ?>
                
                <?php if (isset($role_map[$_SESSION['role']]) && $info_demande['statut'] === $role_map[$_SESSION['role']]): ?>
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-warning">
                            <h5 class="mb-0"><i class="fas fa-check me-2"></i>Validation <?= ucfirst($_SESSION['role']) ?></h5>
                        </div>
                        <div class="card-body">
                            <form action="traitements/traiter_demande.php" method="POST" id="form-validation">
                                <input type="hidden" name="demande_id" value="<?= $demande_id ?>">
                                <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                                
                                <div class="mb-3">
                                    <label for="commentaire" class="form-label">
                                        <i class="fas fa-comment text-primary me-1"></i>Motif <span class="text-danger">(obligatoire si rejet)</span>
                                    </label>
                                    <textarea class="form-control" id="commentaire" name="commentaire" rows="3"></textarea>
                                </div>
                                
                                <div class="d-grid gap-2">
                                    <button type="submit" name="action" value="valide" class="btn btn-success">
                                        <i class="fas fa-check-circle me-1"></i> Valider
                                    </button>
                                    <button type="button" class="btn btn-danger" onclick="submitRejetDemande()">
                                        <i class="fas fa-times-circle me-1"></i> Rejeter
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>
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
        
        function submitRejetDemande() {
            const form = document.getElementById('form-validation');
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
            actionInput.value = 'rejete';
            
            // Confirmer le rejet
            if (confirm('Êtes-vous sûr de vouloir rejeter cette demande? Un email sera envoyé à l\'étudiant avec le motif.')) {
                form.submit();
            }
        }
        
        // Visualiser le PDF et gérer le drag-and-drop du rectangle de signature
        function visualizePDF(containerId, rectangleId, xInputId, yInputId, demandeId) {
            const container = document.getElementById(containerId);
            const rectangle = document.getElementById(rectangleId);
            const xInput = document.getElementById(xInputId);
            const yInput = document.getElementById(yInputId);
            
            container.innerHTML = '<div class="p-4 text-center"><p>Chargement du PDF en cours...</p></div>';
            
            const url = `traitements/visualiser_document.php?demande_id=${demandeId}`;
            pdfjsLib.getDocument(url).promise.then(pdf => {
                pdf.getPage(1).then(page => {
                    const canvas = document.createElement('canvas');
                    container.innerHTML = '';
                    container.appendChild(canvas);
                    const context = canvas.getContext('2d');
                    
                    const scale = 1.5;
                    const viewport = page.getViewport({ scale });
                    canvas.height = viewport.height;
                    canvas.width = viewport.width;
                    
                    container.style.height = canvas.height + 'px';
                    container.style.width = canvas.width + 'px';
                    
                    page.render({
                        canvasContext: context,
                        viewport: viewport
                    }).promise.then(() => {
                        rectangle.style.display = 'block';
                        
                        const x_min_mm = 0;
                        const x_max_mm = 100;
                        const y_min_mm = 0;
                        const y_max_mm = 257;
                        
                        const mmPerPixel = 25.4 / (72 * scale);
                        
                        const initial_x_mm = (x_min_mm + x_max_mm) / 2;
                        const initial_y_mm = (y_min_mm + y_max_mm) / 2;
                        const initial_x_px = initial_x_mm / mmPerPixel;
                        const initial_y_px = initial_y_mm / mmPerPixel;
                        
                        rectangle.style.left = initial_x_px + 'px';
                        rectangle.style.top = initial_y_px + 'px';
                        xInput.value = Math.round(initial_x_mm);
                        yInput.value = Math.round(initial_y_mm);
                        
                        let isDragging = false;
                        let offsetX, offsetY;
                        
                        rectangle.addEventListener('mousedown', e => {
                            isDragging = true;
                            const rect = rectangle.getBoundingClientRect();
                            offsetX = e.clientX - rect.left;
                            offsetY = e.clientY - rect.top;
                            rectangle.style.cursor = 'grabbing';
                        });
                        
                        document.addEventListener('mousemove', e => {
                            if (isDragging) {
                                const containerRect = container.getBoundingClientRect();
                                let x = e.clientX - containerRect.left - offsetX;
                                let y = e.clientY - containerRect.top - offsetY;
                                
                                x = Math.max(0, Math.min(x, container.clientWidth - rectangle.offsetWidth));
                                y = Math.max(0, Math.min(y, container.clientHeight - rectangle.offsetHeight));
                                
                                let x_mm = x * mmPerPixel;
                                let y_mm = y * mmPerPixel;
                                
                                x_mm = Math.max(x_min_mm, Math.min(x_mm, x_max_mm));
                                y_mm = Math.max(y_min_mm, Math.min(y_mm, y_max_mm));
                                
                                x = x_mm / mmPerPixel;
                                y = y_mm / mmPerPixel;
                                
                                rectangle.style.left = x + 'px';
                                rectangle.style.top = y + 'px';
                                
                                xInput.value = Math.round(x_mm);
                                yInput.value = Math.round(y_mm);
                            }
                        });
                        
                        document.addEventListener('mouseup', e => {
                            isDragging = false;
                            rectangle.style.cursor = 'move';
                        });
                    }).catch(renderError => {
                        console.error('Erreur lors du rendu du PDF:', renderError);
                        container.innerHTML = '<div class="p-4 text-center"><p class="text-danger">Erreur lors du rendu du PDF</p></div>';
                    });
                });
            });
        }
        
        <?php if ($_SESSION['role'] === 'doyen' && $info_demande['statut'] === 'en_attente_doyen' && $doc_info && !$doc_info['signature_doyen']): ?>
            visualizePDF('pdf-viewer-doyen', 'signature-rectangle-doyen', 'x-doyen', 'y-doyen', <?= $demande_id ?>);
        <?php endif; ?>
        
        <?php if ($_SESSION['role'] === 'sga' && $info_demande['statut'] === 'en_attente_sga' && $doc_info && $doc_info['signature_doyen'] && !$doc_info['signature_sga']): ?>
            visualizePDF('pdf-viewer-sga', 'signature-rectangle-sga', 'x-sga', 'y-sga', <?= $demande_id ?>);
        <?php endif; ?>
    </script>
</body>
</html>
