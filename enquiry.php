<?php
require_once 'auth.php';

// Check if user is logged in, redirect to login if not
checkUserLogin();

// Get current user info
$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Enquiry - Sugar Wholesale</title>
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
    <h1 style="color:#2e7d32; margin-bottom: 10px;">Contact Us</h1>
    <p style="color:#666; font-size: 16px;">Logged in as: <?php echo htmlspecialchars($user['username']); ?> - Send us your enquiry and we'll respond promptly.</p>
  </div>
  
  <div class="enquiry" style="background: rgba(255,255,255,0.85); padding:20px; border-radius:12px;">
    <h3>Send us your enquiry</h3>
    <textarea id="enquiry-msg" placeholder="Write your enquiry here..." style="width:100%; height:120px; padding:12px; border-radius:8px; border:1px solid #ccc;"></textarea>
    <div style="display: flex; gap: 15px; margin-top: 20px;">
      <button onclick="sendEnquiry('enquiry-msg')" style="padding:15px 25px; border:none; border-radius:8px; background:#2e7d32; color:#fff; cursor:pointer; font-size:16px; font-weight:bold;">Submit Enquiry</button>
      <a href="my_enquiries.php" style="padding:15px 25px; border:none; border-radius:8px; background:#007bff; color:#fff; text-decoration:none; display:inline-block; font-size:16px; font-weight:bold;">View My Enquiries</a>
    </div>
  </div>
</main>

<footer>
  <p>&copy; 2025 Sugar Wholesale. All Rights Reserved.</p>
</footer>

<script src="script.js"></script>
<script>
  document.addEventListener("DOMContentLoaded", updateCartCount);
</script>
</body>
</html>
