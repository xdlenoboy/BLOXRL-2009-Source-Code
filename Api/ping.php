<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/maincore/config.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) exit;

$db->prepare("
    UPDATE game_servers
    SET last_ping = NOW()
    WHERE id = ?
")->execute([$id]);
