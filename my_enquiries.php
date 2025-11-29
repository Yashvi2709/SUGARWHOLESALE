<?php
require_once 'auth.php';

// Check if user is logged in, redirect to login if not
checkUserLogin();

// Get current user info
$user = getCurrentUser();

// Database connection
require_once 'db_connection.php';

// Get user's enquiries
$username = $user['username'];
$result = $conn->query("SELECT * FROM enquiries WHERE username = '$username' ORDER BY created_at DESC");
$enquiries = [];
while ($row = $result->fetch_assoc()) {
    $enquiries[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>My Enquiries - Sugar Wholesale</title>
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
    <h1 style="color:#2e7d32; margin-bottom: 10px;">My Enquiries</h1>
    <p style="color:#666; font-size: 16px;">Logged in as: <?php echo htmlspecialchars($user['username']); ?> - View your enquiry history and admin responses.</p>
  </div>
  
  <div class="enquiries-list">
    <?php if (!empty($enquiries)): ?>
      <?php foreach ($enquiries as $enquiry): ?>
        <div class="enquiry-item">
          <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 15px;">
            <div>
              <h3>Enquiry #<?php echo $enquiry['id']; ?></h3>
              <div class="enquiry-meta" style="color: #333;">
                <p><strong>Date:</strong> <?php echo date('M d, Y H:i', strtotime($enquiry['created_at'])); ?></p>
                <p><strong>Status:</strong> 
                  <span style="background: <?php echo $enquiry['status'] === 'pending' ? '#ffc107' : '#28a745'; ?>; color: white; padding: 3px 8px; border-radius: 12px; font-size: 12px; font-weight: bold;">
                    <?php echo strtoupper($enquiry['status']); ?>
                  </span>
                </p>
              </div>
            </div>
          </div>
          
          <div class="enquiry-message" style="color: #333;">
            <p><strong>Your Message:</strong></p>
            <p><?php echo nl2br(htmlspecialchars($enquiry['message'])); ?></p>
          </div>
          
          <?php if ($enquiry['admin_response']): ?>
            <div style="background: #e8f5e8; padding: 15px; border-radius: 8px; margin: 10px 0; border-left: 3px solid #28a745; color: #333;">
              <p><strong>Admin Response:</strong></p>
              <p><?php echo nl2br(htmlspecialchars($enquiry['admin_response'])); ?></p>
            </div>
          <?php else: ?>
            <div style="background: #fff3cd; padding: 15px; border-radius: 8px; margin: 10px 0; border-left: 3px solid #ffc107; color: #856404;">
              <p><strong>Status:</strong> Your enquiry is pending. We will respond soon!</p>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div style="background: rgba(255,255,255,0.9); padding: 40px; border-radius: 12px; text-align: center; margin: 20px 0;">
        <h3 style="color: #666;">No Enquiries Yet</h3>
        <p style="color: #666;">You haven't sent any enquiries yet.</p>
        <a href="enquiry.php" style="background: #2e7d32; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 10px;">Send Your First Enquiry</a>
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
