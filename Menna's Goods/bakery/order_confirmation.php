<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    die("You must be logged in to view this page.");
}

$host = "localhost";
$user = "root";
$password = "Loila@2004";
$db = "bakery";

$conn = new mysqli($host, $user, $password, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$orderId = $_GET['order_id'] ?? 0;

$stmt = $conn->prepare("SELECT * FROM orders WHERE order_id = ? AND user_id = ?");
$stmt->bind_param("ii", $orderId, $_SESSION['user_id']);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    die("Order not found or you don't have permission to view it.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Confirmation</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container">
        <h2>Order Confirmation</h2>
        <p>Thank you for your order, <?= htmlspecialchars($order['full_name']) ?>!</p>
        <p>Order ID: <?= $order['order_id'] ?></p>
        <p>Total Amount: $<?= number_format($order['total_price'], 2) ?></p>
        <p>Shipping Address:</p>
        <p>
            <?= nl2br(htmlspecialchars($order['address'])) ?><br>
            <?= htmlspecialchars($order['city']) ?>, <?= htmlspecialchars($order['postal_code']) ?><br>
            Phone: <?= htmlspecialchars($order['phone']) ?>
        </p>
        <a href="order_history.php">View Your Orders</a>
    </div>
</body>
</html>
