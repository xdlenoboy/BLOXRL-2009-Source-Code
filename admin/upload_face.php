<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/header.php');

if ($_USER['user_admin'] !== "Administrator") {
    header("Location: /");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $creator_id = isset($_USER['id']) ? (int)$_USER['id'] : 0;
    $type = "Face";

    if ($creator_id === 0) {
        die("no id");
    }

    if (!isset($_FILES['asset']) || $_FILES['asset']['error'] !== UPLOAD_ERR_OK) {
        die("Error");
    }

    $file = $_FILES['asset'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, ['png'])) {
        die("nu");
    }

    $filename = "face_" . rand(0, 9999) . "." .$ext;


    $upload_dir = $_SERVER['DOCUMENT_ROOT'] . "/images/items/faces/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }


    $destination = $upload_dir . $filename;
    $relative_path = "/images/items/faces/" . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        die("no");
    }


    $stmt = $db->prepare("INSERT INTO catalog (name, creator_id, type, filename, thumbnail) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt->execute([$name, $creator_id, $type, $relative_path, $relative_path])) {
        die("im lazy - retry again");
    }

    $id = $db->lastInsertId();

    header("Location: /Item.aspx?ID=" . $id);
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Upload Face</title>
</head>
<body>
<center>
<div style="width:460px; margin-top:40px; border:1px solid #555; background:#eee; padding:20px;">
    <h2 style="margin:0; padding:0; font-size:20px;">Upload Face</h2>
    <p style="font-size:12px;">Upload here lol</p>

    <form action="" method="POST" enctype="multipart/form-data">
        <table>
            <tr>
                <td><b>Name:</b></td>
                <td><input type="text" name="name" required></td>
            </tr>

            <tr>
                <td><b>Face File:</b></td>
                <td><input type="file" name="asset" required></td>
            </tr>

            <tr>
                <td colspan="2" align="center" style="padding-top:10px;">
                    <input type="submit" value="Upload Face">
                </td>
            </tr>
        </table>
    </form>
</div>
</center>
</body>
</html>
