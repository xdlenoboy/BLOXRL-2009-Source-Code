<?php
include("../../maincore/config.php");

$thingyType = $_POST['type'] ?? 1;
$uid = (int)($_POST['uid'] ?? 0);

if($thingyType == "1") { $type = "hat"; }
if($thingyType == "2") { $type = "tshirt"; $createtype = 0; }
if($thingyType == "5") { $type = "shirt"; $createtype = 1; }
if($thingyType == "6") { $type = "pants"; $createtype = 2; }
if($thingyType == "4") { $type = "decal"; $createtype = 3; }
if($thingyType == "7") { $type = "head"; }
if($thingyType == "8") { $type = "face"; }


$resultsPerPage = 15;
$page = isset($_POST['page']) ? (int)$_POST['page'] : 1;
$prev = $page - 1;
$next = $page + 1;
$firstResult = ($page-1) * $resultsPerPage;

$countQ = $db->prepare("SELECT * FROM owned_items WHERE ownerid=? AND type=?");
$countQ->execute([$uid, $type]);
$totalItems = $countQ->rowCount();
$totalPages = ceil($totalItems / $resultsPerPage);
?>

<font size="small">
<div style="margin:0 auto;width:100px;text-align:center">
  <a href="/Catalog.aspx">Shop</a>
  <?php if($_USER['id']==$uid && in_array($type, ["tshirt","shirt","pants","decal","audio"])): ?>
    &nbsp; <a href="/My/Upload.aspx?type=<?=$createtype;?>">Create</a>
  <?php endif; ?>
</div>
</font>

<?php if($totalPages>1): ?>
<div class="HeaderPager">
  <a href="#" onclick="getInventory(<?=$thingyType;?>, <?=$prev;?>, event)">
    <?php if($page>1): ?><span class="NavigationIndicators"><<</span> Previous<?php endif; ?>
  </a>
  <span>Page <?=$page;?> of <?=$totalPages;?></span>
  <a href="#" onclick="getInventory(<?=$thingyType;?>, <?=$next;?>, event)">
    <?php if($page<$totalPages): ?>Next <span class="NavigationIndicators">&gt;&gt;</span><?php endif; ?>
  </a>
</div>
<?php endif; ?>

<table cellspacing="0" border="0">
<tbody>
<?php
$huh = 0;
$itemsQ = $db->prepare("SELECT * FROM owned_items WHERE ownerid=? AND type=? ORDER BY id DESC LIMIT $firstResult,$resultsPerPage");
$itemsQ->execute([$uid, $type]);

foreach($itemsQ as $thingy):
    $huh++;

    $itemQ = $db->prepare("SELECT * FROM catalog WHERE id=?");
    $itemQ->execute([$thingy['itemid']]);
    $thumbzs = $itemQ->fetch(PDO::FETCH_ASSOC);

    $userQ = $db->prepare("SELECT * FROM users WHERE id=?");
    $userQ->execute([$thumbzs['creator_id']]);
    $woak = $userQ->fetch(PDO::FETCH_ASSOC);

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
</span></div>
            </div>
        </div>
    </td>";

    if($huh == 5){ echo "</tr><tr>"; $huh=0; }
endforeach;
?>
</tbody>
</table>

<?php if($totalPages>1): ?>
<div class="FooterPager">
  <a href="#" onclick="getInventory(<?=$thingyType;?>, <?=$prev;?>, event)">
    <?php if($page>1): ?><span class="NavigationIndicators"><<</span> Previous<?php endif; ?>
  </a>
  <span>Page <?=$page;?> of <?=$totalPages;?></span>
  <a href="#" onclick="getInventory(<?=$thingyType;?>, <?=$next;?>, event)">
    <?php if($page<$totalPages): ?>Next <span class="NavigationIndicators">&gt;&gt;</span><?php endif; ?>
  </a>
</div>
<?php endif; ?>

<?php if($totalPages==0): ?>
<p style='text-align:center'>This user has not bought any catalog items for this type</p>
<?php endif; ?>
