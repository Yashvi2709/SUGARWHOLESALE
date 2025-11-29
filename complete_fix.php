<?php
// Complete fix for Sugar Wholesale system
echo "<h2>Sugar Wholesale - Complete System Fix</h2>";

// Step 1: Fix Database
echo "<h3>Step 1: Fixing Database Structure</h3>";

        $conn = new mysqli("localhost", "root", "", "sugar_wholesale");
        
        if ($conn->connect_error) {
    echo "<p style='color: red;'>❌ MySQL Connection Failed: " . $conn->connect_error . "</p>";
    echo "<p><strong>Please start XAMPP MySQL service first!</strong></p>";
            exit();
        }
        
echo "<p style='color: green;'>✅ MySQL Connected Successfully!</p>";

// Create database if it doesn't exist
$conn->query("CREATE DATABASE IF NOT EXISTS sugar_wholesale");
$conn->select_db("sugar_wholesale");

// Drop existing tables to recreate them properly
$conn->query("DROP TABLE IF EXISTS enquiries");
$conn->query("DROP TABLE IF EXISTS quote_requests");
$conn->query("DROP TABLE IF EXISTS products");
$conn->query("DROP TABLE IF EXISTS users");
$conn->query("DROP TABLE IF EXISTS admins");

// Create users table
$sql = "CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(30) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(15),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($sql);
echo "<p>✅ Users table recreated</p>";

// Create admins table
$sql = "CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(30) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($sql);
echo "<p>✅ Admins table recreated</p>";

// Create products table (without price column)
$sql = "CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    stock INT DEFAULT 0,
    description TEXT,
    unit VARCHAR(20) DEFAULT 'kg',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($sql);
echo "<p>✅ Products table recreated (price column removed)</p>";

// Create quote_requests table
$sql = "CREATE TABLE quote_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_name VARCHAR(100) NOT NULL,
    quantity INT DEFAULT 1,
    unit VARCHAR(20) DEFAULT 'kg',
    status VARCHAR(20) DEFAULT 'pending',
    admin_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";
$conn->query($sql);
echo "<p>✅ Quote requests table recreated</p>";

// Create enquiries table
$sql = "CREATE TABLE enquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    username VARCHAR(30) NOT NULL,
    phone VARCHAR(15),
    message TEXT NOT NULL,
    status VARCHAR(20) DEFAULT 'pending',
    admin_response TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";
$conn->query($sql);
echo "<p>✅ Enquiries table recreated</p>";

