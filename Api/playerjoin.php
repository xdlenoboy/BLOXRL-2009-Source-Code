<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/maincore/config.php';

$serverid = $_GET['serverid'] ?? '';
$userid   = (int)($_GET['userid'] ?? 0);

if(!$serverid || !$userid){
    echo "print('invalid')";
    exit;
}

$stmt = $db->prepare("INSERT INTO serverplayers (serverid, userid) VALUES (?, ?)");
$stmt->execute([$serverid,$userid]);

echo "print('joined')";