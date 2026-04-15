<?php
session_start();
require_once $_SERVER['DOCUMENT_ROOT'].'/maincore/header.php';

global $_USER, $db;

// Role check
if (!isset($_USER['schooldude']) || $_USER['schooldude'] !== 'yea') {
    die("Access denied.");
}

// Token anti refresh
if (empty($_SESSION['splash_token'])) {
    $_SESSION['splash_token'] = bin2hex(random_bytes(16));
}

// Insert splash
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['message'], $_POST['token']) &&
    hash_equals($_SESSION['splash_token'], $_POST['token'])
) {
    $msg = trim($_POST['message']);

    if ($msg !== '') {
        $msg = mb_substr($msg, 0, 255);
        $stmt = $db->prepare("INSERT INTO splashes (message) VALUES (:msg)");
        $stmt->execute([':msg' => $msg]);
    }

    $_SESSION['splash_token'] = bin2hex(random_bytes(16));
    header("Location: ".$_SERVER['REQUEST_URI']);
    exit;
}

// Get splashes
$stmt = $db->query("SELECT id, message FROM splashes ORDER BY id DESC");
$splashes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<title>Splashy Splash - <?=$sitename?></title>
<style>
#Item {
    font-family: Verdana, Sans-Serif;
    padding: 10px;
}
#ItemContainer {
    background-color: #eee;
    border: solid 1px #555;
    color: #555;
    margin: 20px auto;
    width: 720px;
}
#Actions {
    background-color: #fff;
    border-bottom: dashed 1px #555;
    border-left: dashed 1px #555;
    border-right: dashed 1px #555;
    float: left;
    padding: 5px;
    text-align: center;
    width: 260px;
}
.PlayGames {
    background-color: #ccc;
    border: dashed 1px Green;
    color: Green;
    float: right;
    margin-top: 10px;
    padding: 10px 5px;
    width: 325px;
}
</style>

<br>

<div id="ItemContainer">
    <h2 style="text-align:center;">Splash or idk</h2>

    <div id="Item">

        <div id="Actions">
            <h3>Add Splash</h3>
            <form method="post">
                <textarea name="message" required style="width:95%;height:70px;"></textarea>
                <input type="hidden" name="token" value="<?=htmlspecialchars($_SESSION['splash_token']);?>">
                <br><br>
                <input type="submit" value="Add">
            </form>
        </div>

        <div class="PlayGames">
            <h3>Current Splashes</h3>
            <?php foreach ($splashes as $s): ?>
                <div>- <?=htmlspecialchars($s['message']);?></div>
            <?php endforeach; ?>
        </div>

        <div style="clear:both"></div>
    </div>
</div>
