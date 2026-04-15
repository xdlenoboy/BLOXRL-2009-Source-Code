<?php require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/header.php'); 
if (!isset($_USER) || ($_USER['user_admin'] !== 'Administrator' && $_USER['user_admin'] !== 'Moderator')) {
    die("No admin, NO PASS!");
}

?>
<center>
<head>
    <title>Admin Panel - <?=$sitename?></title>
</head>
<body>
<div class="admin-container">
    <p>Welcome back, <b><?=htmlspecialchars($_USER['username'])?></b>!</p>
    <h2><?=$sitename2?> Admin panel!</h2>

    <div class="admin-grid">
        <a href="users.aspx" class="admin-card">
            <h2>User Manager</h2>
            <p>Ban/unban users, edit balances and roles.</p>
        </a>

        <a href="items.aspx" class="admin-card">
            <h2>Catalog</h2>
            <p>Manage items and their properties.</p>
        </a>

        <a href="reports.aspx" class="admin-card">
            <h2>Reports</h2>
            <p>check the new reports</p>
        </a>

        <a href="AltIdentifier.aspx" class="admin-card">
            <h2>Alt Identifier</h2>
            <p>Find alt accounts by IP logs.</p>
        </a>

        <a href="renderitems.aspx" class="admin-card">
            <h2>Render items</h2>
            <p>Render... items bru is easy</p>
        </a>

        <a href="sitesettings.aspx" class="admin-card">
            <h2>Site Settings</h2>
            <p>Manage alerts and more!</p>
        </a>
    </div>
</div>
</body>
<center>
    <?php require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/foot.php'); ?>