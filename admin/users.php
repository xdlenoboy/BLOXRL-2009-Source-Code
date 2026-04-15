<?php 
require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/header.php'); 

if (!isset($_USER) || ($_USER['user_admin'] !== 'Administrator' && $_USER['user_admin'] !== 'Moderator')) {
    die("No admin, NO PASS!");
}
$users = [];
if (isset($_GET['q']) && !empty($_GET['q'])) {
    $q = "%".$_GET['q']."%";
    $stmt = $con->prepare("SELECT id, username, bux, tix, user_admin, bantype FROM users WHERE username LIKE :q OR email LIKE :q ORDER BY id ASC");
    $stmt->execute([':q' => $q]);
} else {
    $stmt = $con->prepare("SELECT id, username, bux, tix, user_admin, bantype FROM users ORDER BY id ASC");
    $stmt->execute();
}
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<head>
    <title>User Manager - <?=$sitename?></title>

</head>
<body>
<div class="admin-container">
    <h2>User Manager</h2>

    <div class="search-box">
        <form method="GET" action="">
            <input type="text" name="q" placeholder="Search username..." value="<?=isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''?>">
            <input type="submit" value="Search">
        </form>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Bux</th>
            <th>Tix</th>
            <th>Role</th>
            <th>Ban Type</th>
            <th>Actions</th>
        </tr>
        <?php if (count($users) > 0): ?>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?=$user['id']?></td>
                    <td><?=htmlspecialchars($user['username'])?></td>
                    <td><?=$user['bux']?></td>
                    <td><?=$user['tix']?></td>
                    <td><?=htmlspecialchars($user['user_admin'])?></td>
                    <td><?=htmlspecialchars($user['bantype'])?></td>
                    <td>
                <a class="action-btn" href="giftcurrency.php?id=<?=$user['id']?>">Give Currency</a>|
                <?php if($user['bantype'] === 'None'): ?>
                    <a class="action-btn" href="ban.php?id=<?=$user['id']?>">Ban</a>|
                    <a class="action-btn" href="giveadmin.php?id=<?=$user['id']?>">Give Roles</a>|
                <?php else: ?>
                    <a class="action-btn" href="unban.php?id=<?=$user['id']?>">Unban</a>
                <?php endif; ?>
            </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="7" class="no-results">what is bro searching? 👀</td></tr>
        <?php endif; ?>
    </table>
</div>
</body>
