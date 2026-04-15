<?php 
require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/header.php'); 

// only adminsaaasd
if (!isset($_USER) || $_USER['user_admin'] !== "Administrator") {
    die("No admin, NO PASS!");
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
?>
<title><?=$sitename?> - Give Money</title>

<center>
<div class="admin-container">
    <a href="index.php" class="back-button">← Back</a>
    <h2 class="admin-title">Give Money</h2>

    <div class="admin-box">
        <p>Select which currency to give:</p>
        <div class="admin-buttons">
            <a href="givebux.php<?= $id ? '?id=' . $id : '' ?>" class="admin-btn blue">Give <?=$bux?></a>
            |
            <a href="givetux.php<?= $id ? '?id=' . $id : '' ?>" class="admin-btn green">Give Tickets</a>
        </div>
    </div>
</div>
</center>

<?php require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/foot.php'); ?>

