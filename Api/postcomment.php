<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/config.php');
if (!isset($_USER['id'])) {
    die("Not logged in.");
}

if (!isset($_GET['id'])) {
    die("Invalid asset.");
}

$assetid = (int)$_GET['id'];
$comment = trim($_POST['content'] ?? '');

if ($comment === '') {
    die("Comment is empty.");
}

$stmt = $db->prepare("
    INSERT INTO comments (assetid, userid, content, time_posted)
    VALUES (:assetid, :userid, :content, :time)
");

$stmt->execute([
    ':assetid' => $assetid,
    ':userid'  => $_USER['id'],
    ':content' => $comment,
    ':time'    => time()
]);

header("Location: /Item.aspx?ID=".$assetid);
exit;
?>
