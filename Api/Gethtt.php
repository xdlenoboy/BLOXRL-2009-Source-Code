<?php
require("../maincore/config.php");

$secret = "lolguy";

if (!isset($_GET['key']) || $_GET['key'] !== $secret) {
    exit("Forbidden");
}

$killer = isset($_GET['killer']) ? (int)$_GET['killer'] : 0;
$killed = isset($_GET['killed']) ? (int)$_GET['killed'] : 0;

if ($killer <= 0 || $killed <= 0) {
    exit("Invalid IDs");
}

try {

    if ($killer != $killed) {
        $stmt = $con->prepare("UPDATE users SET kos = kos + 1, tix = tix + 2 WHERE id = ?");
        $stmt->execute([$killer]);
    }

    $stmt = $con->prepare("UPDATE users SET wos = wos + 1 WHERE id = ?");
    $stmt->execute([$killed]);

    echo "OK";

} catch (PDOException $e) {
    echo "DB Error";
}
?>
