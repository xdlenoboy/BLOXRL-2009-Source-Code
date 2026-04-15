<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/maincore/config.php';

/* ===== GET WEARING ITEMS ===== */
$stmt = $db->prepare("
    SELECT 
        w.itemid,
        c.id,
        c.name,
        c.type,
        c.thumbnail,
        c.filename,
        c.creator_id,
        c.creator_name
    FROM wearing w
    JOIN catalog c ON w.itemid = c.id
    WHERE w.userid = :uid
");
$stmt->execute([
    ':uid' => $_USER['id']
]);

$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<script>
function wearitem(id) {
    $.post("/Api/userthing/wearitem.php", { id: id })
    .done(function () {
        getwearing();
        rerender();
    })
    .fail(function () {
        alert("Failed to wear item");
    });
}

function removeitem(id) {
    $.post("/Api/userthing/removeitem.php", { id: id })
    .done(function () {
        getwearing();
        rerender();
    })
    .fail(function () {
        alert("Failed to remove item");
    });
}

function rerender() {
    $("#charimg").attr(
        "src",
        "/renders/render_<?=$_USER['id']?>.png?rand=" + Math.random()
    );
}
</script>

<div id="wearing" style="padding-left:13px;">

<?php if (empty($items)): ?>

    <center><br>You are not wearing any items.</center>

<?php else: ?>

<?php foreach ($items as $item): ?>

<?php
    /* ===== THUMB LOGIC ===== */
    if (!empty($item['thumbnail'])) {
        $thumb = $item['thumbnail'].'?r='.rand(1,999999);
    } else {
        $thumb = "/images/placeholder.png";
    }

    $width = in_array($item['type'], ['hat','shirt','pants','head']) ? 110 : 110;
?>

<div class="clothe" style="font-size:10.85px; display:inline-block; margin:5px; vertical-align:top;">
    <div class="imgc" style="cursor:pointer;">
        <img class="img" width="<?=$width?>" height="100" src="<?=$thumb?>">
        <div class="fixed">
            <a class="wear" href="javascript:void(0);" onclick="removeitem(<?=$item['id']?>);">
                [ remove ]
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
