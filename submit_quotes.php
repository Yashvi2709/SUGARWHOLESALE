<?php
session_start();
require_once 'auth.php';

// Set content type for JSON response
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "sugar_wholesale");
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed. Please run fix_database.php first to set up the database.']);
    exit();
}

// Get user ID from database using username
$username = $_SESSION['username'];
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'User not found']);
    exit();
}
$user_row = $result->fetch_assoc();
$user_id = $user_row['id'];

// Get quote requests from POST data
$quotes = json_decode($_POST['quotes'] ?? '[]', true);

if (empty($quotes)) {
    echo json_encode(['success' => false, 'message' => 'No quote requests to submit']);
    exit();
}

$success_count = 0;
$errors = [];

foreach ($quotes as $quote) {
    $product_name = $quote['product'] ?? '';
    $quantity = $quote['quantity'] ?? 1;
    $unit = $quote['unit'] ?? 'kg';
    
    if (empty($product_name)) {
        $errors[] = "Product name is required";
        continue;
    }
    
    $stmt = $conn->prepare("INSERT INTO quote_requests (user_id, product_name, quantity, unit, status) VALUES (?, ?, ?, ?, 'pending')");
    if (!$stmt) {
        $errors[] = "Failed to prepare statement: " . $conn->error;
        continue;
    }
    
    $stmt->bind_param("isis", $user_id, $product_name, $quantity, $unit);
    
    if ($stmt->execute()) {
        $success_count++;
    } else {
        $errors[] = "Failed to save quote for: " . $product_name . " - Error: " . $stmt->error;
    }
    
    $stmt->close();
}

if ($success_count > 0) {
    echo json_encode([
        'success' => true, 
        'message' => "Successfully submitted {$success_count} quote request(s)",
        'submitted' => $success_count,
        'errors' => $errors
    ]);
} else {
    echo json_encode([
        'success' => false, 
        'message' => 'Failed to submit any quote requests',
        'errors' => $errors
    ]);
}

$conn->close();
?>
