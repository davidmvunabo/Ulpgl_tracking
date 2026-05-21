<?php
// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'ulpgl_document_tracking');
define('DB_USER', 'root');
define('DB_PASS', '');

// Configuration de l'application
define('BASE_URL', 'http://localhost/ulpgl_tracking');
define('SITE_NAME', 'ADUL');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('RELEVE_DIR', UPLOAD_DIR . 'releves/');

// Configuration de session
define('SESSION_NAME', 'ULPGL_TRACKING');
define('SESSION_LIFETIME', 7200); // 2 heures

// Configuration de sécurité
define('HASH_COST', 12); // Pour bcrypt
define('CSRF_TOKEN_NAME', 'csrf_token');

// Charger la configuration des emails depuis la base de données
require_once __DIR__ . '/../classes/Parametre.php';
$parametre = new Parametre();

// Configuration des emails
define('MAIL_HOST', $parametre->get('email.smtp_host', 'smtp.gmail.com'));
define('MAIL_PORT', (int)$parametre->get('email.smtp_port', 587));
define('MAIL_USERNAME', $parametre->get('email.smtp_user', 'davidmvunabo470@gmail.com'));
define('MAIL_PASSWORD', $parametre->get('email.smtp_pass', 'jodo rsfj xfsu apin'));
define('MAIL_ENCRYPTION', $parametre->get('email.smtp_secure', 'tls'));
define('MAIL_FROM', $parametre->get('site.email', 'noreply@ulpgl.cd'));
define('MAIL_FROM_NAME', $parametre->get('site.nom', 'ADUL'));
?>