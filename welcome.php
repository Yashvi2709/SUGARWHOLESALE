<?php
session_start();

// Check if user is already logged in
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    // User is already logged in, redirect to home
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Welcome - Sugar Wholesale</title>
<link rel="stylesheet" href="styles.css"/>
</head>
<body>

<header>
  <div class="navbar">
    <div class="logo">Sugar Wholesale</div>
    <nav class="nav-links">
      <a href="welcome.php">Home</a>
      <a href="user/login.html">Login</a>
      <a href="user/register.html">Register</a>
      <a href="admin/admin_login.html" style="color: #ff6b35; font-weight: bold;">Admin</a>
    </nav>
  </div>
</header>

<main class="welcome-container">
  <h1>Welcome to Sugar Wholesale</h1>
  <p>Your trusted partner for premium sugar products</p>
  <div style="display: flex; gap: 20px; margin-top: 30px; justify-content: center; flex-wrap: wrap;">
    <a href="user/login.html" style="background: #2e7d32; color: white; padding: 15px 30px; border-radius: 8px; text-decoration: none; font-weight: bold; transition: background 0.3s;">Login</a>
    <a href="user/register.html" style="background: #1b5e20; color: white; padding: 15px 30px; border-radius: 8px; text-decoration: none; font-weight: bold; transition: background 0.3s;">Register</a>
  </div>
  <p style="margin-top: 30px; font-size: 16px; color: #fff; text-shadow: 1px 1px 4px rgba(0,0,0,0.7); text-align: center;">
    Please login or register to access our products and request quotes.
  </p>
</main>

<footer>
  <p>&copy; 2025 Sugar Wholesale. All Rights Reserved.</p>
</footer>

</body>
</html>
