<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/header.php');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (!isset($con)) {
    die("Error: No connection to database.");
}

// Check admin
if (!isset($_USER) || $_USER['user_admin'] !== "Administrator") {
    die("No admin, NO PASS!");
}

$message = "";
$user = null;

if (isset($_GET['id'])) {
    $stmt = $con->prepare("SELECT * FROM users WHERE id = :id");
    $stmt->execute([':id' => $_GET['id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        $message = "<p style='color:red;'>User not found with ID #{$_GET['id']}.</p>";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_POST["user_id"];
    $amount = (int)$_POST["count"];

    if ($user_id === "" || $amount <= 0) {
        $message = "<p style='color:red;'>Please enter a valid amount.</p>";
    } else {
        $stmt = $con->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute([':id' => $user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            $message = "<p style='color:red;'>User not found.</p>";
        } else {
            $stmt = $con->prepare("UPDATE users SET bux = bux + :amount WHERE id = :id");
            $stmt->execute([
                ':amount' => $amount,
                ':id' => $user['id']
            ]);

            $message = "<p style='color:lime;'>Gave <b>{$amount}</b> RLBux to <b>{$user['username']}</b></p>";
        }
    }
}
?>
<title><?=$sitename?> - Give <?=$bux?></title>
<center>
<div class="admin-container">
    <a href="giftcurrency.aspx" class="back-button">← Back</a>
    <h2 class="admin-title">Give <?=$bux?></h2>
    <?= $message; ?>

    <?php if ($user): ?>
        <form method="POST" style="margin-top:15px;">
            <input type="hidden" name="user_id" value="<?=$user['id']?>">

            <p>Giving RLBux to: <b style="color:lime;"><?=$user['username']?></b></p>

            <label>Amount:</label><br>
            <input type="number" name="count" min="1" placeholder="Enter amount" required><br><br>

            <button type="submit" class="admin-btn blue">Gift <?=$bux?></button>
        </form>
    <?php else: ?>
        <p style="color:orange;">Please specify a valid user with <b>?id=USERID</b> in the URL.</p>
    <?php endif; ?>
</div>
<center>
<?php require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/foot.php'); ?>
