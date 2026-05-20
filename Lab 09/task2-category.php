<?php
session_start();

// Protect the page
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: task1-login.php");
    exit;
}

// Initialize the categories with books and laptops
if (!isset($_SESSION['categories'])) {
    $_SESSION['categories'] = ['Books', 'Laptops'];
}

// Logic to add a new category
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_category'])) {
    $new_category = trim($_POST['category_name']);
    if (!empty($new_category) && !in_array($new_category, $_SESSION['categories'])) {
        $_SESSION['categories'][] = $new_category;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Task 2 - Categories</title>
</head>
<body>
    <h2>Category Management</h2>
    
    <!-- The lab requires 3 categories, so you can use this form to add the 3rd one -->
    <form method="POST" action="task2-category.php">
        <label>Add New Category:</label>
        <input type="text" name="category_name" required>
        <button type="submit" name="add_category">Add</button>
    </form>

    <h3>Current Categories:</h3>
    <ul>
        <?php foreach ($_SESSION['categories'] as $cat): ?>
            <li><?php echo htmlspecialchars($cat); ?></li>
        <?php endforeach; ?>
    </ul>

    <br>
    <a href="task3-add-item.php">Go to Task 3 (Add Items)</a>
</body>
</html>