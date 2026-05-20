<?php

$conn = mysqli_connect("localhost", "root", "", "web lab 08");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {

    $loginid = $_POST['loginid'];
    $name = $_POST['name'];
    $email = $_POST['email'];

    // Update query based on loginid
    $sql = "UPDATE users SET 
            name='$name',
            email='$email'
            WHERE loginid='$loginid'";

    if (mysqli_query($conn, $sql)) {
        $message = "Record updated successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
    echo "<h2>".$message."</h2>";
}
?>

<html>

<body>

<h2>Update User Data</h2>

<form method="POST">

    Login ID:<br>
    <input type="text" name="loginid" required><br><br>

    New Name:<br>
    <input type="text" name="name" required><br><br>

    New Email:<br>
    <input type="email" name="email" required><br><br>

    <input type="submit" name="submit" value="Update">

</form>

<br>

</body>
</html>