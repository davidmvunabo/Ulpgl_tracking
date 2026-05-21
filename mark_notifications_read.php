<?php
session_start();
require_once '../includes/session.php';
require_once '../classes/Notification.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Non authentifié']);
    exit();
}

$notification = new Notification();
$result = $notification->markAllAsRead($_SESSION['user_id']);

echo json_encode(['success' => $result]);
?>