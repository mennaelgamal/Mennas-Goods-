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

$sql = "
    SELECT 
        p.id, 
        p.name, 
        p.price, 
        SUM(ci.quantity) AS quantity 
    FROM cart_items ci 
    JOIN products p ON ci.product_id = p.id 
    WHERE ci.user_id = ? 
    GROUP BY ci.product_id
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

$cart = [];

while ($row = $result->fetch_assoc()) {
    $cart[] = $row;
}

echo json_encode(['success' => true, 'cart' => $cart]);

$stmt->close();
$conn->close();
?>