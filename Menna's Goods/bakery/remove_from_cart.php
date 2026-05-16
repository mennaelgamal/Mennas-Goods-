<?php
session_start();
header('Content-Type: application/json');

// Ensure the user is logged in with a valid session
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    // Clear any potentially invalid session
    session_unset();
    session_destroy();
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit();
}

$host = "localhost";
$user = "root";
$password = "Loila@2004";
$db = "bakery";

$conn = new mysqli($host, $user, $password, $db);

if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit();
}

$userId = $_SESSION['user_id'];
$productId = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;

if ($productId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
    exit();
}

$stmt = $conn->prepare("DELETE FROM cart_items WHERE user_id = ? AND product_id = ?");
$stmt->bind_param("ii", $userId, $productId);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo json_encode(['success' => true, 'message' => 'Item removed from cart']);
} else {
    echo json_encode(['success' => false, 'message' => 'Item not found in cart']);
}

$stmt->close();
$conn->close();
?>