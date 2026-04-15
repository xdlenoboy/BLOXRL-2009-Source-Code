<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/header.php');

if (!isset($_USER) || !in_array($_USER['user_admin'], ['Administrator','Moderator'])) {
    die("NO ACCESS");
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($name === '') {
        $message = "Name cannot be empty.";
    }
    elseif (!isset($_FILES['rbxm'])) {
        $message = "No file uploaded.";
    }
    else {

        $file = $_FILES['rbxm'];
        $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if ($ext !== 'rbxm') {
            $message = "Only .rbxm files allowed.";
        }
        elseif ($file['size'] > 10 * 1024 * 1024) {
            $message = "File too large (max 10MB).";
        }
        else {

            $dir = $_SERVER['DOCUMENT_ROOT'].'/assets/catalog/heads/';
            if (!is_dir($dir)) {
                mkdir($dir, 0777, true);
            }

            $filename = 'head_' . rand(10,9999) . '.rbxm';
            $diskPath = $dir . $filename;
            $dbPath   = '/assets/catalog/heads/' . $filename;

            if (!move_uploaded_file($file['tmp_name'], $diskPath)) {
                $message = "Failed to save file.";
            }
            else {

    
                $stmt = $db->prepare("
                    INSERT INTO catalog
                    (name, description, type, creator_id, creator_name, filename, thumbnail, created_at)
                    VALUES
                    (:name, :description, 'head', :cid, :cname, :file, '', :created)
                ");

                $stmt->execute([
                    ':name'    => $name,
                    ':description' => $description,
                    ':cid'     => $_USER['id'],
                    ':cname'   => $_USER['username'],
                    ':file'    => $dbPath,
                    ':created' => time()
                ]);

                $message = "Head uploaded successfully (status: pending).";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload Hat</title>
</head>
<body>
<center>
<h2>Upload Hat</h2>

<?php if ($message): ?>
<p><b><?=htmlspecialchars($message)?></b></p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <label>Name</label><br>
    <input type="text" name="name" maxlength="100"><br><br>

    <label>Description</label><br>
    <textarea name="description"></textarea><br><br>

    <label>RBXM file</label><br>
    <input type="file" name="rbxm" accept=".rbxm"><br><br>

    <button type="submit">Upload Head</button>
</form>
</center>
</body>
</html>
