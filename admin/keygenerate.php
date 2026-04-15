<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include($_SERVER['DOCUMENT_ROOT'] . '/maincore/header.php');

if (!isset($_USER) || ($_USER['user_admin'] !== 'Administrator' && $_USER['user_admin'] !== 'Moderator')) {
    die("No admin, NO PASS!");
}

function generarInviteKey() {
    $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789@!()/&%$#';
    $segmentos = [];

    for ($i = 0; $i < 3; $i++) {
        $segmento = '';
        for ($j = 0; $j < 4; $j++) {
            $segmento .= $chars[random_int(0, strlen($chars) - 1)];
        }
        $segmentos[] = $segmento;
    }

    return 'BLOXRL-' . implode('-', $segmentos);
}

$message = "";

if (isset($_POST['generate'])) {
    if (!isset($con)) {
        die('Error: no connection to DB');
    }

    $key = generarInviteKey();

    try {
        $stmt = $con->prepare("INSERT INTO invite_keys (invite_key, used, created_at) VALUES (:key, 0, NOW())");
        $stmt->execute([':key' => $key]);
        $message = " New Invite Key created: <b>{$key}</b>";
    } catch (PDOException $e) {
        $message = " Error saving key: " . $e->getMessage();
    }
}


$stmt = $con->prepare("SELECT * FROM invite_keys ORDER BY created_at DESC");
$stmt->execute();
$keys = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<title><?=$sitename?> - Invite Key Generator</title>

<div class="admin-container">
    <a href="/admin/sitesettings.php" class="back-button">← Back to Site Settings</a>
    <h2 class="admin-title">🔑 Invite Key Generator</h2>
    <p style="color:#aaa;">Create and manage invitation keys for registration access.</p>

    <div class="admin-box" style="margin-top:25px;">
        <form method="POST">
            <button type="submit" name="generate" class="admin-btn blue">Generate New Key</button>
        </form>

        <?php if (!empty($message)): ?>
            <div class="admin-message" style="margin-top:20px; color:#0ff;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="admin-table" style="margin-top:40px;">
        <h3 style="margin-bottom:15px;">All Invite Keys</h3>
        <table style="width:100%; border-collapse:collapse; background-color:#1a1a1a; color:#eee;">
            <thead>
                <tr style="background-color:#333;">
                    <th style="padding:10px; border-bottom:1px solid #555;">ID</th>
                    <th style="padding:10px; border-bottom:1px solid #555;">Invite Key</th>
                    <th style="padding:10px; border-bottom:1px solid #555;">Status</th>
                    <th style="padding:10px; border-bottom:1px solid #555;">Created</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($keys) > 0): ?>
                    <?php foreach ($keys as $key): ?>
                        <?php $isUsed = intval($key['used']) === 1; ?>
                        <tr style="text-align:center;">
                            <td style="padding:8px; border-bottom:1px solid #444;"><?php echo htmlspecialchars($key['id']); ?></td>
                            <td style="padding:8px; border-bottom:1px solid #444; font-family:monospace;"><?php echo htmlspecialchars($key['invite_key']); ?></td>
                            <td style="padding:8px; border-bottom:1px solid #444;">
                                <?php if ($isUsed): ?>
                                    <span style="background-color:#4d0000; color:#ff8080; padding:4px 8px; border-radius:4px;">Used</span>
                                <?php else: ?>
                                    <span style="background-color:#003300; color:#80ff80; padding:4px 8px; border-radius:4px;">Unused</span>
                                <?php endif; ?>
                            </td>
                            <td style="padding:8px; border-bottom:1px solid #444;"><?php echo htmlspecialchars($key['created_at']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="4" style="padding:10px;">There are no invite keys yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/foot.php'); ?>
