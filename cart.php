<?php
require_once 'auth.php';

// Check if user is logged in, redirect to login if not
checkUserLogin();

// Get current user info
$user = getCurrentUser();

// Database connection
require_once 'db_connection.php';

// Get products from database
$products = getProducts($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>My Cart - Sugar Wholesale</title>
<link rel="stylesheet" href="styles.css"/>
</head>
<body>

<header>
  <div class="navbar">
    <div class="logo">Sugar Wholesale</div>
    <nav class="nav-links">
      <a href="index.php">Home</a>
      <a href="cart.php">Quote Request 🛒 <span id="cart-count" class="cart-badge">0</span></a>
      <a href="enquiry.php">Enquiry</a>
      <a href="logout.php" style="color: #ff6b35; font-weight: bold;">Logout</a>
      <a href="admin/admin_login.html" style="color: #ff6b35; font-weight: bold;">Admin</a>
    </nav>
  </div>
</header>

<main class="container">
  <div style="background: rgba(255,255,255,0.9); padding: 20px; border-radius: 12px; margin-bottom: 30px; text-align: center;">
    <h1 style="color:#2e7d32; margin-bottom: 10px;">Quote Requests</h1>
    <p style="color:#666; font-size: 16px;">Logged in as: <?php echo htmlspecialchars($user['username']); ?> - Select products for competitive pricing.</p>
  </div>
  
  <div class="cart">
    <h2>📋 Your Quote Requests</h2>
    <p style="color: #666; margin-bottom: 20px;">Select products you're interested in and we'll provide you with competitive pricing.</p>
    <div style="margin-bottom: 20px;">
      <a href="my_quotes.php" style="background: #007bff; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; display: inline-block;">View My Quote Requests</a>
    </div>
    <div id="cartDiv"></div>
    <div class="cart-total">
      <h3 id="totalDiv">Quote Requests: 0</h3>
    </div>
    <button id="checkoutBtn" class="checkout-btn" onclick="checkout('cartDiv','totalDiv','checkoutBtn')">Submit Quote Requests</button>
  </div>
</main>

<footer>
  <p>&copy; 2025 Sugar Wholesale. All Rights Reserved.</p>
</footer>

<script src="script.js"></script>
<script>
  document.addEventListener("DOMContentLoaded", () => {
    renderCart("cartDiv","totalDiv","checkoutBtn");
    updateCartCount();
  });
</script>
</body>
</html>
