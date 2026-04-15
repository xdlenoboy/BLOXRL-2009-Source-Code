<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/maincore/config.php';

$serverid = $_GET['serverid'] ?? '';
$userid   = (int)($_GET['userid'] ?? 0);

if(!$serverid || !$userid){
    echo "print('invalid')";
    exit;
}

$stmt = $db->prepare("DELETE FROM serverplayers WHERE serverid=? AND userid=?");
$stmt->execute([$serverid,$userid]);

echo "print('left')";