<?php
include("../../maincore/config.php");
session_start();

// Cargar info del usuario logueado en $_USER si no existe
if(!isset($_USER) && isset($_SESSION['user_id'])){
    $userQ = $db->prepare("SELECT * FROM users WHERE id=?");
    $userQ->execute([$_SESSION['user_id']]);
    $_USER = $userQ->fetch(PDO::FETCH_ASSOC);
}

// Obtener tipo y uid de POST, con valores por defecto
$thingyType = $_POST['type'] ?? 1;
$uid = (int)($_POST['uid'] ?? 0);

// Mapear tipo de item
$typeMap = [
    1 => "hat",
    2 => "tshirt",
    5 => "shirt",
    6 => "pants",
    4 => "decal",
    7 => "head",
    8 => "face"
];
$type = $typeMap[$thingyType] ?? "hat";

// Para algunos tipos, necesitamos createtype
$createMap = [2 => 0, 5 => 1, 6 => 2, 4 => 3];
$createtype = $createMap[$thingyType] ?? null;

// Paginación
$resultsPerPage = 15;
$page = isset($_POST['page']) ? (int)$_POST['page'] : 1;
$prev = max($page - 1, 1);
$next = $page + 1;
$firstResult = ($page-1) * $resultsPerPage;

// Contar total de items
$countQ = $db->prepare("SELECT * FROM owned_items WHERE ownerid=? AND type=?");
$countQ->execute([$uid, $type]);
$totalItems = $countQ->rowCount();
$totalPages = max(ceil($totalItems / $resultsPerPage), 1);
?>

<!-- Enlaces de Shop / Create -->
<font size="small">
<div style="margin:0 auto;width:100px;text-align:center">
  <a href="/Catalog.aspx">Shop</a>
  <?php if(isset($_USER['id']) && $_USER['id'] == $uid && in_array($type, ["tshirt","shirt","pants","decal","audio"])): ?>
    &nbsp; <a href="/My/Upload.aspx?type=<?= $createtype; ?>">Create</a>
  <?php endif; ?>
</div>
</font>

<?php if($totalPages > 1): ?>
<div class="HeaderPager">
  <a href="#" onclick="getInventory(<?= $thingyType; ?>, <?= $prev; ?>, event)">
    <?php if($page > 1): ?><span class="NavigationIndicators"><<</span> Previous<?php endif; ?>
  </a>
  <span>Page <?= $page; ?> of <?= $totalPages; ?></span>
  <a href="#" onclick="getInventory(<?= $thingyType; ?>, <?= $next; ?>, event)">
    <?php if($page < $totalPages): ?>Next <span class="NavigationIndicators">&gt;&gt;</span><?php endif; ?>
  </a>
</div>
<?php endif; ?>

<!-- Tabla de items -->
<table cellspacing="0" border="0">
<tbody>
<?php
$huh = 0;
$itemsQ = $db->prepare("SELECT * FROM owned_items WHERE ownerid=? AND type=? ORDER BY id DESC LIMIT $firstResult,$resultsPerPage");
$itemsQ->execute([$uid, $type]);

foreach($itemsQ as $thingy):
    $huh++;

    // Obtener info del item del catalog
    $itemQ = $db->prepare("SELECT * FROM catalog WHERE id=?");
    $itemQ->execute([$thingy['itemid']]);
    $thumbzs = $itemQ->fetch(PDO::FETCH_ASSOC);

    // Obtener info del creador
    $userQ = $db->prepare("SELECT * FROM users WHERE id=?");
    $userQ->execute([$thumbzs['creator_id']]);
    $woak = $userQ->fetch(PDO::FETCH_ASSOC);

    // Configurar tamaño de imagen según tipo
    $width = in_array($thumbzs['type'], ["hat","head","shirt","pants"]) ? 105 : 100;
    $catp = 'style="display:inline-block;cursor:pointer;"';
    $pepe = '';
    $thumburl = $thumbzs["thumbnail"];

    if($type === "tshirt"){
        $catp = "style='display:inline-block;cursor:pointer;background-image:url(/images/tshirt.png);background-size:110px 120px;height:120px;width:110px;'";
        $pepe = "style='height:60px;width:60px;margin-top:27px;'";
    } elseif($type === "face") {
        $pepe = "style='height:110px;width:110px;margin-top:0px;'";
    }

    $name = htmlspecialchars($thumbzs['name']);
    $creator = htmlspecialchars($woak['username']);
    $creatorid = htmlspecialchars($woak['id']);
    $price = htmlspecialchars($thumbzs['price']);

    if($thumbzs['price'] > 0){
        $cssprice = $thumbzs['price']=="tix" ? "PriceInTickets" : "PriceInRobux";
        $pricename = $thumbzs['price']=="tix" ? "Tx" : "R$";
    } else {
        $cssprice = "PriceInTickets\" style='color:blue;'";
        $pricename = "Free";
    }

    echo "<td class='Asset' valign='top'>
        <div style='padding:5px'>
            <div class='AssetThumbnail'>
                <a title='$name' href='/Item.aspx?ID={$thumbzs['id']}' $catp>
                    <img width={$width}px src='$thumburl' border='0' alt='$name' $pepe>
                </a>
            </div>
            <div class='AssetDetails'>
                <div class='AssetName'><a href='/Item.aspx?ID={$thumbzs['id']}'>$name</a></div>
                <div class='AssetCreator'><span class='Label'>Creator:</span> <span class='Detail'><a href='/User.aspx?ID=$creatorid'>$creator</a></span></div>
                <div class='AssetPrice'><span class='$cssprice'>$pricename";
    if($pricename !== "Free") echo ": $price";
    echo "</span></div>
            </div>
        </div>
    </td>";

    if($huh == 5){ echo "</tr><tr>"; $huh=0; }
endforeach;
?>
</tbody>
</table>

<?php if($totalPages > 1): ?>
<div class="FooterPager">
  <a href="#" onclick="getInventory(<?= $thingyType; ?>, <?= $prev; ?>, event)">
    <?php if($page > 1): ?><span class="NavigationIndicators"><<</span> Previous<?php endif; ?>
  </a>
  <span>Page <?= $page; ?> of <?= $totalPages; ?></span>
  <a href="#" onclick="getInventory(<?= $thingyType; ?>, <?= $next; ?>, event)">
    <?php if($page < $totalPages): ?>Next <span class="NavigationIndicators">&gt;&gt;</span><?php endif; ?>
  </a>
</div>
<?php endif; ?>

<?php if($totalItems == 0): ?>
<p style='text-align:center'>You isnt bought any items from the catalog</p>
<?php endif; ?>
