<?php
session_start();

// Destroy all sessions
unset($_SESSION['loggedin']);
unset($_SESSION['username']);
unset($_SESSION['admin_loggedin']);
unset($_SESSION['admin_username']);
unset($_SESSION['admin_id']);

// Redirect to welcome page
echo "<script>alert('✅ Logged out successfully!'); window.location.href='welcome.php';</script>";
exit();
?>


