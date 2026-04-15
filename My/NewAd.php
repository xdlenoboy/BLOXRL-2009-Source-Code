<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/maincore/header.php';


$itemId = (int)($_GET['targetId'] ?? 0);

$q = $db->prepare("SELECT * FROM catalog WHERE id = ?");
$q->execute([$itemId]);

if ($q->rowCount() < 1) {
    die("Item does not exist.");
}

$item = $q->fetch(PDO::FETCH_ASSOC);

if ($item['creator_id'] != $_USER['id']) {
    die("You don't own this item.");
}

if (!isset($_USER['id'])) {
    die("<center>You must be logged in to create advertisements.</center>");
}
?>

<div id="Body">
<form method="post" enctype="multipart/form-data" style="padding:25px;">
    <h2>Create Advertisement</h2>

    <p>
        Please, choose the <b>resolution</b> of your ad to advertise your item.
    </p>

    <p>
        <label for="titleol">Resolution of your ad</label><br>
        <strong>
                <a href="/My/Ad.aspx?targetId=<?=$itemId?>&type=normal" class="Button">728x90</a>
                    
                </a>
                <a href="/My/Ad3.aspx?targetId=<?=$itemId?>&type=normal" class="Button">300x250</a>
                    
                </a>
                <a href="/My/Ad2.aspx?targetId=<?=$itemId?>&type=normal" class="Button">160x600</a>
                    
                </a>
            </strong>

</form>
</div>
