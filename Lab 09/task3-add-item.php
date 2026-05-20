<?php
session_start();

// Protect the page
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: task1-login.php");
    exit;
}

// Initialize the items array if it doesn't exist yet
if (!isset($_SESSION['items'])) {
    $_SESSION['items'] = [];
}

$success_message = '';

// Logic to add a new item
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_item'])) {
    $item_name = trim($_POST['item_name']);
    $category = $_POST['category'];

    if (!empty($item_name) && !empty($category)) {
        // Save the item details into the session array
        $_SESSION['items'][] = [
            'name' => $item_name,
            'category' => $category
        ];
        $success_message = "Successfully added '$item_name' to the '$category' category!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Task 3 - Add Items</title>
</head>
<body>
    <h2>Add Items to Category</h2>
    
    <!-- Show a success message when an item is added -->
    <?php if($success_message != ''): ?>
        <p style="color: green;"><strong><?php echo $success_message; ?></strong></p>
    <?php endif; ?>

    <form method="POST" action="task3-add-item.php">
        <label>Item Name:</label><br>
        <input type="text" name="item_name" placeholder="e.g., Harry Potter" required><br><br>

        <label>Select Category:</label><br>
        <select name="category" required>
            <option value="">-- Select Category --</option>
            <?php 
            // Dynamically load the categories (books, laptops, etc.) from the session
            if (isset($_SESSION['categories'])) {
                foreach ($_SESSION['categories'] as $cat) {
                    echo "<option value=\"" . htmlspecialchars($cat) . "\">" . htmlspecialchars($cat) . "</option>";
                }
            } else {
                echo "<option value=\"\">No categories found! Go back to Task 2.</option>";
            }
            ?>
        </select><br><br>

        <button type="submit" name="add_item">Add Item</button>
    </form>

    <br>
    <hr>
    <a href="task2-category.php">Back to Task 2 (Categories)</a> | 
    <a href="task4-display.php">Go to Task 4 (Display Items)</a>
</body>
</html>