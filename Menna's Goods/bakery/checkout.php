<?php

session_start();

if (!isset($_SESSION['user_id'])) {
     die("You must be logged in to checkout.");
    header('Location: login.html');
    exit;
}

$host = "localhost";
$user = "root";
$password = "Loila@2004";
$db = "bakery";

$conn = new mysqli($host, $user, $password, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$userId = $_SESSION['user_id'];

// Collect shipping info from POST request
$full_name = $conn->real_escape_string($_POST['full_name'] ?? '');
$address = $conn->real_escape_string($_POST['address'] ?? '');
$city = $conn->real_escape_string($_POST['city'] ?? '');
$postal_code = $conn->real_escape_string($_POST['postal_code'] ?? '');
$phone = $conn->real_escape_string($_POST['phone'] ?? '');

// Validate required fields
if (!$full_name || !$address || !$city || !$postal_code) {
    die("Please fill in all required shipping information.");
}

// Get cart items
$cartQuery = $conn->prepare("
    SELECT ci.product_id, ci.quantity, p.price 
    FROM cart_items ci 
    JOIN products p ON ci.product_id = p.id 
    WHERE ci.user_id = ?
");
$cartQuery->bind_param("i", $userId);
$cartQuery->execute();
$cartResult = $cartQuery->get_result();

$cartItems = [];
$totalAmount = 0;

while ($row = $cartResult->fetch_assoc()) {
    $cartItems[] = $row;
    $totalAmount += $row['price'] * $row['quantity'];
}

if (empty($cartItems)) {
    die("Your cart is empty.");
}

// Insert into orders with shipping info
$orderQuery = $conn->prepare("
    INSERT INTO orders 
    (user_id, full_name, address, city, postal_code, phone, total_price, order_date) 
    VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
");
$orderQuery->bind_param("isssssd", $userId, $full_name, $address, $city, $postal_code, $phone, $totalAmount);
$orderQuery->execute();

$orderId = $orderQuery->insert_id;

// Insert order items and update stock
$orderItemQuery = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
$stockUpdateQuery = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");

foreach ($cartItems as $item) {
    $orderItemQuery->bind_param("iiid", $orderId, $item['product_id'], $item['quantity'], $item['price']);
    $orderItemQuery->execute();

    $stockUpdateQuery->bind_param("ii", $item['quantity'], $item['product_id']);
    $stockUpdateQuery->execute();
}

// Clear cart
$deleteCart = $conn->prepare("DELETE FROM cart_items WHERE user_id = ?");
$deleteCart->bind_param("i", $userId);
$deleteCart->execute();

echo "Order placed successfully! Your order ID is #" . $orderId;

$conn->close();
?>
