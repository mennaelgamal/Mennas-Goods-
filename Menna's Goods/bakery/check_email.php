<?php
header('Content-Type: application/json');

// Database connection
$host = "localhost";
$user = "root";
$password = "Loila@2004"; 
$db = "bakery";

$conn = new mysqli($host, $user, $password, $db);

if ($conn->connect_error) {
    die(json_encode(['exists' => false, 'error' => "Database connection failed"]));
}

// Get the email from POST data
$email = $_POST['email'] ?? '';

if (empty($email)) {
    echo json_encode(['exists' => false, 'error' => "Email is required"]);
    exit();
}

// Check if email exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

$response = [
    'exists' => $stmt->num_rows > 0
];

// Add error info if needed
if ($stmt->error) {
    $response['error'] = $stmt->error;
}

$stmt->close();
$conn->close();

echo json_encode($response);
?>