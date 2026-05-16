<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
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
$productId = $_POST['product_id'] ?? 0;
$action = $_POST['action'] ?? ''; // Action should be 'increase' or 'decrease'

if ($productId <= 0 || !in_array($action, ['increase', 'decrease'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit();
}

// Get current quantity
$stmt = $conn->prepare("SELECT quantity FROM cart_items WHERE user_id = ? AND product_id = ?");
$stmt->bind_param("ii", $userId, $productId);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Product not found in cart']);
    exit();
}

$stmt->bind_result($currentQuantity);
$stmt->fetch();
$stmt->close();

// Update quantity based on action
if ($action == 'increase') {
    $newQuantity = $currentQuantity + 1;
} else {
    if ($currentQuantity == 1) {
        // Remove the product from the cart if the quantity is 1
        $stmt = $conn->prepare("DELETE FROM cart_items WHERE user_id = ? AND product_id = ?");
        $stmt->bind_param("ii", $userId, $productId);
        $stmt->execute();
        if ($stmt->affected_rows > 0) {
            echo json_encode(['success' => true, 'message' => 'Item removed from cart']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to remove item from cart']);
        }
        $stmt->close();
        $conn->close();
        exit();
    } else {
        $newQuantity = $currentQuantity - 1;
    }
}

// Update the cart with the new quantity
$stmt = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE user_id = ? AND product_id = ?");
$stmt->bind_param("iii", $newQuantity, $userId, $productId);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Quantity updated']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update quantity']);
}

$stmt->close();
$conn->close();
?>
