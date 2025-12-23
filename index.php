<?php
include 'db.php';

$packages = mysqli_query($conn,"SELECT p.*, 
    (SELECT image FROM images WHERE package_id=p.id LIMIT 1) AS cover 
    FROM packages p");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Nature Gallery</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<h1 class="page-title">Nature Gallery</h1>

<div class="gallery">
<?php while($p = mysqli_fetch_assoc($packages)){ ?>
    <div class="card" onclick="openGallery(<?= $p['id'] ?>)">
        <img src="uploads/<?= $p['cover'] ?? 'default.jpg' ?>">
        <div class="card-title"><?= htmlspecialchars($p['title']) ?></div>
    </div>
<?php } ?>
</div>

<!-- POPUP MODAL -->
<div class="popup" id="popup">
    <div class="popup-content">
        <span class="popup-close" onclick="closePopup()">×</span>
        <div id="popup-content"></div>
    </div>
</div>

<script>
function openGallery(id){
    fetch("gallery.php?id=" + id)
        .then(res => res.text())
        .then(data => {
            document.getElementById("popup-content").innerHTML = data;
            document.getElementById("popup").style.display = "flex";
        });
}

function closePopup(){
    document.getElementById("popup").style.display = "none";
}
</script>

</body>
</html>
