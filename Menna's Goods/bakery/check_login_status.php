<?php
session_start();
header('Content-Type: application/json');

// Set SameSite attribute for the session cookie
$params = session_get_cookie_params();
setcookie(
    session_name(),
    session_id(),
    [
        'lifetime' => $params['lifetime'],
        'path' => $params['path'],
        'domain' => $params['domain'],
        'secure' => $params['secure'],
        'httponly' => $params['httponly'],
        'samesite' => 'Lax'
    ]
);

if (isset($_SESSION['user_id'])) {
    echo json_encode([
        'logged_in' => true,
        'user_id' => $_SESSION['user_id'],
        'user_name' => $_SESSION['user_name'] ?? null
    ]);
} else {
    // Explicitly clear any potential invalid session
    session_unset();
    session_destroy();
    echo json_encode([
        'logged_in' => false
    ]);
}