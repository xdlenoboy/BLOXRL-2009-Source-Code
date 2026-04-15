<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/header.php'); 

if ($_USER['user_admin'] !== "Administrator") {
    header("Location: /");
    exit;
}

if (isset($_GET['accept'])) {
    try {
        $id = (int)$_GET['accept'];

        $query = "UPDATE catalog SET status = 'Accepted' WHERE id = :id";
        $statement = $db->prepare($query);
        $statement->bindParam(':id', $id, PDO::PARAM_INT);
        $statement->execute();

        $searchforowner = $db->prepare("SELECT * FROM catalog WHERE id=:id");
        $searchforowner->execute([':id' => $id]);
        $item = $searchforowner->fetch(PDO::FETCH_ASSOC);

        $query2 = "INSERT INTO owned_items (id, ownerid, itemid, type) VALUES (NULL, ?, ?, ?)";
        $statement2 = $db->prepare($query2);
        $statement2->execute([$item['creatorid'], $id, $item['type']]);

        header("Location: /api/RenderItems?id=" . $id);
        exit;
    } catch (PDOException $e) {
        echo "<div class='error'>Error: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
}

elseif (isset($_GET['deny'])) {
    try {
        $id = (int)$_GET['deny'];
        $query = "UPDATE catalog SET status = 'Declined' WHERE id = :id";
        $statement = $db->prepare($query);
        $statement->bindParam(':id', $id, PDO::PARAM_INT);
        $statement->execute();
    } catch (PDOException $e) {
        echo "<div class='error'>Error: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
}
?>

<title><?=$sitename?> | Accept Items</title>
<style>
#ItemContainer {
    width: 640px;
    margin: 20px auto;
    background-color: #eee;
    border: 1px solid #555;
    padding: 15px;
    color: #333;
    font-family: Comic Sans Ms, Comic Sans Ms;
}

#ItemContainer h2 {
    text-align: center;
    color: #222;
    border-bottom: 1px solid #aaa;
    padding-bottom: 6px;
    margin-bottom: 15px;
}

.ItemBox {
    background-color: #fff;
    border: 1px solid #aaa;
    margin-bottom: 15px;
    padding: 10px;
    display: flex;
    align-items: center;
    justify-content: flex-start;
}

.ItemBox img {
    border: 1px solid #555;
    width: 80px;
    height: 80px;
    margin-right: 15px;
}

.ItemInfo {
    flex-grow: 1;
}

.ItemInfo strong {
    font-size: 14px;
}

.ItemActions a {
    text-decoration: none;
    font-weight: bold;
    margin: 0 5px;
    padding: 5px 10px;
    border-radius: 4px;
    border: 1px solid #444;
}

.AcceptBtn {
    background-color: #4CAF50;
    color: white;
    border-color: #388E3C;
}

.AcceptBtn:hover {
    background-color: #45A049;
}

.DenyBtn {
    background-color: #f44336;
    color: white;
    border-color: #b71c1c;
}

.DenyBtn:hover {
    background-color: #d32f2f;
}

.pagination {
    text-align: center;
    margin-top: 15px;
}

.pagination a {
    color: #444;
    text-decoration: none;
    margin: 0 4px;
    padding: 3px 7px;
    border: 1px solid #aaa;
    background-color: #fff;
}

.pagination a:hover {
    background-color: #ccc;
}
</style>

<div id="ItemContainer">
    <h2>Accept or Deny Uploaded Items</h2>
    <div id="Item">

<?php
$recordsPerPage = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $recordsPerPage;

try {
    $query = "SELECT * FROM catalog WHERE status = 'Pending' ORDER BY id DESC LIMIT :offset, :recordsPerPage";
    $statement = $db->prepare($query);
    $statement->bindParam(':offset', $offset, PDO::PARAM_INT);
    $statement->bindParam(':recordsPerPage', $recordsPerPage, PDO::PARAM_INT);
    $statement->execute();

    $result = $statement->fetchAll(PDO::FETCH_ASSOC);

    if ($result) {
        foreach ($result as $row) {
?>
        <div class="ItemBox">
            <img src="<?=htmlspecialchars($row['filename']);?>" alt="Item Image">
            <div class="ItemInfo">
                <strong><?=htmlspecialchars($row['name']);?></strong><br>
                <small>Price:</small> <?=number_format($row['price']);?> <?=ucfirst($row['buywith']);?><br>
                <small>Creator ID:</small> <?=htmlspecialchars($row['creatorid']);?>
            </div>
            <div class="ItemActions">
                <a href="?accept=<?=$row['id'];?>" class="AcceptBtn">Accept</a>
                <a href="?deny=<?=$row['id'];?>" class="DenyBtn">Deny</a>
            </div>
        </div>
<?php
        }
    } else {
        echo "<center><p>No pending items to review.</p></center>";
    }

    // Paginación
    $query = "SELECT COUNT(*) as total FROM catalog WHERE status = 'Pending'";
    $totalRecords = $db->query($query)->fetchColumn();
    $totalPages = ceil($totalRecords / $recordsPerPage);

    if ($totalPages > 1) {
        echo "<div class='pagination'>";
        echo "Pages: ";
        for ($i = 1; $i <= $totalPages; $i++) {
            echo "<a href='?page=$i'>$i</a> ";
        }
        echo "</div>";
    }

} catch (PDOException $e) {
    echo "<div class='error'>Error: " . htmlspecialchars($e->getMessage()) . "</div>";
}
?>

    </div>
</div>

<?php require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/footer.php'); ?>
