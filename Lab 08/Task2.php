<?php

$conn = mysqli_connect("localhost", "root", "", "web lab 08");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if(isset($_POST['submit'])) {
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $loginid = $_POST['loginid'];
    $password = $_POST['password'];
    $agreed = isset($_POST['agreed']) ? 1 : 0;

    $sql = "INSERT INTO users (name, gender, email, address, loginid, password, agreed)
    VALUES ('$name', '$gender', '$email', '$address', '$loginid', '$password', '$agreed')";

    if (mysqli_query($conn, $sql)) {
        echo "<h2>Signup successful!</h2>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

?>

<html>
<body>

<h2>Sign Up Form</h2>

<form method="POST" id="SignUpForm" onsubmit="return validateForm()">

    <label for="name">Name:</label>
    <input type="text" id="name" name="name" placeholder="Enter your name" required>
    <br><br>

    <label>Gender:</label>
    <input type="radio" id="male" name="gender" value="male" required> Male
    <input type="radio" id="female" name="gender" value="female"> Female
    <br><br>

    <label for="email">Email:</label>
    <input type="email" id="email" name="email" placeholder="Enter your email" required>
    <br><br>

    <label for="address">Address:</label>
    <input type="textarea" id="address" name="address" placeholder="Enter your address">
    <br><br>

    <label for="loginid">Login ID:</label>
    <input type="text" id="loginid" name="loginid" placeholder="Enter your login ID" required>
    <br><br>

    <label for="password">Password:</label>
    <input type="password" id="password" name="password" placeholder="Enter your password" required>
    <br><br>

    <label for="agreed">
        <input type="checkbox" id="agreed" name="agreed" value="1">
        Agree with Policy
    </label>
    <br><br>

    <input type="submit" id="submitBtn" name="submit" value="Submit">
    <input type="reset" value="Reset">

</form>

<script src="validate.js"></script>

</body>
</html>

