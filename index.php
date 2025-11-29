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
<title>Sugar Wholesale - Home</title>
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
  <div style="background: rgba(255,255,255,0.9); padding: 40px; border-radius: 12px; margin-bottom: 40px; text-align: center;">
    <h1 style="color:#2e7d32; margin-bottom: 20px; font-size: 2.5em;">Welcome back, <?php echo htmlspecialchars($user['username']); ?>!</h1>
    <p style="color:#666; font-size: 18px; line-height: 1.6;">Browse our products and request quotes for competitive pricing.</p>
  </div>
  
  <h2 style="color:#2e7d32; text-align:center; margin-top:40px; margin-bottom:30px; font-size: 2em;">Available Products</h2>

  <div class="products">
    <?php if (!empty($products)): ?>
      <?php foreach ($products as $product): ?>
        <div class="product-card">
          <h3><?php echo htmlspecialchars($product['name']); ?></h3>
          <p><strong>Category:</strong> <?php echo htmlspecialchars($product['category']); ?></p>
          <p><strong>Stock:</strong> <?php echo $product['stock']; ?> <?php echo htmlspecialchars($product['unit'] ?? 'kg'); ?></p>
          <?php if (!empty($product['description'])): ?>
            <p><?php echo htmlspecialchars($product['description']); ?></p>
          <?php endif; ?>
          <button onclick="addToQuote('<?php echo htmlspecialchars($product['name']); ?>')">REQUEST QUOTE</button>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="product-card">
        <h3>No Products Available</h3>
        <p>Please contact admin to add products to the catalog.</p>
      </div>
    <?php endif; ?>
  </div>
</main>

<footer>
  <p>&copy; 2025 Sugar Wholesale. All Rights Reserved.</p>
</footer>

<script src="script.js"></script>
</body>
</html>
