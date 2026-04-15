<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/header.php');

if (!isset($_USER)) {
    die("You must be logged in to report.");
}

$reportedUser = null;

/* GET USER BY ID */
if (isset($_GET['id'])) {
    $uid = (int)$_GET['id'];

    $stmt = $con->prepare("SELECT id, username FROM users WHERE id = :id");
    $stmt->execute([':id' => $uid]);
    $reportedUser = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$reportedUser) {
        die("User not found.");
    }
} else {
    die("No user selected.");
}

$message = "";

if (isset($_POST['submit_report'])) {
    $reason = trim($_POST['reason'] ?? '');

    if ($reason !== "") {
        $stmt = $con->prepare("
            INSERT INTO reports (reporter_id, reported_user, reason)
            VALUES (:rid, :user, :reason)
        ");
        $stmt->execute([
            ':rid'    => $_USER['id'],
            ':user'   => $reportedUser['username'],
            ':reason' => $reason
        ]);

        $message = "<p style='color:green;'>Report sent successfully.</p>";
    } else {
        $message = "<p style='color:red;'>Please write a reason.</p>";
    }
}
?>

<title><?=$sitename?> - Report User</title>

<center>
<h2>Report User</h2>

<h3 style="color:#c33;">
    You are reporting: <b><?=htmlspecialchars($reportedUser['username'])?></b>
</h3>

<?=$message?>

<form method="POST">
    <textarea name="reason" rows="5" cols="40"
        placeholder="Explain what this user did..." required></textarea><br><br>
    <button type="submit" name="submit_report">Submit Report</button>
</form>

</center>

<?php require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/foot.php'); ?>
