<?php
session_start();
require_once '../includes/session.php';
require_once '../classes/Document.php';

verifierConnexion();

$demande_id = $_GET['demande_id'] ?? 0;

$document = new Document();
$document->telechargerDocument($demande_id);
?>