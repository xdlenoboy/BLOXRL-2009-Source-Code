<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/header.php');

if (!isset($_USER) || $_USER['user_admin'] !== "Administrator") {
    die("Admins only.");
}

if (isset($_GET['close'])) {
    $id = (int)$_GET['close'];
    $stmt = $con->prepare("UPDATE reports SET status='Closed' WHERE id=:id");
    $stmt->execute([':id' => $id]);
}


if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $con->prepare("DELETE FROM reports WHERE id=:id");
    $stmt->execute([':id' => $id]);
}

$stmt = $con->prepare("
    SELECT r.*, 
           u1.username AS reporter_name,
           u2.username AS reported_name
    FROM reports r
    LEFT JOIN users u1 ON u1.id = r.reporter_id
    LEFT JOIN users u2 ON u2.id = r.reported_user_id
    ORDER BY r.id DESC
");
$stmt->execute();
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<title><?=$sitename?> - User Reports</title>

<center>
<h2>User Reports</h2>

<?php foreach ($reports as $r): ?>
<div style="border:1px solid #555; width:650px; margin:10px; padding:10px; text-align:left;">

    <b>Reported user:</b>
    <a href="/User.php?ID=<?=$r['reported_user_id']?>">
        <?=htmlspecialchars($r['reported_name'] ?? $r['reported_user'])?>
    </a><br>

    <b>Reported by:</b>
    <a href="/User.php?ID=<?=$r['reporter_id']?>">
        <?=htmlspecialchars($r['reporter_name'] ?? 'Unknown')?>
    </a><br>

    <b>Status:</b> <?=$r['status']?><br>
    <b>Date:</b> <?=$r['created_at']?><br><br>

    <b>Reason:</b><br>
    <?=nl2br(htmlspecialchars($r['reason']))?><br><br>

    <?php if ($r['status'] === 'Open'): ?>
        <a href="?close=<?=$r['id']?>" onclick="return confirm('Close this report?')">
            [ Close ]
        </a>
    <?php endif; ?>

    | <a href="?delete=<?=$r['id']?>" style="color:red;"
         onclick="return confirm('Delete this report?')">
         [ Delete ]
      </a>
</div>
<?php endforeach; ?>

</center>

<?php require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/foot.php'); ?>
