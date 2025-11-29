<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_loggedin']) || $_SESSION['admin_loggedin'] !== true) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "sugar_wholesale");
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit();
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'get_quotes':
        getQuoteRequests($conn);
        break;
    case 'update_status':
        updateQuoteStatus($conn);
        break;
    case 'add_response':
        addQuoteResponse($conn);
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}

function getQuoteRequests($conn) {
    $sql = "SELECT qr.*, u.username, u.phone 
            FROM quote_requests qr 
            LEFT JOIN users u ON qr.user_id = u.id 
            ORDER BY qr.created_at DESC";
    
    $result = $conn->query($sql);
    $quotes = [];
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $quotes[] = $row;
        }
    }
    
    echo json_encode(['success' => true, 'quotes' => $quotes]);
}

function updateQuoteStatus($conn) {
    $quote_id = $_POST['quote_id'] ?? '';
    $status = $_POST['status'] ?? '';
    
    if (empty($quote_id) || empty($status)) {
        echo json_encode(['success' => false, 'message' => 'Missing required fields']);
        return;
    }
    
    $stmt = $conn->prepare("UPDATE quote_requests SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $quote_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Status updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update status']);
    }
}

function addQuoteResponse($conn) {
    $quote_id = $_POST['quote_id'] ?? '';
    $response = $_POST['response'] ?? '';
    $price = $_POST['price'] ?? '';
    
    if (empty($quote_id) || empty($response)) {
        echo json_encode(['success' => false, 'message' => 'Missing required fields']);
        return;
    }
    
    // Update the quote request with admin response and set status to 'quoted'
    $stmt = $conn->prepare("UPDATE quote_requests SET admin_notes = ?, status = 'quoted' WHERE id = ?");
    $stmt->bind_param("si", $response, $quote_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Response added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add response']);
    }
}

$conn->close();
?>


