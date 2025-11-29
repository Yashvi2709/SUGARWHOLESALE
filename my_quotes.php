<?php
require_once 'auth.php';

// Check if user is logged in, redirect to login if not
checkUserLogin();

// Get current user info
$user = getCurrentUser();

// Database connection
require_once 'db_connection.php';

// Get user's quote requests
$username = $user['username'];
$result = $conn->query("SELECT qr.*, u.username FROM quote_requests qr JOIN users u ON qr.user_id = u.id WHERE u.username = '$username' ORDER BY qr.created_at DESC");
$quotes = [];
while ($row = $result->fetch_assoc()) {
    $quotes[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>My Quote Requests - Sugar Wholesale</title>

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
    <h1 style="color:#2e7d32; margin-bottom: 10px;">My Quote Requests</h1>
    <p style="color:#666; font-size: 16px;">Logged in as: <?php echo htmlspecialchars($user['username']); ?> - View your quote request history and status.</p>
  </div>
  
  <div class="quotes-list">
    <?php if (!empty($quotes)): ?>
      <?php foreach ($quotes as $quote): ?>
        <div class="enquiry-item">
          <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 15px;">
            <div>
              <h3>Quote Request #<?php echo $quote['id']; ?></h3>
              <div class="enquiry-meta" style="color: #333;">
                <p><strong>Product:</strong> <?php echo htmlspecialchars($quote['product_name']); ?></p>
                <p><strong>Quantity:</strong> <?php echo $quote['quantity']; ?> <?php echo htmlspecialchars($quote['unit']); ?></p>
                <p><strong>Requested On:</strong> <?php echo date('M d, Y H:i', strtotime($quote['created_at'])); ?></p>
                <p><strong>Status:</strong> 
                  <span style="background: <?php 
                    switch($quote['status']) {
                      case 'pending': echo '#ffc107'; break;
                      case 'quoted': echo '#17a2b8'; break;
                      case 'accepted': echo '#28a745'; break;
                      case 'rejected': echo '#dc3545'; break;
                      default: echo '#6c757d'; break;
                    }
                  ?>; color: white; padding: 3px 8px; border-radius: 12px; font-size: 12px; font-weight: bold;">
                    <?php echo strtoupper($quote['status']); ?>
                  </span>
                </p>
              </div>
            </div>
          </div>
          
          <?php if ($quote['admin_notes']): ?>
            <div style="background: #e8f5e8; padding: 15px; border-radius: 8px; margin: 10px 0; border-left: 3px solid #28a745; color: #333;">
              <p><strong>Admin Response:</strong></p>
              <p><?php echo nl2br(htmlspecialchars($quote['admin_notes'])); ?></p>
            </div>
          <?php elseif ($quote['status'] === 'pending'): ?>
            <div style="background: #fff3cd; padding: 15px; border-radius: 8px; margin: 10px 0; border-left: 3px solid #ffc107; color: #856404;">
              <p><strong>Status:</strong> Your quote request is pending. We will review and respond soon!</p>
            </div>
          <?php elseif ($quote['status'] === 'quoted'): ?>
            <div style="background: #d1ecf1; padding: 15px; border-radius: 8px; margin: 10px 0; border-left: 3px solid #17a2b8; color: #0c5460;">
              <p><strong>Status:</strong> Your quote request has been reviewed. Please check the admin response above.</p>
            </div>
          <?php elseif ($quote['status'] === 'accepted'): ?>
            <div style="background: #d4edda; padding: 15px; border-radius: 8px; margin: 10px 0; border-left: 3px solid #28a745; color: #155724;">
              <p><strong>Status:</strong> Your quote request has been accepted! Please contact us to proceed with your order.</p>
            </div>
          <?php elseif ($quote['status'] === 'rejected'): ?>
            <div style="background: #f8d7da; padding: 15px; border-radius: 8px; margin: 10px 0; border-left: 3px solid #dc3545; color: #721c24;">
              <p><strong>Status:</strong> Your quote request has been rejected. Please contact us for more information.</p>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div style="background: rgba(255,255,255,0.9); padding: 40px; border-radius: 12px; text-align: center; margin: 20px 0;">
        <h3 style="color: #666;">No Quote Requests Yet</h3>
        <p style="color: #666;">You haven't requested any quotes yet.</p>
        <a href="cart.php" style="background: #2e7d32; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 10px;">Request Your First Quote</a>
      </div>
    <?php endif; ?>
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
