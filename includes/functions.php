<?php
require_once 'constants.php';

function generateCsrfToken() {
    if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

function verifyCsrfToken($token) {
    if (!isset($_SESSION[CSRF_TOKEN_NAME]) || $token !== $_SESSION[CSRF_TOKEN_NAME]) {
        return false;
    }
    return true;
}

function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function generateReference() {
    return 'DEM-' . date('Ymd') . '-' . strtoupper(uniqid());
}

function getStatutBadge($statut) {
    $badges = [
        STATUT_EN_ATTENTE_SAF => 'warning',
        STATUT_EN_ATTENTE_COMPTABLE => 'info',
        STATUT_EN_ATTENTE_BIBLIOTHEQUE => 'secondary',
        STATUT_EN_ATTENTE_SCOLARITE => 'primary',
        STATUT_EN_ATTENTE_DOYEN => 'dark',
        STATUT_EN_ATTENTE_SGA => 'light',
        STATUT_VALIDE => 'success',
        STATUT_REJETE => 'danger',
        STATUT_FINALISE => 'success'
    ];
    
    $badge_class = $badges[$statut] ?? 'secondary';
    $label = str_replace('_', ' ', $statut);
    
    return "<span class='badge bg-{$badge_class}'>{$label}</span>";
}

function formatDate($date, $format = 'd/m/Y H:i') {
    if (!$date) return 'N/A';
    return date($format, strtotime($date));
}

function redirect($url, $message = null, $type = 'success') {
    if ($message) {
        $_SESSION['flash'] = [
            'message' => $message,
            'type' => $type
        ];
    }
    header("Location: " . BASE_URL . $url);
    exit();
}

function displayFlashMessage() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        $alert_class = $flash['type'] === 'success' ? 'alert-success' : 'alert-danger';
        echo "<div class='alert {$alert_class} alert-dismissible fade show'>
                {$flash['message']}
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>";
        unset($_SESSION['flash']);
    }
}

function isLoggedIn() {
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

function hasRole($role) {
    return isLoggedIn() && $_SESSION['role'] === $role;
}

function hasAnyRole($roles) {
    return isLoggedIn() && in_array($_SESSION['role'], $roles);
}

function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

function validateFile($file, $allowed_types = ['application/pdf'], $max_size = 5242880) {
    $errors = [];
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = "Erreur lors de l'upload";
        return $errors;
    }
    
    if ($file['size'] > $max_size) {
        $errors[] = "Le fichier est trop volumineux (max 5MB)";
    }
    
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mime_type, $allowed_types)) {
        $errors[] = "Type de fichier non autorisé. Seul le PDF est accepté";
    }
    
    // Vérifier la structure PDF
    $content = file_get_contents($file['tmp_name']);
    
    if (strpos($content, '%PDF-') !== 0) {
        $errors[] = "Le fichier ne semble pas être un PDF valide";
    }
    
    if (strpos($content, '%%EOF') === false) {
        $errors[] = "Le fichier PDF est incomplet ou corrompu (manque le marqueur %%EOF à la fin)";
    }
    
    return $errors;
}

function sendEmail($to, $subject, $message, $from = null) {
    // À implémenter avec PHPMailer ou mail()
    // Pour l'instant, on retourne true
    return true;
}

function logActivity($user_id, $action, $details = null) {
    $db = Database::getInstance()->getConnection();
    $sql = "INSERT INTO logs (user_id, action, details, ip_address, user_agent) 
            VALUES (:user_id, :action, :details, :ip, :ua)";
    $stmt = $db->prepare($sql);
    $json_details = is_string($details) ? json_encode($details) : json_encode($details ?? null);
    return $stmt->execute([
        ':user_id' => $user_id,
        ':action' => $action,
        ':details' => $json_details,
        ':ip' => $_SERVER['REMOTE_ADDR'] ?? null,
        ':ua' => $_SERVER['HTTP_USER_AGENT'] ?? null
    ]);
}
?>