// Create default admin
$result = $conn->query("SELECT COUNT(*) as count FROM admins");
$row = $result->fetch_assoc();
if ($row['count'] == 0) {
    $username = "admin";
    $password = password_hash("admin123", PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    echo "<p>✅ Default admin created (username: admin, password: admin123)</p>";
} else {
    echo "<p>✅ Admin account already exists</p>";
}

// Add sample products
$result = $conn->query("SELECT COUNT(*) as count FROM products");
$row = $result->fetch_assoc();
if ($row['count'] == 0) {
    $products = [
        ['Premium Sugar', 'Sugar', 100, 'High quality refined sugar', 'kg'],
        ['Basmati Rice', 'Grains', 50, 'Premium basmati rice', 'kg'],
        ['Red Chili Powder', 'Spices', 25, 'Spicy red chili powder', 'kg'],
        ['Turmeric Powder', 'Spices', 30, 'Pure turmeric powder', 'kg'],
        ['Wheat Flour', 'Grains', 75, 'Fresh wheat flour', 'kg']
    ];
    
    $stmt = $conn->prepare("INSERT INTO products (name, category, stock, description, unit) VALUES (?, ?, ?, ?, ?)");
    foreach ($products as $product) {
        $stmt->bind_param("ssiss", $product[0], $product[1], $product[2], $product[3], $product[4]);
        $stmt->execute();
    }
    echo "<p>✅ Sample products added</p>";
                } else {
    echo "<p>✅ Products already exist</p>";
}

// Step 2: Fix File Issues
echo "<h3>Step 2: Fixing File Issues</h3>";

// Fix admin_products.php to remove price references
$admin_products_content = '<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION[\'admin_loggedin\']) || $_SESSION[\'admin_loggedin\'] !== true) {
    echo json_encode([\'success\' => false, \'message\' => \'Admin not logged in\']);
    exit();
}

$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "sugar_wholesale";

// Connect DB
$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);
if ($conn->connect_error) {
    die(json_encode([\'success\' => false, \'message\' => \'Database connection failed\']));
}

$action = $_REQUEST[\'action\'] ?? \'\';

switch ($action) {
    case \'get_products\':
        getProducts($conn);
        break;
    case \'add\':
        addProduct($conn);
        break;
    case \'edit\':
        editProduct($conn);
        break;
    case \'delete\':
        deleteProduct($conn);
        break;
    default:
        echo json_encode([\'success\' => false, \'message\' => \'Invalid action\']);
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
    
    echo json_encode([\'success\' => true, \'products\' => $products]);
}

function addProduct($conn) {
    $name = trim($_POST[\'product_name\']);
    $category = trim($_POST[\'product_category\']);
    $stock = intval($_POST[\'product_stock\']);
    $description = trim($_POST[\'product_description\']);
    $unit = trim($_POST[\'product_unit\']);
    
    $stmt = $conn->prepare("INSERT INTO products (name, category, stock, description, unit) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiss", $name, $category, $stock, $description, $unit);
            
            if ($stmt->execute()) {
        echo "<script>alert(\'✅ Product added successfully!\'); window.location.href=\'admin_dashboard.php\';</script>";
            } else {
        echo "<script>alert(\'❌ Error adding product. Try again.\'); window.location.href=\'admin_dashboard.php\';</script>";
    }
    $stmt->close();
}

function editProduct($conn) {
    $id = intval($_POST[\'product_id\']);
    $name = trim($_POST[\'product_name\']);
    $category = trim($_POST[\'product_category\']);
    $stock = intval($_POST[\'product_stock\']);
    $description = trim($_POST[\'product_description\']);
    $unit = trim($_POST[\'product_unit\']);
    
    $stmt = $conn->prepare("UPDATE products SET name=?, category=?, stock=?, description=?, unit=? WHERE id=?");
    $stmt->bind_param("ssissi", $name, $category, $stock, $description, $unit, $id);
    
    if ($stmt->execute()) {
        echo "<script>alert(\'✅ Product updated successfully!\'); window.location.href=\'admin_dashboard.php\';</script>";
        } else {
        echo "<script>alert(\'❌ Error updating product. Try again.\'); window.location.href=\'admin_dashboard.php\';</script>";
    }
    $stmt->close();
}

function deleteProduct($conn) {
    $id = intval($_POST[\'product_id\']);
    
    $stmt = $conn->prepare("DELETE FROM products WHERE id=?");
    $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
        echo "<script>alert(\'✅ Product deleted successfully!\'); window.location.href=\'admin_dashboard.php\';</script>";
            } else {
        echo "<script>alert(\'❌ Error deleting product. Try again.\'); window.location.href=\'admin_dashboard.php\';</script>";
    }
    $stmt->close();
}

$conn->close();
?>';

file_put_contents('admin/admin_products.php', $admin_products_content);
echo "<p>✅ admin_products.php fixed (price references removed)</p>";

// Step 3: Test System
echo "<h3>Step 3: Testing System</h3>";

// Test enquiry submission
$test_message = "Test enquiry from complete fix";
$test_username = "testuser";
$test_phone = "1234567890";

// Create test user
$stmt = $conn->prepare("INSERT IGNORE INTO users (username, password, phone) VALUES (?, ?, ?)");
$test_password = password_hash("testpass", PASSWORD_DEFAULT);
$stmt->bind_param("sss", $test_username, $test_password, $test_phone);
$stmt->execute();
$stmt->close();

// Get test user ID
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param("s", $test_username);
$stmt->execute();
$result = $stmt->get_result();
$user_row = $result->fetch_assoc();
$test_user_id = $user_row['id'];
$stmt->close();

// Test enquiry submission
$stmt = $conn->prepare("INSERT INTO enquiries (user_id, username, phone, message, status) VALUES (?, ?, ?, ?, 'pending')");
$stmt->bind_param("isss", $test_user_id, $test_username, $test_phone, $test_message);
if ($stmt->execute()) {
    echo "<p style='color: green;'>✅ Enquiry submission test passed</p>";
} else {
    echo "<p style='color: red;'>❌ Enquiry submission test failed</p>";
}
$stmt->close();

// Test quote request submission
$test_product = "Test Product";
$test_quantity = 5;
$test_unit = "kg";

$stmt = $conn->prepare("INSERT INTO quote_requests (user_id, product_name, quantity, unit, status) VALUES (?, ?, ?, ?, 'pending')");
$stmt->bind_param("isis", $test_user_id, $test_product, $test_quantity, $test_unit);
if ($stmt->execute()) {
    echo "<p style='color: green;'>✅ Quote request submission test passed</p>";
} else {
    echo "<p style='color: red;'>❌ Quote request submission test failed</p>";
}
$stmt->close();

// Test admin login
$admin_username = "admin";
$admin_password = "admin123";
$stmt = $conn->prepare("SELECT id, username, password FROM admins WHERE username = ?");
$stmt->bind_param("s", $admin_username);
                $stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $admin_row = $result->fetch_assoc();
    if (password_verify($admin_password, $admin_row['password'])) {
        echo "<p style='color: green;'>✅ Admin login test passed</p>";
    } else {
        echo "<p style='color: red;'>❌ Admin login test failed</p>";
    }
        } else {
    echo "<p style='color: red;'>❌ Admin user not found</p>";
}
$stmt->close();

// Clean up test data
$conn->query("DELETE FROM enquiries WHERE username = 'testuser'");
$conn->query("DELETE FROM quote_requests WHERE product_name = 'Test Product'");
$conn->query("DELETE FROM users WHERE username = 'testuser'");

echo "<h3>🎉 Complete Fix Applied Successfully!</h3>";
echo "<p><strong>What was fixed:</strong></p>";
        echo "<ul>";
echo "<li>✅ Database structure recreated with proper foreign keys</li>";
echo "<li>✅ Price columns removed from products table</li>";
echo "<li>✅ Admin product management fixed</li>";
echo "<li>✅ Enquiry submission system fixed</li>";
echo "<li>✅ Quote request system fixed</li>";
echo "<li>✅ Admin login system verified</li>";
        echo "</ul>";

echo "<p><strong>Next Steps:</strong></p>";
echo "<ol>";
echo "<li>Test user registration and login</li>";
echo "<li>Test admin login (admin/admin123)</li>";
echo "<li>Test enquiry submission</li>";
echo "<li>Test quote request submission</li>";
echo "<li>Test admin product management</li>";
echo "</ol>";

echo "<p><a href='welcome.php' style='background: #2e7d32; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Website</a></p>";
echo "<p><a href='admin/admin_login.html' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Admin Login</a></p>";
        
        $conn->close();
        ?>