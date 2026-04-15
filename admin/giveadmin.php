<?php 
require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/header.php'); 

if (!isset($_USER) || ($_USER['user_admin'] !== 'Administrator' && $_USER['user_admin'] !== 'Moderator')) {
    die("No admin, NO PASS!");
}

$user = null;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $admintype = trim($_POST['admintype']);

    if ($username === "" || $admintype === "") {
        $message = "<p style='color:red;'>Please fill out all fields.</p>";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->execute([':username' => $username]);
        $targetUser = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$targetUser) {
            $message = "<p style='color:red;'>User <b>{$username}</b> not found.</p>";
        } else {
            $stmt = $conn->prepare("UPDATE users SET user_admin = :admintype WHERE username = :username");
            $stmt->execute([':admintype' => $admintype, ':username' => $username]);
            $message = "<p style='color:lime;'>User <b>{$username}</b> permissions updated to <b>{$admintype}</b>.</p>";
        }
    }
}
?>

<title><?=$sitename?> - Give Permissions</title>
<center>
<div class="admin-container">
    <a href="index.php" class="back-button">← Back</a>
    <h2 class="admin-title">Give Permissions</h2>

    <?= $message; ?>

    <form method="POST" style="margin-top:15px;">
        <label>Username:</label><br>
        <input type="text" name="username" value="<?= htmlspecialchars($user['username'] ?? '') ?>" required><br><br>

        <label>Admin Type:</label><br>
        <select name="admintype" required>
            <option value="None" <?= isset($user['user_admin']) && $user['user_admin'] === 'None' ? 'selected' : '' ?>>None</option>
            <option value="Moderator" <?= isset($user['user_admin']) && $user['user_admin'] === 'Moderator' ? 'selected' : '' ?>>Moderator</option>
            <option value="Administrator" <?= isset($user['user_admin']) && $user['user_admin'] === 'Administrator' ? 'selected' : '' ?>>Administrator</option>
        </select><br><br>

        <button type="submit">Apply Permissions</button>
    </form>
</div>
</center>

<?php require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/foot.php'); ?>
