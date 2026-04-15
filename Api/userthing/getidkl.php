<?php
include $_SERVER["DOCUMENT_ROOT"].'/maincore/config.php';

$querytype = isset($_GET["wtype"]) ? htmlspecialchars($_GET["wtype"]) : 'shirt';

$allowedTypes = ['shirt','pants','hat','face','tshirt','head'];
if (!in_array($querytype, $allowedTypes)) {
    die("Invalid type.");
}

$id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);

$a = $db->prepare("SELECT * FROM users WHERE id=?");
$a->execute([$id]);
if ($a->rowCount() < 1) {
    die("Failed to get favourites.");
}
$stmt = $db->prepare("SELECT * FROM favorites WHERE userid = ? AND type = ?");
$stmt->execute([$id, $querytype]);

if ($stmt->rowCount() < 1) {
    die("This user has no favorites for this type");
}

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

    $stmt2 = $db->prepare("SELECT * FROM catalog WHERE id = :itemid");
    $stmt2->execute([':itemid' => $row['itemid']]);
    $item = $stmt2->fetch(PDO::FETCH_ASSOC);

    if (!$item) continue;

    $thumburl = $item['thumbnail'];

    $stmt3 = $db->prepare("SELECT * FROM users WHERE id = :creator_id");
    $stmt3->execute([':creator_id' => $item['creator_id']]);
    $user = $stmt3->fetch(PDO::FETCH_ASSOC);

    $name = htmlspecialchars($item['name']);
    $creator = htmlspecialchars($user['username']);

    // Tipo visual
    $itemtype = "Unknown";
    if ($item['type'] == "hat")    $itemtype = "Hat";
    if ($item['type'] == "pants")  $itemtype = "Pants";
    if ($item['type'] == "shirt")  $itemtype = "Shirt";
    if ($item['type'] == "face")   $itemtype = "Face";
    if ($item['type'] == "tshirt") $itemtype = "T-Shirt";
    if ($item['type'] == "head")   $itemtype = "Head";

    // Ancho de thumbnail
    if ($item['type'] == "hat" || $item['type'] == "head" || $item['type'] == "shirt" || $item['type'] == "pants") {
        $alawidth = "90";
    } else {
        $alawidth = "100";
    }

    // Mostrar ítem
    if ($item['type'] !== "tshirt") {

        echo "
        <div class='Asset' style='font-size:10.85px; display:inline-block; margin:5px; vertical-align:top;'>
            <div class='AssetThumbnail' style='cursor:pointer;'>
                <img class='img' width='".$alawidth."' height='110' src='".$thumburl."'>
            </div>
            <a class='name' href='/Item.aspx?ID=".$item["id"]."'>".filterText($name)."</a><br>
            <div class='AssetCreator'><span class='Label'>Creator:</span>
                <span class='Detail'><a href='/User.aspx?ID=".$item['creatorid']."'>".$creator."</a></span>
            </div>
        </div>";

    } else {

        // TSHIRT especial
        echo "
        <div class='Asset' style='font-size:10.85px; display:inline-block; margin:5px; vertical-align:top;'>
            <div class='AssetThumbnail'>
                <a href='/Item.aspx?ID=".$item["id"]."' style='display:inline-block; cursor:pointer; background-image:url(/images/tshirt.png); background-size:110px 120px; height:120px; width:110px;'>
                    <img src='".$thumburl."' width='120' height='120' style='height:60px; width:60px; margin-top:27px;'>
                </a>
            </div>
            <a class='name' href='/Item.aspx?ID=".$item["id"]."'>".filterText($name)."</a><br>
            <div class='AssetCreator'><span class='Label'>Creator:</span>
                <span class='Detail'><a href='/User.aspx?ID=".$item['creatorid']."'>".$creator."</a></span>
            </div>
        </div>";
    }
}

$stmt4 = $db->prepare("SELECT * FROM owneditems WHERE ownerid = :ownerid AND type = :querytype");
$stmt4->execute([':ownerid' => $id, ':querytype' => $querytype]);

?>

<?php
if (is_null($querytype)) {
    echo "
    <tr>
        <td class='tablebody'>
            <div id='wardrobe' style='padding-left:13px;'>Please select a category.</div>
            <div style='clear:both;'></div>
        </td>
    </tr>";
}
?>

</div>
<div style='clear:both;'></div>
