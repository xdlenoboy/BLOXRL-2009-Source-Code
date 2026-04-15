<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/maincore/config.php';

/* ===== PARAMS ===== */
$type = $_GET['wtype'] ?? 'hat';
$page = max(1, (int)($_GET['p'] ?? 1));

$perPage = 8;
$offset  = ($page - 1) * $perPage;

/* ===== COUNT ITEMS ===== */
$countStmt = $db->prepare("
    SELECT COUNT(*)
    FROM owned_items oi
    JOIN catalog c ON oi.itemid = c.id
    WHERE oi.ownerid = :uid AND c.type = :type
");
$countStmt->execute([
    ':uid'  => $_USER['id'],
    ':type' => $type
]);

$totalItems = (int)$countStmt->fetchColumn();
$totalPages = max(1, ceil($totalItems / $perPage));

$stmt = $db->prepare("
    SELECT
        c.id,
        c.name,
        c.type,
        c.thumbnail,
        c.creator_id,
        c.creator_name
    FROM owned_items oi
    JOIN catalog c ON oi.itemid = c.id
    WHERE oi.ownerid = :uid AND c.type = :type
    ORDER BY c.id DESC
    LIMIT :offset, :limit
");

$stmt->bindValue(':uid', $_USER['id'], PDO::PARAM_INT);
$stmt->bindValue(':type', $type, PDO::PARAM_STR);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->execute();

$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<script>
function wearitem(id) {
    $.post("/Api/userthing/wearitem.php", { id: id })
    .done(function () {
        getwearing();
        rerender();
    });
}

function removeitem(id) {
    $.post("/Api/userthing/removeitem.php", { id: id })
    .done(function () {
        getwearing();
        rerender();
    });
}

function loadContent(type, page) {
    $.get("/Api/userthing/getwardrobe.php", {
        wtype: type,
        p: page
    }, function (html) {
        $("#wardrobe-container").html(html);
    });
}
</script>

<!-- ===== WARDROBE ===== -->
<div id="wardrobe-container">

<div id="wardrobe" style="padding-left:13px;">

<?php if (empty($items)): ?>

    <center>No items in this category.</center>

<?php else: ?>

<?php foreach ($items as $item): ?>

<?php
$thumb = !empty($item['thumbnail'])
    ? $item['thumbnail'].'?r='.rand(1,999999)
    : '/images/placeholder.png';
?>

<div class="clothe" style="font-size:10.85px; display:inline-block; margin:5px; vertical-align:top;">
    <div class="imgc">
        <img class="img" width="110" height="110" src="<?=$thumb?>">
        <div class="fixed">
            <a class="wear" href="javascript:void(0);" onclick="wearitem(<?=$item['id']?>);">
                [ wear ]
            </a>
        </div>
    </div>

    <a class="name" href="/Item.aspx?ID=<?=$item['id']?>">
        <?=htmlspecialchars($item['name'])?>
    </a><br>

    Type: <?=ucfirst($item['type'])?><br>

    Creator:
    <a href="/User.aspx?ID=<?=$item['creator_id']?>">
        <?=htmlspecialchars($item['creator_name'])?>
    </a>
</div>

<?php endforeach; ?>
<?php endif; ?>

<div style="clear:both;"></div>
</div>
<div class="FooterPager">
    <a href="javascript:void(0);" <?= $page > 1 ? "onclick=\"loadContent('$type',1)\"" : "style='color:gray'" ?>>First</a>
    <a href="javascript:void(0);" <?= $page > 1 ? "onclick=\"loadContent('$type',".($page-1).")\"" : "style='color:gray'" ?>>Previous</a>
    <span><?=$page?></span>
    <a href="javascript:void(0);" <?= $page < $totalPages ? "onclick=\"loadContent('$type',".($page+1).")\"" : "style='color:gray'" ?>>Next</a>
    <a href="javascript:void(0);" <?= $page < $totalPages ? "onclick=\"loadContent('$type',$totalPages)\"" : "style='color:gray'" ?>>Last</a>
</div>

</div>
