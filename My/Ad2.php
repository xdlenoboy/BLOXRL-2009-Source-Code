<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/maincore/header.php';


$itemId = (int)($_GET['targetId'] ?? 0);

$q = $db->prepare("SELECT * FROM catalog WHERE id = ?");
$q->execute([$itemId]);

if ($q->rowCount() < 1) {
    die("Item does not exist.");
}

$item = $q->fetch(PDO::FETCH_ASSOC);

if ($item['creator_id'] != $_USER['id']) {
    die("You don't own this item.");
}

if (isset($_POST['submit'])) {

    $title = trim($_POST['titleol']);
    if ($title === '') {
        die("Ad title required.");
    }

    $adurl = "/Item.aspx?ID=".$item['id'];

    if (!isset($_FILES['file']) || $_FILES['file']['error'] !== 0) {
        die("Please select an image.");
    }

    $uploadDir = $_SERVER['DOCUMENT_ROOT']."/images/Ad2/";
    $fileName  = basename($_FILES["file"]["name"]);

    if (strpos($fileName, ' ') !== false) {
        die("File name cannot contain spaces.");
    }

    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    if ($ext !== "png" && $ext !== "jpg" && $ext !== "jpeg" && $ext !== "gif") {
        die("Only PNG, JPG, JPEG, and GIF files allowed.");
    }

    if ($_FILES["file"]["size"] > 5 * 1024 * 1024) {
        die("Max file size is 5MB.");
    }

    $img = getimagesize($_FILES["file"]["tmp_name"]);
    if (!$img || $img[0] != 160 || $img[1] != 600) {
        die("Image must be exactly 160x600.");
    }

    $targetFile = $uploadDir.$fileName;
    if (file_exists($targetFile)) {
        die("File already exists.");
    }

    move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile);

    $imgUrl = "/images/Ad2/".$fileName;

    $stmt = $db->prepare("
        INSERT INTO ads
        (creator_id, item_id, adtitle, adurl, adimg, status, moderation, type)
        VALUES (?, ?, ?, ?, ?, 'running', 'accepted', '160x600')
    ");
    $stmt->execute([
        $_USER['id'],
        $item['id'],
        $title,
        $adurl,
        $imgUrl
    ]);

    header("Location: /My/AdInventory.aspx");
    exit;
}
if (!isset($_USER['id'])) {
    die("<center>You must be logged in to create advertisements.</center>");
}
?>

<div id="Body">
<form method="post" enctype="multipart/form-data" style="padding:25px;">
    <h2>Create Advertisement</h2>

    <p>
        Upload a <b>160x600 PNG banner</b> to advertise your item.
    </p>

    <div style="margin-top:15px;">
        <b>Upload Image</b><br>
        <input type="file" name="file">
    </div>

    <div style="margin-top:10px;">
        <b>Ad Title</b><br>
        <input name="titleol" class="TextBox" style="width:200px;">
    </div>

    <div style="margin-top:15px;">
        <input type="submit" name="submit" class="Button" value="Upload Ad">
    </div>
</form>
</div>
