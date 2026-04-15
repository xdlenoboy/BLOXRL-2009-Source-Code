<?php
require_once($_SERVER["DOCUMENT_ROOT"]."/maincore/header.php");

if (!isset($_USER) || ($_USER['user_admin'] !== 'Administrator' && $_USER['user_admin'] !== 'Moderator')) {
    die("No admin, NO PASS!");
}

?>
         <title>Alt Identifier | <?=$sitename?></title>

<?php
$message = "";
$results = [];
$ipHashes = [];

$searchId = null;
if (isset($_GET['id'])) {
    $searchId = (int)$_GET['id'];
} elseif (isset($_POST['id'])) {
    $searchId = (int)$_POST['id'];
}

if ($searchId) {
    try {
        $stmt = $con->prepare("SELECT id, username FROM users WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $searchId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            $message = "<span style='color: #ff6666;'>GRRR user not FOUND!! (ID: {$searchId}).</span>";
        } else {
   
            $stmt = $con->prepare("SELECT DISTINCT ip_hash FROM ips WHERE user = :id ORDER BY created_at DESC");
            $stmt->execute([':id' => $searchId]);
            $ipHashes = $stmt->fetchAll(PDO::FETCH_COLUMN);

            if (empty($ipHashes)) {
                $message = "<span style='color: #ffcc00;'>No IP logs for user <b>".htmlspecialchars($user['username'])."</b>.</span>";
            } else {

                $alts = [];
                $altTimes = []; 

                $stmtUsers = $con->prepare("SELECT DISTINCT user, created_at FROM ips WHERE ip_hash = :h ORDER BY created_at DESC");
                foreach ($ipHashes as $h) {
                    $stmtUsers->execute([':h' => $h]);
                    $rows = $stmtUsers->fetchAll(PDO::FETCH_ASSOC);
                    foreach ($rows as $r) {
                        $uid = (int)$r['user'];
                        if ($uid === (int)$user['id']) continue;
                        if (!in_array($uid, $alts)) {
                            $alts[] = $uid;
                            $altTimes[$uid] = $r['created_at'];
                        } else {
                            if (strtotime($r['created_at']) > strtotime($altTimes[$uid])) {
                                $altTimes[$uid] = $r['created_at'];
                            }
                        }
                    }
                }

                if (!empty($alts)) {
                    $inQuery = implode(',', array_fill(0, count($alts), '?'));
                    $stmtNames = $con->prepare("SELECT id, username FROM users WHERE id IN ($inQuery)");
                    $stmtNames->execute($alts);
                    $names = $stmtNames->fetchAll(PDO::FETCH_ASSOC);


                    $nameMap = [];
                    foreach ($names as $n) {
                        $nameMap[(int)$n['id']] = $n['username'];
                    }

                    usort($alts, function($a, $b) use ($altTimes) {
                        $ta = strtotime($altTimes[$a] ?? '1970-01-01');
                        $tb = strtotime($altTimes[$b] ?? '1970-01-01');
                        return $tb <=> $ta;
                    });

                    foreach ($alts as $altId) {
                        $results[] = [
                            'id' => $altId,
                            'username' => isset($nameMap[$altId]) ? $nameMap[$altId] : 'Unknown',
                            'last_seen_hash' => $altTimes[$altId] ?? null
                        ];
                    }
                }


                $stmtHashTimes = $con->prepare("SELECT MIN(created_at) AS first_seen, MAX(created_at) AS last_seen FROM ips WHERE ip_hash = :h");
                $hashTimes = [];
                foreach ($ipHashes as $h) {
                    $stmtHashTimes->execute([':h' => $h]);
                    $ht = $stmtHashTimes->fetch(PDO::FETCH_ASSOC);
                    $hashTimes[$h] = $ht;
                }
            }
        }
    } catch (Exception $e) {
        $message = "<span style='color:red;'>Error: " . htmlspecialchars($e->getMessage()) . "</span>";
    }
}
?>

<div class="admin-container" style="max-width:900px;">
    <a href="/admin/sitesettings.php" class="admin-btn gray" style="float:right;margin-top:8px;">← Back</a>
    <h2 class="admin-title">Alt Identifier</h2>

    <div class="admin-box" style="padding:18px;">
        <form method="POST" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;justify-content:center;">
            <input class="Text" type="number" name="id" placeholder="User ID" value="<?= $searchId ? (int)$searchId : '' ?>" style="padding:8px;width:220px;">
            <button class="admin-btn blue" type="submit">Identify Alts</button>
        </form>

        <div style="margin-top:12px; text-align:center;">
            <?= $message ?>
        </div>
    </div>

    <div class="admin-box" style="margin-top:18px;">
        <?php if ($searchId && isset($user)): ?>
            <h3 style="margin-bottom:10px;">Results for <strong><?=htmlspecialchars($user['username'])?></strong> (ID <?= (int)$user['id'] ?>)</h3>

            <div style="display:grid;grid-template-columns:1fr 1fr; gap:18px;">
                <div>
                    <h4>Possible Alts</h4>
                    <?php if (empty($results)): ?>
                        <p style="color:#ffcc00;">No alts found for this user.</p>
                    <?php else: ?>
                        <table class="admin-table" style="width:100%;">
                            <thead>
                                <tr><th>ID</th><th>Username</th><th>Last Seen (via hash)</th><th>Action</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($results as $r): ?>
                                    <tr>
                                        <td><?= (int)$r['id'] ?></td>
                                        <td><?= htmlspecialchars($r['username']) ?></td>
                                        <td><?= $r['last_seen_hash'] ? date("Y-m-d H:i", strtotime($r['last_seen_hash'])) : 'N/A' ?></td>
                                        <td><a class="admin-btn" href="/User.aspx?ID=<?= (int)$r['id'] ?>">View</a></td>
                                        <td><a class="admin-btn" href="ban.aspx?id=<?= (int)$r['id'] ?>">Ban</a></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>

                <div>
                    <h4>IP Hashes (associated)</h4>
                    <?php if (empty($ipHashes)): ?>
                        <p style="color:#999;">No IP hashes recorded.</p>
                    <?php else: ?>
                        <table class="admin-table" style="width:100%;">
                            <thead><tr><th>Hash</th><th>First Seen</th><th>Last Seen</th></tr></thead>
                            <tbody>
                                <?php foreach ($ipHashes as $h): $ht = $hashTimes[$h] ?? null; ?>
                                    <tr>
                                        <td style="word-break:break-all;font-family:monospace;"><?= htmlspecialchars($h) ?></td>
                                        <td><?= ($ht && $ht['first_seen']) ? date("Y-m-d H:i", strtotime($ht['first_seen'])) : 'N/A' ?></td>
                                        <td><?= ($ht && $ht['last_seen']) ? date("Y-m-d H:i", strtotime($ht['last_seen'])) : 'N/A' ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>

        <?php else: ?>
            <p style="color:#aaa; text-align:center;">Enter an ID to find accounts which share IP hashes (alts).</p>
        <?php endif; ?>
    </div>
</div>
