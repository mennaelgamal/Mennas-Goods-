<?php
// auth_helper.php
// Include this file at the top of any page that requires authentication

function ensure_user_logged_in() {
    session_start();
    
    // Check if user is logged in with valid session values
    if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
        
        // Clear any potentially invalid session
        session_unset();
        session_destroy();
        
        if (isset($_SERVER['REQUEST_URI']) && !strpos($_SERVER['REQUEST_URI'], 'login.php')) {
            // Store the current URL in a new session for redirection after login
            session_start();
            $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        }
        
        // For API endpoints, return JSON
        if (strpos($_SERVER['REQUEST_URI'], '.php') !== false && 
            !in_array(basename($_SERVER['REQUEST_URI']), ['login.php', 'register.php'])) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'User not logged in']);
            exit();
        }
        
        // For regular pages, redirect to login
        header('Location: login.html');
        exit();
    }
    
    // Regenerate session ID periodically to prevent session fixation attacks
    // Check if session was created more than 30 minutes ago
    if (!isset($_SESSION['last_regenerated']) || 
        (time() - $_SESSION['last_regenerated']) > 1800) {
        
        // Save old session data
        $old_session_data = $_SESSION;
        
        // Generate new session ID
        session_regenerate_id(true);
        
        // Restore session data and update last regenerated time
        $_SESSION = $old_session_data;
        $_SESSION['last_regenerated'] = time();
    }
    
    return true;
}

function logout_user() {
    session_start();
    session_unset();
    session_destroy();
    
    // Start a new session with redirection if needed
    session_start();
    $_SESSION['logout_message'] = 'You have been successfully logged out.';
    
    header('Location: login.html');
    exit();
}