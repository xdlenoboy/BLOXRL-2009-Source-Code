<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/maincore/config.php';


$id = intval($_POST['id'] ?? 0);
if ($id <= 0) exit;

$stmt = $db->prepare("
    DELETE FROM wearing
    WHERE userid = :uid AND itemid = :itemid
");
$stmt->execute([
    ':uid' => $_USER['id'],
    ':itemid' => $id
]);

echo "ok";
