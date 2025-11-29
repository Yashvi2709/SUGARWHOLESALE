<?php
// Comprehensive database fix script
echo "<h2>Sugar Wholesale - Database Fix</h2>";

// Try to connect to MySQL
$conn = new mysqli("localhost", "root", "", "sugar_wholesale");

if ($conn->connect_error) {
    echo "<p style='color: red;'>❌ MySQL Connection Failed: " . $conn->connect_error . "</p>";
    echo "<p><strong>Please start XAMPP MySQL service first:</strong></p>";
    echo "<ol>";
    echo "<li>Open XAMPP Control Panel</li>";
    echo "<li>Start MySQL service</li>";
    echo "<li>Refresh this page</li>";
    echo "</ol>";
    echo "<p><a href='http://localhost/phpmyadmin' target='_blank'>Open phpMyAdmin</a></p>";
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
echo "<p>✅ Users table ready</p>";

// Create admins table
$sql = "CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(30) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($sql);
echo "<p>✅ Admins table ready</p>";

// Create products table (removed price column as requested)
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
echo "<p>✅ Products table ready</p>";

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
echo "<p>✅ Quote requests table ready</p>";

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
echo "<p>✅ Enquiries table ready</p>";

// Check if admin exists, if not create one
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

// Check if products exist, if not add sample products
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

echo "<h3>🎉 Database Setup Complete!</h3>";
echo "<p><strong>Admin Login:</strong> admin / admin123</p>";
echo "<p><a href='welcome.php' style='background: #2e7d32; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Website</a></p>";
echo "<p><a href='admin/admin_login.html' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Admin Login</a></p>";

$conn->close();
?>
