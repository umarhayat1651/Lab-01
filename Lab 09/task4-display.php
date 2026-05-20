<?php
session_start();

// Protect the page: Ensure the user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: task1-login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Task 4 - Display Items</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        table { 
            border-collapse: collapse; 
            width: 60%; 
            margin-top: 15px;
        }
        th, td { 
            border: 1px solid #333; 
            padding: 10px; 
            text-align: left; 
        }
        th { 
            background-color: #f2f2f2; 
        }
        .empty-message {
            color: #d9534f;
            font-style: italic;
        }
    </style>
</head>
<body>
    <h2>Inventory Display</h2>
    
    <p>Logged in as: <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></p>
    <hr>

    <h3>All Category Items</h3>

    <!-- Check if the items array exists and has data -->
    <?php if (empty($_SESSION['items'])): ?>
        <p class="empty-message">No items found in the inventory. Go to Task 3 to add some!</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Item Name</th>
                    <th>Category</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                // Loop through the items array and create a row for each item
                $counter = 1;
                foreach ($_SESSION['items'] as $item): 
                ?>
                    <tr>
                        <td><?php echo $counter++; ?></td>
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td><?php echo htmlspecialchars($item['category']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <br><br>
    <a href="task3-add-item.php">Back to Task 3 (Add Items)</a> | 
    <a href="task2-category.php">Back to Task 2 (Categories)</a> |
    <a href="task1-welcome.php?action=logout">Logout</a>

</body>
</html>