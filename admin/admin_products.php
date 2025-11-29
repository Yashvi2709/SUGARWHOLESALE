<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_loggedin']) || $_SESSION['admin_loggedin'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Admin not logged in']);
    exit();
}

$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "sugar_wholesale";

// Connect DB
$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Database connection failed']));
}

$action = $_REQUEST['action'] ?? '';

switch ($action) {
    case 'get_products':
        getProducts($conn);
        break;
    case 'add':
        addProduct($conn);
        break;
    case 'edit':
        editProduct($conn);
        break;
    case 'delete':
        deleteProduct($conn);
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

function getProducts($conn) {
    $sql = "SELECT * FROM products ORDER BY id DESC";
    $result = $conn->query($sql);
    
    $products = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    echo json_encode(['success' => true, 'products' => $products]);
}

function addProduct($conn) {
    $name = trim($_POST['product_name']);
    $category = trim($_POST['product_category']);
    $stock = intval($_POST['product_stock']);
    $description = trim($_POST['product_description']);
    $unit = trim($_POST['product_unit']);
    
    $stmt = $conn->prepare("INSERT INTO products (name, category, stock, description, unit) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiss", $name, $category, $stock, $description, $unit);
            
            if ($stmt->execute()) {
        echo "<script>alert('✅ Product added successfully!'); window.location.href='admin_dashboard.php';</script>";
            } else {
        echo "<script>alert('❌ Error adding product. Try again.'); window.location.href='admin_dashboard.php';</script>";
    }
    $stmt->close();
}

function editProduct($conn) {
    $id = intval($_POST['product_id']);
    $name = trim($_POST['product_name']);
    $category = trim($_POST['product_category']);
    $stock = intval($_POST['product_stock']);
    $description = trim($_POST['product_description']);
    $unit = trim($_POST['product_unit']);
    
    $stmt = $conn->prepare("UPDATE products SET name=?, category=?, stock=?, description=?, unit=? WHERE id=?");
    $stmt->bind_param("ssissi", $name, $category, $stock, $description, $unit, $id);
    
    if ($stmt->execute()) {
        echo "<script>alert('✅ Product updated successfully!'); window.location.href='admin_dashboard.php';</script>";
        } else {
        echo "<script>alert('❌ Error updating product. Try again.'); window.location.href='admin_dashboard.php';</script>";
    }
    $stmt->close();
}

function deleteProduct($conn) {
    $id = intval($_POST['product_id']);
    
    $stmt = $conn->prepare("DELETE FROM products WHERE id=?");
    $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
        echo "<script>alert('✅ Product deleted successfully!'); window.location.href='admin_dashboard.php';</script>";
            } else {
        echo "<script>alert('❌ Error deleting product. Try again.'); window.location.href='admin_dashboard.php';</script>";
    }
    $stmt->close();
}

$conn->close();
?>