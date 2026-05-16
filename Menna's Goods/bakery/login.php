<?php



session_start();

$host = "localhost";
$user = "root";
$password = "Loila@2004";
$db = "bakery";

// Return JSON response
header('Content-Type: application/json');

$conn = new mysqli($host, $user, $password, $db);
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit();
}

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// Validate inputs
if (empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Email and password are required']);
    exit();
}

$stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 1) {
    $stmt->bind_result($user_id, $hashed_password);
    $stmt->fetch();

    if (password_verify($password, $hashed_password)) {
    session_regenerate_id(true); // 🔐 Critical security line

    // Set session variables
    $_SESSION['user_id'] = $user_id;
    $_SESSION['last_regenerated'] = time();

        
        // Get user's name for display
        $nameStmt = $conn->prepare("SELECT name FROM users WHERE id = ?");
        $nameStmt->bind_param("i", $user_id);
        $nameStmt->execute();
        $nameStmt->bind_result($user_name);
        $nameStmt->fetch();
        $_SESSION['user_name'] = $user_name;
        $nameStmt->close();
        
        echo json_encode([
            'success' => true, 
            'message' => 'Login successful',
            'user_id' => $user_id,
            'user_name' => $user_name ?? ''
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid password']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'User not found']);
}

$stmt->close();
$conn->close();