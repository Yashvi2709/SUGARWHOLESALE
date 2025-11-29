<?php
session_start();

// Database connection
$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "sugar_wholesale";

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to check if user is logged in
function checkUserLogin() {
    if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
        header("Location: user/login.html");
        exit();
    }
}

// Function to check if admin is logged in
function checkAdminLogin() {
    if (!isset($_SESSION['admin_loggedin']) || $_SESSION['admin_loggedin'] !== true) {
        header("Location: admin/admin_login.html");
        exit();
    }
}

// Function to get current user info
function getCurrentUser() {
    if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
        return [
            'username' => $_SESSION['username'] ?? 'User',
            'is_logged_in' => true
        ];
    }
    return [
        'username' => 'Guest',
        'is_logged_in' => false
    ];
}

// Function to get current admin info
function getCurrentAdmin() {
    if (isset($_SESSION['admin_loggedin']) && $_SESSION['admin_loggedin'] === true) {
        return [
            'username' => $_SESSION['admin_username'] ?? 'Admin',
            'is_logged_in' => true
        ];
    }
    return [
        'username' => 'Guest',
        'is_logged_in' => false
    ];
}

// Handle user login
if (isset($_POST['action']) && $_POST['action'] === 'user_login') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username=?");
    if (!$stmt) {
        echo "<script>alert('❌ Database error. Please run setup_database.php first!'); window.location.href='user/login.html';</script>";
        exit();
    }
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['loggedin'] = true;
            $_SESSION['username'] = $row['username'];
            echo "<script>alert('✅ Login successful! Welcome, " . $row['username'] . "'); window.location.href='index.php';</script>";
            exit();
        } else {
            echo "<script>alert('❌ Invalid password!'); window.location.href='user/login.html';</script>";
            exit();
        }
    } else {
        echo "<script>alert('❌ User not found! Please register.'); window.location.href='user/register.html';</script>";
        exit();
    }
}

// Handle user registration
if (isset($_POST['action']) && $_POST['action'] === 'user_register') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = trim($_POST['phone']);

    if ($password !== $confirm_password) {
        echo "<script>alert('❌ Passwords do not match!'); window.location.href='user/register.html';</script>";
        exit();
    }

    $stmt = $conn->prepare("SELECT id FROM users WHERE username=?");
    if (!$stmt) {
        echo "<script>alert('❌ Database error. Please run setup_database.php first!'); window.location.href='user/register.html';</script>";
        exit();
    }
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "<script>alert('❌ Username already exists!'); window.location.href='user/register.html';</script>";
        exit();
    }
    $stmt->close();

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (username, password, phone) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $hashed_password, $phone);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Registration successful! Please login.'); window.location.href='user/login.html';</script>";
    } else {
        echo "<script>alert('❌ Something went wrong. Try again.'); window.location.href='user/register.html';</script>";
    }
}

// Handle admin login
if (isset($_POST['action']) && $_POST['action'] === 'admin_login') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, username, password FROM admins WHERE username=?");
    if (!$stmt) {
        echo "<script>alert('❌ Database error. Please run setup_database.php first!'); window.location.href='admin/admin_login.html';</script>";
        exit();
    }
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin_loggedin'] = true;
            $_SESSION['admin_username'] = $row['username'];
            $_SESSION['admin_id'] = $row['id'];
            echo "<script>alert('✅ Admin login successful! Welcome, " . $row['username'] . "'); window.location.href='admin/admin_dashboard.php';</script>";
            exit();
        } else {
            echo "<script>alert('❌ Invalid admin password!'); window.location.href='admin/admin_login.html';</script>";
            exit();
        }
    } else {
        echo "<script>alert('❌ Admin not found! Please register.'); window.location.href='admin/admin_register.html';</script>";
        exit();
    }
}

// Handle admin registration
if (isset($_POST['action']) && $_POST['action'] === 'admin_register') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $admin_key = trim($_POST['admin_key']);

    if ($password !== $confirm_password) {
        echo "<script>alert('❌ Passwords do not match!'); window.location.href='admin/admin_register.html';</script>";
        exit();
    }

    $valid_admin_key = "admin123";
    if ($admin_key !== $valid_admin_key) {
        echo "<script>alert('❌ Invalid admin access key!'); window.location.href='admin/admin_register.html';</script>";
        exit();
    }

    $stmt = $conn->prepare("SELECT id FROM admins WHERE username=?");
    if (!$stmt) {
        echo "<script>alert('❌ Database error. Please run setup_database.php first!'); window.location.href='admin/admin_register.html';</script>";
        exit();
    }
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "<script>alert('❌ Admin username already exists!'); window.location.href='admin/admin_register.html';</script>";
        exit();
    }
    $stmt->close();

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $hashed_password);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Admin registration successful! Please login.'); window.location.href='admin/admin_login.html';</script>";
    } else {
        echo "<script>alert('❌ Something went wrong. Try again.'); window.location.href='admin/admin_register.html';</script>";
    }
}

$conn->close();
?>


