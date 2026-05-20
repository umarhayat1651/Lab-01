<?php
// Always start the session at the very top of the file
session_start();

// If the user is already logged in, redirect them away from the login page
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: task1-welcome.php");
    exit;
}

$error_message = '';

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Verify credentials
    if ($username === 'admin' && $password === '12345') {
        // Credentials are correct, set session variables
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username;
        
        // Redirect to the protected page
        header("Location: task1-welcome.php");
        exit;
    } else {
        $error_message = "Invalid username or password. Use admin / 12345";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Lab Task 1 - Login</title>
</head>
<body>
    <h2>System Login</h2>
    
    <!-- Display error message if login fails -->
    <?php if($error_message != ''): ?>
        <p style="color: red;"><?php echo $error_message; ?></p>
    <?php endif; ?>
    
    <!-- Updated action to point to the new file name -->
    <form method="POST" action="task1-login.php">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>
        
        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>
        
        <button type="submit">Login</button>
    </form>
</body>
</html>