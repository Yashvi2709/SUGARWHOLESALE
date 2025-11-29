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
$stmt = $conn->prepare("SELECT id, phone FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'User not found']);
    exit();
}
$user_row = $result->fetch_assoc();
$user_id = $user_row['id'];
$user_phone = $user_row['phone'];

// Get enquiry message from POST data
$message = trim($_POST['message'] ?? '');

if (empty($message)) {
    echo json_encode(['success' => false, 'message' => 'Please enter your enquiry message']);
    exit();
}

// Insert enquiry into database
$stmt = $conn->prepare("INSERT INTO enquiries (user_id, username, phone, message, status, created_at) VALUES (?, ?, ?, ?, 'pending', NOW())");
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Failed to prepare statement: ' . $conn->error]);
    exit();
}

$stmt->bind_param("isss", $user_id, $username, $user_phone, $message);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true, 
        'message' => 'Your enquiry has been submitted successfully. We will contact you soon!'
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to submit enquiry: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
