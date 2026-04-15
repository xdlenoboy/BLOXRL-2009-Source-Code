<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/maincore/config.php';

$stmt = $db->query("SELECT MAX(id) FROM users");
$maxId = $stmt->fetchColumn();

$randomId = rand(1, $maxId);

$stmt = $db->prepare("SELECT id FROM users WHERE id >= ? LIMIT 1");
$stmt->execute([$randomId]);

$userId = $stmt->fetchColumn();

$avatarPath = $_SERVER['DOCUMENT_ROOT']."/renders/render_user_".$userId.".png";

if (!file_exists($avatarPath)) {
    die("No avatar found");
}

header("Content-Type: image/png");
readfile($avatarPath);
exit;
?>
