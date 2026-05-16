<?php
session_start();

if (!isset($_SESSION['user_id'])) {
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

// Fetch orders for this user
$orderStmt = $conn->prepare("SELECT id, full_name, address, city, postal_code, phone, total_price, order_date FROM orders WHERE user_id = ? ORDER BY order_date DESC");
$orderStmt->bind_param("i", $userId);
$orderStmt->execute();
$orderResult = $orderStmt->get_result();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Order History - Menna's Goods</title>
    <link rel="stylesheet" href="styles.css" />
    <script src="common.js"></script>
</head>
<body>
    <header>
        <div class="logo-container">
            <a href="index.html">
                <img src="logo.jpg" alt="Menna's Goods Logo" class="logo">
            </a>
            <h1>Menna's Goods</h1>
        </div>
        <nav>
            <ul>
                <li><a href="index.html">Home</a></li>
                <li><a href="menu.html">Menu</a></li>
                <li><a href="about.html">About Us</a></li>
                <li><a href="gift-cards.html">Gift Cards</a></li>
                <li><a href="shipping.html">Shipping</a></li>
                <li><a href="cart.html">Cart</a></li>
                <li><a href="faqs.html">FAQs</a></li>
                <li id="nav-login"><a href="login.html">Login</a></li>
                <li id="nav-register"><a href="register.html">Register</a></li>
                <li id="nav-logout" style="display: none;"><a href="#" id="logout-link">Logout</a></li>
                <li id="nav-order-history" style="display: none;"><a href="order_history.php">Order History</a></li>
            </ul>
        </nav>
        <div id="user-info"></div>
    </header>

    <main class="container">
        <h1>Your Order History</h1>
        
        <?php if ($orderResult->num_rows === 0): ?>
            <p>You have no past orders.</p>
        <?php else: ?>
            <?php while ($order = $orderResult->fetch_assoc()): ?>
                <section class="order">
                    <h2>Order #<?= htmlspecialchars($order['id']) ?> - <?= htmlspecialchars($order['order_date']) ?></h2>
                    <p><strong>Name:</strong> <?= htmlspecialchars($order['full_name']) ?></p>
                    <p><strong>Shipping Address:</strong> <?= htmlspecialchars($order['address']) ?>, <?= htmlspecialchars($order['city']) ?> <?= htmlspecialchars($order['postal_code']) ?></p>
                    <p><strong>Phone:</strong> <?= htmlspecialchars($order['phone']) ?></p>
                    <p><strong>Total:</strong> $<?= number_format($order['total_price'], 2) ?></p>

                    <?php
                    // Fetch order items
                    $itemsStmt = $conn->prepare("
                        SELECT oi.quantity, oi.price, p.name 
                        FROM order_items oi 
                        JOIN products p ON oi.product_id = p.id 
                        WHERE oi.order_id = ?
                    ");
                    $itemsStmt->bind_param("i", $order['id']);
                    $itemsStmt->execute();
                    $itemsResult = $itemsStmt->get_result();
                    ?>

                    <table class="order-items">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Price Each</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($item = $itemsResult->fetch_assoc()): ?>
                                <?php $subtotal = $item['quantity'] * $item['price']; ?>
                                <tr>
                                    <td><?= htmlspecialchars($item['name']) ?></td>
                                    <td><?= intval($item['quantity']) ?></td>
                                    <td>$<?= number_format($item['price'], 2) ?></td>
                                    <td>$<?= number_format($subtotal, 2) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </section>
            <?php endwhile; ?>
        <?php endif; ?>
    </main>

    <footer>
        <p>© 2024 Menna's Goods. All rights reserved.</p>
    </footer>
</body>
</html>
<?php $conn->close(); ?>