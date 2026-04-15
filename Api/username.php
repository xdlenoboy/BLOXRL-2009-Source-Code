<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/maincore/config.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $db->prepare("SELECT username FROM users WHERE id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($row) {
    echo 'return "' . addslashes($row['username']) . '"';
} else {
    echo 'return "Guest"';
}