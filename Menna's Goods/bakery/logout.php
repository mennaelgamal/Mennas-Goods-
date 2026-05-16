<?php
session_start();
header('Content-Type: application/json');

// Clear all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// If this is an AJAX request, return JSON
if (isset($_GET['ajax'])) {
    echo json_encode(['success' => true]);
    exit;
}

// Otherwise redirect to home page
header('Location: index.html');
exit;