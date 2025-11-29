<?php
// Simple database connection
$conn = new mysqli("localhost", "root", "", "sugar_wholesale");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get all products
function getProducts($conn) {
    $result = $conn->query("SELECT * FROM products ORDER BY name");
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    return $products;
}
?>
