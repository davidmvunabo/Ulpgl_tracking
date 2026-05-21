<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ULPGL-Goma - Suivi de Documents</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/modern-style.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f8f9fa;
        }
        .hero {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 80px 0;
            margin-bottom: 50px;
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            pointer-events: none;
        }
        .hero h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 20px;
            position: relative;
        }
        .hero p {
            font-size: 1.25rem;
            margin-bottom: 30px;
            position: relative;
        }
        .feature-icon {
            font-size: 3rem;
            color: var(--primary-color);
            margin-bottom: 20px;
        }
        .feature-card {
            background: white;
            border-radius: 16px;
            padding: 30px;
            box-shadow: var(--shadow-md);
            transition: all 0.3s ease;
            height: 100%;
        }
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }
        .login-section {
            background: white;
            border-radius: 16px;
            padding: 40px;
            box-shadow: var(--shadow-lg);
        }
        .login-btn {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            border: none;
            padding: 14px 30px;
            font-size: 1.1rem;
            font-weight: 600;
            transition: all 0.3s;
        }
        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(26, 115, 232, 0.4);
        }
        .footer {
            background: var(--dark-color);
            color: white;
            padding: 40px 0;
            margin-top: 50px;
        }
        .navbar {
            background: white !important;
            box-shadow: var(--shadow-md);
            padding: 16px 0;
        }
        .navbar-brand {
            color: var(--primary-color) !important;
            font-weight: 700;
            font-size: 1.5rem;
        }
        .navbar-brand:hover {
            color: var(--primary-dark) !important;
        }
        .nav-link {
            color: var(--text-secondary) !important;
            font-weight: 500;
            padding: 8px 16px !important;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .nav-link:hover {
            color: var(--primary-color) !important;
            background: var(--primary-light);
        }
        .brand-icon {
            width: 48px;
            height: 48px;
            background: var(--primary-color);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-graduation-cap me-2"></i>
                ADUL
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#features">
                            <i class="fas fa-star me-1"></i> Fonctionnalités
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">
                            <i class="fas fa-info-circle me-1"></i> À propos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">
                            <i class="fas fa-envelope me-1"></i> Contact
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary ms-2" href="login.php">
                            <i class="fas fa-sign-in-alt me-1"></i> Connexion
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container text-center position-relative">
            <div class="brand-icon mx-auto mb-4">
                <i class="fas fa-file-signature"></i>
            </div>
            <h1><i class="fas fa-file-contract me-3"></i>Suivi de Documents ULPGL-Goma</h1>
            <p>Plateforme de gestion et de suivi de demande de documents pour l'Université Lumière de Grands Lacs - Goma</p>
            <a href="login.php" class="btn login-btn btn-lg">
                <i class="fas fa-sign-in-alt me-2"></i>Se connecter
            </a>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="container mb-5">
        <h2 class="text-center mb-5">
            <i class="fas fa-star text-primary me-2"></i>Fonctionnalités Principales
        </h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <h3>Gestion des Demandes</h3>
                    <p class="text-muted">Suivi complet des demandes de documents (relevés de notes, attestations, diplômes) en temps réel</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Sécurité</h3>
                    <p class="text-muted">Authentification sécurisée et gestion des accès par rôle (étudiant, SAF, comptable, doyen, SGA)</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-icon">
                        <i class="fas fa-bell"></i>
                    </div>
                    <h3>Notifications</h3>
                    <p class="text-muted">Alertes automatiques par email pour suivre l'état de vos demandes</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <h3>Honoraires</h3>
                    <p class="text-muted">Gestion des dossiers honoraires des enseignants</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h3>Communication</h3>
                    <p class="text-muted">Commentaires et interactions directes entre les acteurs</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Statistiques</h3>
                    <p class="text-muted">Dashboard complet avec des indicateurs clés pour l'administration</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Login Section -->
    <section class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="login-section">
                    <h2 class="text-center mb-4">
                        <i class="fas fa-sign-in-alt text-primary me-2"></i>Connexion à la Plateforme
                    </h2>
                    <form action="login.php" method="POST">
                        <div class="mb-3">
                            <label for="matricule" class="form-label">
                                <i class="fas fa-id-card me-2 text-primary"></i>Matricule
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text" class="form-control" id="matricule" name="matricule" placeholder="Entrez votre matricule" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">
                                <i class="fas fa-lock me-2 text-primary"></i>Mot de passe
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-key"></i></span>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Entrez votre mot de passe" required>
                            </div>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn login-btn">
                                <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                            </button>
                        </div>
                    </form>
                    <div class="text-center mt-3">
                        <small class="text-muted">
                            <a href="#" class="text-decoration-none">Mot de passe oublié ?</a>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="container mb-5">
        <h2 class="text-center mb-4">
            <i class="fas fa-info-circle text-primary me-2"></i>À propos
        </h2>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="feature-card">
                    <h3><i class="fas fa-building text-primary me-2"></i> À propos de l'ULPGL-Goma</h3>
                    <p class="text-muted">L'Université Lumière de Grands Lacs (ULPGL) est une institution d'enseignement supérieur et de recherche basée à Goma, en République Démocratique du Congo.</p>
                    <p class="text-muted mb-0">Elle propose des formations de licence, master et doctorat dans divers domaines scientifiques, techniques et humanistes.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="feature-card">
                    <h3><i class="fas fa-info-circle text-primary me-2"></i> À propos du système</h3>
                    <p class="text-muted">Ce système de suivi de documents est développé pour améliorer l'efficacité et la transparence dans la gestion des demandes de documents administratifs.</p>
                    <p class="text-muted mb-0">Il permet à chaque acteur (étudiant, SAF, comptable, doyen, SGA) d'accéder à une interface adaptée à ses responsabilités.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="container mb-5">
        <div class="feature-card">
            <h3 class="text-center mb-4">
                <i class="fas fa-envelope text-primary me-2"></i>Contact
            </h3>
            <div class="row text-center">
                <div class="col-md-4">
                    <p><i class="fas fa-map-marker-alt text-primary me-2"></i> Goma, République Démocratique du Congo</p>
                </div>
                <div class="col-md-4">
                    <p><i class="fas fa-phone text-primary me-2"></i> +243 123 456 789</p>
                </div>
                <div class="col-md-4">
                    <p><i class="fas fa-envelope text-primary me-2"></i> contact@ulpgl.cd</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container text-center">
            <p class="mb-1">&copy; 2024 ULPGL-Goma. Tous droits réservés.</p>
            <p class="text-muted mb-0">Université Lumière de Grands Lacs - Goma</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
