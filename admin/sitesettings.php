<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/header.php');

// only adminasndkaslkd
if (!isset($_USER) || $_USER['user_admin'] !== "Administrator") {
    die("no get out");
}

?>
<title><?=$sitename?> - Site Settings</title>
<center>
<div class="admin-container">
    <a href="/index.aspx" class="back-button">← Back to Home</a>
    <h2 class="admin-title"><?=$sitename?> Site Settings</h2>

    <div class="admin-grid">
        <div class="admin-card">
            <h3>System Alerts</h3>
            <p>Create and manage site-wide alerts shown to users.</p>
            <a href="/admin/alertmanager.aspx" class="admin-btn blue">Manage Alerts</a>
        </div>

        <div class="admin-card">
            <h3>Site News</h3>
            <p>Edit or add homepage news displayed to all users.</p>
            <a href="/admin/news.aspx" class="admin-btn green">Manage News</a>
        </div>

        <div class="admin-card">
            <h3>Invite Key Generator</h3>
            <p>Generate, view, or delete registration invite keys.</p>
            <a href="/admin/keygenerate.aspx" class="admin-btn yellow">Open Generator</a>
        </div>
        <div class="admin-card">
            <h3>Maintenance</h3>
            <p>Enable/disable and check the status of it.</p>
            <a href="/admin/maintenance.aspx" class="admin-btn yellow">Moderate</a>
        </div>

</center>
    <?php require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/foot.php'); ?>