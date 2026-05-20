<?php

$conn = mysqli_connect("localhost", "root", "", "web lab 08");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Select all records
$sql = "SELECT * FROM users";
$result = mysqli_query($conn, $sql);

?>

<html>
<body>

<h2>User Data from Database</h2>

<table border="1" cellpadding="10">

    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Gender</th>
        <th>Address</th>
        <th>Login ID</th>
        <th>Agreed</th>
    </tr>

<?php

if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {

?>

    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo $row['gender']; ?></td>
        <td><?php echo $row['address']; ?></td>
        <td><?php echo $row['loginid']; ?></td>
        <td><?php echo $row['agreed']; ?></td>
    </tr>

<?php
        }
    } else {
        echo "<tr><td colspan='7'>No records found</td></tr>";
    }

?>

</table>

</body>
</html>