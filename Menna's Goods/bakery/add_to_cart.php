<?php

session_start();
header('Content-Type: application/json');

// Ensure the user is logged in with a valid session
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'You must be logged in to add items to the cart.']);
    exit();
}

// Database connection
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
$quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

if ($productId <= 0 || $quantity <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid product or quantity']);
    exit();
}

// Check if product exists
$stmt = $conn->prepare("SELECT id FROM products WHERE id = ?");
$stmt->bind_param("i", $productId);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Product not found']);
    $stmt->close();
    $conn->close();
    exit();
}
$stmt->close();

// Check if item is already in cart
$stmt = $conn->prepare("SELECT quantity FROM cart_items WHERE user_id = ? AND product_id = ?");
$stmt->bind_param("ii", $userId, $productId);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    // Update quantity
    $stmt->bind_result($existingQty);
    $stmt->fetch();
    $newQty = $existingQty + $quantity;
    $stmt->close();

    $update = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE user_id = ? AND product_id = ?");
    $update->bind_param("iii", $newQty, $userId, $productId);
    $update->execute();
    $update->close();

    echo json_encode(['success' => true, 'message' => 'Cart updated']);
} else {
    $stmt->close();
    // Insert new cart item
    $insert = $conn->prepare("INSERT INTO cart_items (user_id, product_id, quantity) VALUES (?, ?, ?)");
    $insert->bind_param("iii", $userId, $productId, $quantity);
    if ($insert->execute()) {
        echo json_encode(['success' => true, 'message' => 'Item added to cart']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add item']);
    }
    $insert->close();
}

$conn->close();