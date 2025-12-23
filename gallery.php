<?php
include 'db.php';
$id = $_GET['id'];

$res = mysqli_query($conn,"SELECT * FROM images WHERE package_id='$id'");

echo "<div class='popup-images'>";
while($row = mysqli_fetch_assoc($res)){
    echo "<img src='uploads/{$row['image']}'>";
}
echo "</div>";
