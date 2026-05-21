<?php
// Script à exécuter quotidiennement via cron
// 0 9 * * * /usr/bin/php /path/to/project/cron/reminders.php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/NotificationManager.php';

$notificationManager = new NotificationManager();
$notificationManager->notifyPendingReminders();

// Nettoyer les anciennes notifications
$notification = new Notification();
$notification->cleanupOldNotifications(30);

echo "Rappels envoyés avec succès\n";
?>