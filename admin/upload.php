<?php
include '../db.php';

if(isset($_POST['submit'])){
    $title = $_POST['title'];

    mysqli_query($conn,"INSERT INTO packages(title) VALUES('$title')");
    $package_id = mysqli_insert_id($conn);

    foreach($_FILES['images']['name'] as $key => $img){
        $tmp = $_FILES['images']['tmp_name'][$key];
        move_uploaded_file($tmp,"../uploads/$img");

        mysqli_query($conn,"INSERT INTO images(package_id,image)
        VALUES('$package_id','$img')");
    }

    echo "<p style='color:green'>Gallery Package Created</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload Gallery</title>
</head>
<body>

<h2>Create Gallery Package</h2>

<form method="post" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Package Name" required><br><br>
    <input type="file" name="images[]" multiple required><br><br>
    <button name="submit">Upload</button>
</form>

</body>
</html>
