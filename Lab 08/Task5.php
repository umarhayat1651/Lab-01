<?php

$conn = mysqli_connect("localhost", "root", "", "web lab 08");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {

    $loginid = $_POST['loginid'];

    // Delete query
    $sql = "DELETE FROM users WHERE loginid='$loginid'";

    if (mysqli_query($conn, $sql)) {
        echo "<h2>Record deleted successfully!</h2>";
    } else {
        echo "<h2>Error: " . mysqli_error($conn) . "</h2>";
    }
}
?>

<html>
<body>

<h2>Delete User Record</h2>
<form method="POST" action="">

    Enter Login ID:<br>
    <input type="text" name="loginid" required><br><br>

    <input type="submit" name="submit" value="Delete">

</form>

</body>
</html>