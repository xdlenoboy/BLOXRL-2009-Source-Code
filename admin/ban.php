<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/maincore/header.php'); 

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (!isset($con)) {
    die("Error: No database connection.");
}

// admin shit
if (!isset($_USER) || ($_USER['user_admin'] !== 'Administrator' && $_USER['user_admin'] !== 'Moderator')) {
    die("Access denied.");
}

$message = "";
$user = null;

// chek shit id
if (isset($_GET['id'])) {
    $stmt = $con->prepare("SELECT * FROM users WHERE id = :id");
    $stmt->execute([':id' => $_GET['id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
      $message = "<p style='color:red;'>User not found with ID #" . htmlspecialchars($_GET['id']) . ".</p>";
    }
}

// fukk
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'])) {
    $user_id = (int)$_POST['user_id'];
    $bantype = $_POST['bantype'];
    $bannote = trim($_POST['bannote']);
    $bandate = date('Y-m-d H:i:s');

    $stmt = $con->prepare("UPDATE users SET bantype = :bantype, bandate = :bandate, bannote = :bannote WHERE id = :id");
    $stmt->execute([
        ':bantype' => $bantype,
        ':bandate' => $bandate,
        ':bannote' => $bannote,
        ':id' => $user_id
    ]);

   $message = "<p style='color:lime;'>User <b>" . htmlspecialchars($user['username']) . "</b> has been banned with type: <b>" . htmlspecialchars($bantype) . "</b>.</p>";


    $stmt = $con->prepare("SELECT * FROM users WHERE id = :id");
    $stmt->execute([':id' => $user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?=$sitename?> - Ban User</title>
</head>
<body>
<center>
    <div class="ban-container">
        <a href="index.aspx" class="back">← Back to Admin Panel</a>
        <h2>Ban User 🔨</h2>
        <div class="message"><?= $message; ?></div>

        <?php if ($user): ?>
            <form method="POST">
                <input type="hidden" name="user_id" value="<?=$user['id']?>">

                <label>Username:</label>
                <input type="text" value="<?=$user['username']?>" readonly class="readonly">

                <label>Ban Type:</label>
                <select name="bantype" required>
                    <option value="Ban">Permanent Ban</option>
                    <option value="1dayban">1 Day Ban</option>
                    <option value="3dayban">3 Day Ban</option>
                    <option value="7dayban">7 Day Ban</option>
                    <option value="14dayban">14 Day Ban</option>
                    <option value="Warning">Warning</option>
                    <option value="Reminder">Reminder</option>
                </select>

                <label>Ban Note:</label>
                <textarea name="bannote" rows="4" placeholder="Reason for ban (optional)..."></textarea>

                <center><button type="submit">BAN HAMMER</button></center>
            </form>
        <?php else: ?>
            <p style="color:#bbb;">No user selected.<br>Use <code>?id=USER_ID</code> in the URL.</p>
        <?php endif; ?>
    </div>
</center>
</body>
</html>

<?php require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/foot.php'); ?>
