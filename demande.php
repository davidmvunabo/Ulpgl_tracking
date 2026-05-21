<?php
session_start();
require_once 'includes/session.php';
require_once 'classes/Demande.php';

verifierConnexion();
verifierRole('etudiant');

$error = '';
$success = '';

// Configuration pour l'upload
$upload_dir = 'uploads/preuves/';
$max_file_size = 5 * 1024 * 1024; // 5 Mo
$allowed_types = ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'];

// Créer le répertoire d'upload s'il n'existe pas
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validation des champs obligatoires
    if (empty($_POST['faculte']) || empty($_POST['filiere']) || empty($_POST['promotion'])) {
        $error = "Veuillez sélectionner votre faculté, filière et promotion";
    } elseif (empty($_POST['description'])) {
        $error = "Veuillez entrer une description pour votre demande";
    } else {
        $demande = new Demande();
        
        // Gestion de l'upload de preuve
        $proof_file = null;
        $proof_filename = null;
        $proof_filetype = null;
        $proof_filesize = null;
        
        if (isset($_FILES['proof_file']) && $_FILES['proof_file']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['proof_file']['tmp_name'];
            $file_name = $_FILES['proof_file']['name'];
            $file_size = $_FILES['proof_file']['size'];
            $file_type = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            // Validation du fichier
            if ($file_size > $max_file_size) {
                $error = "Le fichier de preuve ne doit pas dépasser 5 Mo";
            } elseif (!in_array($file_type, $allowed_types)) {
                $error = "Type de fichier non autorisé. Formats acceptés: PDF, JPG, PNG, DOC, DOCX";
            } else {
                // Générer un nom de fichier unique
                $new_filename = 'preueve_' . $_SESSION['user_id'] . '_' . time() . '.' . $file_type;
                $upload_path = $upload_dir . $new_filename;
                
                if (move_uploaded_file($file_tmp, $upload_path)) {
                    $proof_file = $upload_path;
                    $proof_filename = $file_name;
                    $proof_filetype = $_FILES['proof_file']['type'];
                    $proof_filesize = $file_size;
                } else {
                    $error = "Erreur lors de l'upload du fichier de preuve";
                }
            }
        }
        
        if (empty($error)) {
            if ($demande->creer(
                $_SESSION['user_id'], 
                $_POST['description'],
                $_POST['faculte'],
                $_POST['filiere'],
                $_POST['promotion'],
                $proof_file,
                $proof_filename,
                $proof_filetype,
                $proof_filesize
            )) {
                $_SESSION['success'] = "Votre demande a été soumise avec succès";
                header('Location: dashboard.php');
                exit();
            } else {
                // Supprimer le fichier uploadé en cas d'erreur
                if ($proof_file && file_exists($proof_file)) {
                    unlink($proof_file);
                }
                $error = "Erreur lors de la création de la demande";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle demande - ULPGL-Goma</title>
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
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-arrow-left me-1"></i> Retour
                </a>
            </div>
        </div>
    </nav>

    <div class="main-content">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-plus-circle"></i>
                Nouvelle demande de relevé de notes
            </h1>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0">
                    <div class="card-header bg-white border-0">
                        <h5 class="mb-0"><i class="fas fa-file-alt text-primary me-2"></i>Formulaire de demande</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-circle"></i>
                                <?= htmlspecialchars($error) ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" class="needs-validation" novalidate enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="faculte" class="form-label">
                                        <i class="fas fa-university text-primary me-1"></i>Faculté <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select" id="faculte" name="faculte" required>
                                        <option value="">-- Sélectionnez --</option>
                                        <option value="Faculté des Sciences">FSTA</option>
                                        
                                    </select>
                                </div>
                                
                                <div class="col-md-4 mb-3">
                                    <label for="filiere" class="form-label">
                                        <i class="fas fa-book text-primary me-1"></i>Filière <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select" id="filiere" name="filiere" required>
                                        <option value="">-- Sélectionnez --</option>
                                        <option value="Preparatoire">Preparatoire</option>
                                        <option value="Genie Informatique">Genie Informatique</option>
                                        <option value="Genie Civil">Genie Civil</option>
                                        <option value="Genie Mecanique">Genie Mecanique</option>
                                        <option value="Genie Electrique">Genie Electrique</option>
                                        
                                    </select>
                                </div>
                                
                                <div class="col-md-4 mb-3">
                                    <label for="promotion" class="form-label">
                                        <i class="fas fa-users text-primary me-1"></i>Promotion <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select" id="promotion" name="promotion" required>
                                        <option value="">-- Sélectionnez --</option>
                                        <option value="Licence 0">Licence 0</option>
                                        <option value="Licence 1">Licence 1</option>
                                        <option value="Licence 2">Licence 2</option>
                                        <option value="Licence 3">Licence 3</option>
                                        <option value="Master 1">Master 1</option>
                                        <option value="Master 2">Master 2</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label for="description" class="form-label">
                                    <i class="fas fa-align-left text-primary me-1"></i>Description de la demande <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control" id="description" name="description" 
                                          rows="5" required
                                          placeholder="Expliquez le motif de votre demande..."></textarea>
                                <small class="text-muted">
                                    Veuillez fournir une description claire et détaillée de votre demande.
                                </small>
                            </div>
                            
                            <div class="mb-4">
                                <label for="proof_file" class="form-label">
                                    <i class="fas fa-paperclip text-primary me-1"></i>Joindre une preuve (facultatif)
                                </label>
                                <input type="file" class="form-control" id="proof_file" name="proof_file" 
                                       accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                                <small class="text-muted">
                                    Formats acceptés: PDF, JPG, PNG, DOC, DOCX. Taille maximale: 5 Mo.
                                </small>
                            </div>
                            
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Votre demande sera traitée par :</strong>
                                <ul class="mb-0 mt-2">
                                    <li><i class="fas fa-check me-1"></i>SAF (Secretaire Académique Facultaire)</li>
                                    <li><i class="fas fa-check me-1"></i>Comptable</li>
                                    <li><i class="fas fa-check me-1"></i>Bibliothèque</li>
                                    <li><i class="fas fa-check me-1"></i>Direction de la Scolarité</li>
                                    <li><i class="fas fa-check me-1"></i>Doyen</li>
                                    <li><i class="fas fa-check me-1"></i>SGA</li>
                                </ul>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <a href="dashboard.php" class="btn btn-secondary">
                                    <i class="fas fa-times me-1"></i> Annuler
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-paper-plane me-1"></i> Soumettre la demande
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Form validation
        (function() {
            'use strict';
            var forms = document.querySelectorAll('.needs-validation');
            Array.prototype.slice.call(forms).forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        })();
    </script>
</body>
</html>
