<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/maincore/config.php');

if (!isset($_COOKIE['session_token'])) {
    header('Location: /');
    exit;
}

if (!isset($_USER)) {
    $stmt = $db->prepare("SELECT users.* FROM users 
        INNER JOIN sessions ON sessions.userId = users.id 
        WHERE sessions.sessKey = :sessKey LIMIT 1");
    $stmt->execute([':sessKey' => $_COOKIE['session_token']]);
    $_USER = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (!$_USER) {
    header('Location: /');
    exit;
}

if (!isset($_REQUEST["all"])) {
    $xd = $db->prepare("DELETE FROM sessions WHERE sessKey = :session");
    $xd->execute([':session' => $_COOKIE["session_token"]]);
} else {
    $xd = $db->prepare("DELETE FROM sessions WHERE userId = :id");
    $xd->execute([':id' => $_USER["id"]]);
}

setcookie("session_token", "", time() - 3600, "/");

header('Location: /');
exit;
?>
