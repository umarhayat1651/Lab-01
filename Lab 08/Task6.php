<html>

<body>

<h2>Upload Image / File</h2>

<form method="POST" action="" enctype="multipart/form-data">

    Select File:
    <input type="file" name="file"><br><br>

    <input type="submit" name="upload" value="Upload">

</form>

<?php
if (isset($_POST['upload'])) {

    $fileName = $_FILES['file']['name'];
    $tempName = $_FILES['file']['tmp_name'];

    // Folder where file will be saved
    $folder = "uploads/" . $fileName;

    // Move file to folder
    if (move_uploaded_file($tempName, $folder)) {
        echo "<h3>File uploaded successfully!</h3>";
        echo "<img src='$folder' width='200'>";
    } else {
        echo "<h3>Upload failed!</h3>";
    }
}
?>

</body>
</html>