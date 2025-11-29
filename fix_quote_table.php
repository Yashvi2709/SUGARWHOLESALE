<?php
// Fix Quote Requests Table - Add missing columns
$conn = new mysqli("localhost", "root", "", "sugar_wholesale");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h2>Fixing Quote Requests Table...</h2>";

// Check if columns exist and add them if missing
$result = $conn->query("SHOW COLUMNS FROM quote_requests LIKE 'quantity'");
if ($result->num_rows == 0) {
    $sql = "ALTER TABLE quote_requests ADD COLUMN quantity INT DEFAULT 1 AFTER product_name";
    if ($conn->query($sql) === TRUE) {
        echo "✅ Added 'quantity' column successfully<br>";
    } else {
        echo "❌ Error adding 'quantity' column: " . $conn->error . "<br>";
    }
} else {
    echo "✅ 'quantity' column already exists<br>";
}

$result = $conn->query("SHOW COLUMNS FROM quote_requests LIKE 'unit'");
if ($result->num_rows == 0) {
    $sql = "ALTER TABLE quote_requests ADD COLUMN unit VARCHAR(10) DEFAULT 'kg' AFTER quantity";
    if ($conn->query($sql) === TRUE) {
        echo "✅ Added 'unit' column successfully<br>";
    } else {
        echo "❌ Error adding 'unit' column: " . $conn->error . "<br>";
    }
} else {
    echo "✅ 'unit' column already exists<br>";
}

echo "<h3>Database structure updated successfully!</h3>";
echo "<p><a href='cart.php'>Test Quote Requests</a> | <a href='admin/admin_dashboard.php'>Admin Dashboard</a></p>";

$conn->close();
?>