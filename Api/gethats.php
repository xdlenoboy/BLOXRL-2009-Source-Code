<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/maincore/config.php';

header("Content-Type: text/plain");
$uid = isset($_GET['userid']) ? (int)$_GET['userid'] : 0;
if ($uid <= 0) exit;

$stmt = $db->prepare("
    SELECT c.filename
    FROM wearing w
    JOIN catalog c ON c.id = w.itemid
    WHERE w.userid = ?
    AND c.type = 'hat'
");
$stmt->execute([$uid]);
$hats = $stmt->fetchAll(PDO::FETCH_ASSOC);

$index = 1;

foreach ($hats as $hat) {

    $url = "http://bloxrl.lol".$hat['filename'];

    echo '
    local hat'.$index.' = game:GetObjects("'.$url.'")[1]
    if hat'.$index.' then
        hat'.$index.'.Parent = Character
    end
    ';

    $index++;
}
