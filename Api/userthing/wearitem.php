<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/maincore/config.php';

if (!isset($_USER['id'])) {
    http_response_code(401);
    exit;
}

$itemId = (int)($_POST['id'] ?? 0);
$uid    = $_USER['id'];

if (!$itemId) exit;

$stmt = $db->prepare("SELECT id, type FROM catalog WHERE id = ?");
$stmt->execute([$itemId]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) exit;

if ($item['type'] === 'hat') {

    $stmt = $db->prepare("
        SELECT COUNT(*) 
        FROM wearing w
        JOIN catalog c ON w.itemid = c.id
        WHERE w.userid = ? AND c.type = 'hat'
    ");
    $stmt->execute([$uid]);
    $hatCount = (int)$stmt->fetchColumn();

    if ($hatCount >= 3) {
        http_response_code(400);
        echo "max_hats";
        exit;
    }
}

if ($item['type'] !== 'hat') {
    $stmt = $db->prepare("
        DELETE w FROM wearing w
        JOIN catalog c ON w.itemid = c.id
        WHERE w.userid = ? AND c.type = ?
    ");
    $stmt->execute([$uid, $item['type']]);
}

$stmt = $db->prepare("
    INSERT IGNORE INTO wearing (userid, itemid)
    VALUES (?, ?)
");
$stmt->execute([$uid, $itemId]);

echo "ok";
