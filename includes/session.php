<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/constants.php';

// Configuration de la session - seulement si la session n'est pas déjà active
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_secure', 0); // Mettre à 1 en production avec HTTPS
    
    session_name(SESSION_NAME);
    session_start();
}

// Vérifier l'expiration de la session
if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time'] > SESSION_LIFETIME)) {
    session_unset();
    session_destroy();
    header('Location: ' . BASE_URL . '/login.php?timeout=1');
    exit();
}

// Renouveler le temps de session
if (isset($_SESSION['login_time'])) {
    $_SESSION['login_time'] = time();
}

function verifierConnexion() {
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
        header('Location: ' . BASE_URL . '/login.php');
        exit();
    }
}

function verifierRole($role) {
    if ($_SESSION['role'] !== $role) {
        header('Location: ' . BASE_URL . '/dashboard.php');
        exit();
    }
}

function verifierRoles($roles) {
    if (!in_array($_SESSION['role'], $roles)) {
        header('Location: ' . BASE_URL . '/dashboard.php');
        exit();
    }
}
?>