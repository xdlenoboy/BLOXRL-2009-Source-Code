<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/header.php');

// only admin
if (!isset($_USER) || $_USER['user_admin'] !== "Administrator") {
    die("No admin, NO PASS!");
}

ini_set('display_errors', 1);
error_reporting(E_ALL);

$message = "";

if (isset($_POST['add_news'])) {
    $title = trim($_POST['title'] ?? '');
    $url   = trim($_POST['link'] ?? '');

    $countStmt = $con->query("SELECT COUNT(*) FROM news");
    $newsCount = $countStmt->fetchColumn();

    if ($newsCount >= 3) {
        $message = "<p style='color:red;'>You can only have 3 news items.</p>";
    } elseif ($title !== "" && $url !== "") {
        $stmt = $con->prepare(
            "INSERT INTO news (title, url) VALUES (:title, :url)"
        );
        $stmt->execute([
            ':title' => $title,
            ':url'   => $url
        ]);
        $message = "<p style='color:green;'>News added successfully!</p>";
    } else {
        $message = "<p style='color:red;'>Please fill all fields.</p>";
    }
}



if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $con->prepare("DELETE FROM news WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $message = "<p style='color:red;'>News deleted.</p>";
}

if (isset($_POST['update_news'])) {
    $id    = (int)$_POST['id'];
    $title = trim($_POST['title'] ?? '');
    $url   = trim($_POST['link'] ?? '');

    if ($title !== "" && $url !== "") {
        $stmt = $con->prepare(
            "UPDATE news SET title = :title, url = :url WHERE id = :id"
        );
        $stmt->execute([
            ':title' => $title,
            ':url'   => $url,
            ':id'    => $id
        ]);
        $message = "<p style='color:green;'>News updated!</p>";
    } else {
        $message = "<p style='color:red;'>Empty fields not allowed.</p>";
    }
}

$stmt = $con->prepare("SELECT * FROM news ORDER BY id DESC");
$stmt->execute();
$newsList = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<title><?=$sitename?> - Manage News</title>

<center>
<div class="admin-container">
    <a href="index.php" class="back-button">← Back</a>
    <h2 class="admin-title">Manage Site News</h2>
    <?=$message?>

    <div class="admin-box">
        <h3>Add New News</h3>
        <form method="POST">
            <input type="text" name="title" placeholder="News title" required><br><br>
            <input type="text" name="link" placeholder="News link (example: /Default.aspx)" required><br><br>
            <button type="submit" name="add_news" class="admin-btn blue">Add News</button>
        </form>
    </div>

    <h3>Existing News</h3>
    <div class="admin-box">
        <?php foreach ($newsList as $news): ?>
            <div class="news-item" style="border-bottom:1px solid #555; padding:10px;">
                <p>
                    <b><?=htmlspecialchars($news['title'])?></b>
                    → <a href="<?=htmlspecialchars($news['url'])?>">
                        <?=htmlspecialchars($news['url'])?>
                      </a>
                </p>

                <form method="POST">
                    <input type="hidden" name="id" value="<?=$news['id']?>">
                    <input type="text" name="title" value="<?=htmlspecialchars($news['title'])?>">
                    <input type="text" name="link" value="<?=htmlspecialchars($news['url'])?>">
                    <button type="submit" name="update_news" class="admin-btn green">Save</button>
                    <a href="?delete=<?=$news['id']?>" class="admin-btn red"
                       onclick="return confirm('Delete this news?')">Delete</a>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</center>

<?php require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/foot.php'); ?>
