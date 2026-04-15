<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/header.php');

if (!isset($_USER) || $_USER['user_admin'] !== 'Administrator') {
    die("Access denied.");
}

$message = "";

if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'added') {
        $message = "<p style='color:lime;'>New alert added successfully.</p>";
    }
    if ($_GET['msg'] === 'deleted') {
        $message = "<p style='color:lime;'>Alert removed successfully.</p>";
    }
}


if (isset($_GET['delete'])) {
    $deleteId = (int)$_GET['delete'];

    $stmt = $conn->prepare("UPDATE system_alerts SET active = 0 WHERE id = :id");
    $stmt->execute([':id' => $deleteId]);

    header("Location: alerts.php?msg=deleted");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $text  = trim($_POST['alert_text'] ?? '');
    $color = $_POST['alert_color'] ?? '#ff0000';

    if ($text !== '') {
        $stmt = $conn->prepare("
            INSERT INTO system_alerts (alert_text, alert_color, active)
            VALUES (:text, :color, 1)
        ");
        $stmt->execute([
            ':text'  => $text,
            ':color' => $color
        ]);

        $conn->exec("
            UPDATE system_alerts 
            SET active = 0 
            WHERE id NOT IN (
                SELECT id FROM (
                    SELECT id 
                    FROM system_alerts 
                    WHERE active = 1 
                    ORDER BY id DESC 
                    LIMIT 5
                ) AS t
            )
        ");
    }

    header("Location: alerts.php?msg=added");
    exit;
}

$stmt = $conn->prepare("
    SELECT id, alert_text, alert_color 
    FROM system_alerts 
    WHERE active = 1 
    ORDER BY id DESC
");
$stmt->execute();
$alerts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<title><?=$sitename?> - Manage Alerts</title>

<center>
<div class="admin-container">
    <h2>System Alerts Manager</h2>

    <?=$message?>

    <form method="POST">
        <label>Alert Text:</label><br>
        <input type="text" name="alert_text" style="width:300px" required><br><br>

        <label>Alert Color:</label><br>
        <input type="color" name="alert_color" value="#ff0000"><br><br>

        <button type="submit" class="admin-btn blue">Add Alert</button>
    </form>

    <hr style="margin: 20px 0;">

    <h3>Active Alerts (max 5)</h3>

    <?php if ($alerts): ?>
        <table border="1" cellpadding="6" style="border-collapse: collapse; width: 70%; text-align: center;">
            <tr style="background-color: #222; color: #fff;">
                <th>ID</th>
                <th>Text</th>
                <th>Color</th>
                <th>Action</th>
            </tr>
            <?php foreach ($alerts as $a): ?>
                <tr>
                    <td><?=$a['id']?></td>
                    <td><?=htmlspecialchars($a['alert_text'])?></td>
                    <td>
                        <div style="width:20px;height:20px;background:<?=$a['alert_color']?>;margin:auto;"></div>
                    </td>
                    <td>
                        <a href="?delete=<?=$a['id']?>" style="color:red;"
                           onclick="return confirm('Remove this alert?')">
                           Remove
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p style="color:gray;">No active alerts.</p>
    <?php endif; ?>
</div>
</center>

<?php require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/foot.php'); ?>
