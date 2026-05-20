<?php
session_start();
// 1. Handle Logout Logic
// Check if the user clicked the logout link (which adds ?action=logout to the URL)
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    // Remove all session variables
    session_unset();
    // Destroy the session entirely
    session_destroy();
    // Redirect back to the login page
    header("Location: task1-login.php");
    exit;
}

// 2. Protect the page
// Check if the logged_in session variable exists and is true
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    // User is not logged in, redirect to login page
    header("Location: task1-login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
</head>
<body>
    <h2>Login Successful!</h2>
    <p>Welcome to the protected area, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>.</p>
    
    <p>Because your session is active, you can view this page.</p>
    
    <!-- Link points to the same page, but adds the action=logout parameter -->
    <a href="task1-welcome.php?action=logout"><button>Logout</button></a>
</body>
</html>