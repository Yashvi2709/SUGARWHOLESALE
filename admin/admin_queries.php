<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_loggedin']) || $_SESSION['admin_loggedin'] !== true) {
    header("Location: admin_login.html");
    exit();
}

$admin_username = $_SESSION['admin_username'] ?? 'Admin';

// Database connection
$conn = new mysqli("localhost", "root", "", "sugar_wholesale");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle admin response to enquiry
if (isset($_POST['action']) && $_POST['action'] === 'add_response') {
    $enquiry_id = $_POST['enquiry_id'] ?? '';
    $response = trim($_POST['response'] ?? '');
    
    if (!empty($enquiry_id) && !empty($response)) {
        $stmt = $conn->prepare("UPDATE enquiries SET admin_response = ?, status = 'responded' WHERE id = ?");
        $stmt->bind_param("si", $response, $enquiry_id);
        $stmt->execute();
        $stmt->close();
    }
}

// Get all enquiries
$result = $conn->query("SELECT * FROM enquiries ORDER BY created_at DESC");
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
  <title>Admin Queries - Sugar Wholesale</title>
  <link rel="stylesheet" href="../styles.css"/>
</head>
<body>

<header>
  <div class="navbar">
    <div class="logo">Sugar Wholesale - Admin Queries</div>
    <div style="display: flex; gap: 15px; align-items: center;">
      <span id="adminWelcome">Welcome, <?php echo htmlspecialchars($admin_username); ?></span>
      <a href="admin_dashboard.php" style="color: #fff; text-decoration: none; background: #007bff; padding: 8px 15px; border-radius: 5px;">Dashboard</a>
      <a href="../logout.php" style="color: #fff; text-decoration: none; background: #dc3545; padding: 8px 15px; border-radius: 5px;">Logout</a>
    </div>
  </div>
</header>

<main class="admin-queries">
  <div class="queries-header">
    <h1>Customer Enquiries</h1>
    <p>View and respond to customer enquiries</p>
  </div>

  <div class="enquiries-list">
    <?php if (!empty($enquiries)): ?>
      <?php foreach ($enquiries as $enquiry): ?>
        <div class="enquiry-item">
          <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 15px;">
            <div>
              <h3>Enquiry #<?php echo $enquiry['id']; ?></h3>
              <div class="enquiry-meta" style="color: #333;">
                <p><strong>Customer:</strong> <?php echo htmlspecialchars($enquiry['username']); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($enquiry['phone'] ?: 'Not provided'); ?></p>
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
            <p><strong>Message:</strong></p>
            <p><?php echo nl2br(htmlspecialchars($enquiry['message'])); ?></p>
          </div>
          
          <?php if ($enquiry['admin_response']): ?>
            <div style="background: #e8f5e8; padding: 15px; border-radius: 8px; margin: 10px 0; border-left: 3px solid #28a745; color: #333;">
              <p><strong>Admin Response:</strong></p>
              <p><?php echo nl2br(htmlspecialchars($enquiry['admin_response'])); ?></p>
            </div>
          <?php endif; ?>
          
          <?php if ($enquiry['status'] === 'pending'): ?>
            <div style="margin-top: 15px;">
              <form method="POST" style="display: flex; gap: 10px; align-items: flex-start;">
                <input type="hidden" name="action" value="add_response">
                <input type="hidden" name="enquiry_id" value="<?php echo $enquiry['id']; ?>">
                <textarea name="response" placeholder="Type your response here..." style="flex: 1; padding: 10px; border: 1px solid #ccc; border-radius: 5px; min-height: 60px;" required></textarea>
                <button type="submit" style="background: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; white-space: nowrap;">Send Response</button>
              </form>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div style="background: rgba(255,255,255,0.9); padding: 40px; border-radius: 12px; text-align: center; margin: 20px 0;">
        <h3 style="color: #666;">No Enquiries Yet</h3>
        <p style="color: #666;">When customers send enquiries, they will appear here.</p>
        <p style="color: #666; font-style: italic;">Tell your customers to contact you through the enquiry form!</p>
      </div>
    <?php endif; ?>
  </div>
</main>

<footer>
  <p>&copy; 2025 Sugar Wholesale. All Rights Reserved.</p>
</footer>

</body>
</html>
