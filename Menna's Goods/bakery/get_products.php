<?php
$host = 'localhost';
$user = 'root';
$password = 'Loila@2004';
$dbname = 'bakery'; // Ensure this matches your actual DB name

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$category = isset($_GET['category']) ? $_GET['category'] : ''; // Get category from query string

// Check if category is passed in the query string
if ($category) {
    // Fetch products for the specified category
    $stmt = $conn->prepare("SELECT id, name, description, price, image_url FROM products WHERE category = ?");
    $stmt->bind_param("s", $category); // Bind the category to the query
} else {
    // If no category is passed, return all products
    $stmt = $conn->prepare("SELECT id, name, description, price, image_url FROM products");
}

$stmt->execute();
$result = $stmt->get_result();
$products = [];

while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

$stmt->close();
$conn->close();

// Send back the result as JSON
header('Content-Type: application/json');
echo json_encode($products);
?>
