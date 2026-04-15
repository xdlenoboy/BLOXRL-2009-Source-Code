<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/maincore/header.php';
error_reporting(E_ALL);
ini_set("display_errors", 1);
$type     = $_GET['type']     ?? 'hat';
$currency = $_GET['currency'] ?? 'all';
$page     = max(1, (int)($_GET['page'] ?? 1));
$limit    = 20;
$offset   = ($page - 1) * $limit;
$sort = $_GET['sort'] ?? 'featured';

$sql = "
SELECT catalog.*, COUNT(favorites.itemid) AS fav_count
FROM catalog
LEFT JOIN favorites ON favorites.itemid = catalog.id
WHERE catalog.type = :type
";

if ($currency === 'bux') {
    $sql .= " AND currency IN ('bux','both')";
} elseif ($currency === 'tix') {
    $sql .= " AND currency IN ('tix','both')";
} elseif ($currency === 'free') {
    $sql .= " AND currency = 'free'";
}

if ($sort === 'featured') {
    $sql .= " GROUP BY catalog.id ORDER BY fav_count DESC";
}
elseif ($sort === 'forsale') {
    $sql .= " AND catalog.currency != 'free' GROUP BY catalog.id ORDER BY catalog.id DESC";
}
elseif ($sort === 'updated') {
    $sql .= " GROUP BY catalog.id ORDER BY catalog.last_modified DESC";
}


$sql .= " LIMIT :limit OFFSET :offset";

$stmt = $db->prepare($sql);
$stmt->bindValue(':type', $type);
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<style>
    .Selected {
    font-weight: bold;
}
.TShirtTemplate {
    background-image: url('/images/tshirt.png');
    background-repeat: no-repeat;
    background-position: center;
    background-size: contain;
}
</style>
<title><?=$sitename2?> - Catalog</title>
<div id="CatalogContainer" style="margin-top: 5px">

    <div id="SearchBar" class="SearchBar">
        <span class="SearchBox">
            <input maxlength="100" class="TextBox" type="text">
        </span>
        <span class="SearchButton">
            <input value="Search" type="submit">
        </span>
    </div>

    <div class="DisplayFilters">
        <h2>Catalog</h2>
        <div id="BrowseMode">
           <h4><a id="" href="" target="_blank">Buy <?=$sitename?> Stuff!</a></h4>
      <h4><a id="ctl00_cphRoblox_rbxCatalog_CurrencyPurchaseHyperLink" href="Upgrades/Rlbux.aspx">Buy <?=$bux?>!</a></h4>
      <h4><a id="ctl00_cphRoblox_rbxCatalog_CurrencyExchangeHyperLink" href="My/TradeCurrency.aspx">Trade Currency!</a></h4>
            <h4>Browse</h4>
            <ul>
<li>
<?php if ($sort === 'featured'): ?>
    <img class="GamesBullet" src="/images/games_bullet.png">
<?php endif; ?>
<a class="<?= $sort === 'featured' ? 'Selected' : '' ?>" 
   href="Catalog.aspx?type=<?=$type?>&currency=<?=$currency?>&sort=featured">
   Featured
</a>
</li>

<li>
<?php if ($sort === 'forsale'): ?>
    <img class="GamesBullet" src="/images/games_bullet.png">
<?php endif; ?>
<a class="<?= $sort === 'forsale' ? 'Selected' : '' ?>" 
   href="Catalog.aspx?type=<?=$type?>&currency=<?=$currency?>&sort=forsale">
   For Sale
</a>
</li>

<li>
<?php if ($sort === 'updated'): ?>
    <img class="GamesBullet" src="/images/games_bullet.png">
<?php endif; ?>
<a class="<?= $sort === 'updated' ? 'Selected' : '' ?>" 
   href="Catalog.aspx?type=<?=$type?>&currency=<?=$currency?>&sort=updated">
   Recently Updated
</a>
</li>
            </ul>
        </div>
        <div id="Category">
            <h4>Category</h4>
            <ul>
                <li>
                    <?php if ($type === 'head'): ?>
                        <img class="GamesBullet" src="/images/games_bullet.png">
                    <?php endif; ?>
                    <a class="<?= $type === 'head' ? 'Selected' : '' ?>" href="Catalog.aspx?type=head">Heads</a>
                </li>
                <li>
                    <?php if ($type === 'face'): ?>
                        <img class="GamesBullet" src="/images/games_bullet.png">
                    <?php endif; ?>
                    <a class="<?= $type === 'face' ? 'Selected' : '' ?>" href="Catalog.aspx?type=face">Faces</a>
                </li>
               <li>
    <?php if ($type === 'hat'): ?>
        <img class="GamesBullet" src="/images/games_bullet.png">
    <?php endif; ?>
    <a class="<?= $type === 'hat' ? 'Selected' : '' ?>" href="Catalog.aspx?type=hat">Hats</a>
</li>
<li>
            <?php if ($type === 'tshirt'): ?>
                <img class="GamesBullet" src="/images/games_bullet.png">
            <?php endif; ?>
            <a class="<?= $type === 'tshirt' ? 'Selected' : '' ?>" href="Catalog.aspx?type=tshirt">T-Shirts</a>
        </li>


                <li>
                    <?php if ($type === 'shirt'): ?>
                        <img class="GamesBullet" src="/images/games_bullet.png">
                    <?php endif; ?>
                    <a class="<?= $type === 'shirt' ? 'Selected' : '' ?>" href="Catalog.aspx?type=shirt">Shirts</a>
                </li>

                <li>
                    <?php if ($type === 'pants'): ?>
                        <img class="GamesBullet" src="/images/games_bullet.png">
                    <?php endif; ?>
                    <a class="<?= $type === 'pants' ? 'Selected' : '' ?>" href="Catalog.aspx?type=pants">Pants</a>
                </li>

            </ul>
        </div>
        <div id="CurrencyType">
            <h4>Currency</h4>
            <ul>
                <li>
    <?php if ($currency === 'all'): ?>
        <img class="GamesBullet" src="/images/games_bullet.png">
    <?php endif; ?>
    <a class="<?= $currency === 'all' ? 'Selected' : '' ?>" href="Catalog.aspx?type=<?=$type?>&currency=all">All</a>
</li>

<li>
    <?php if ($currency === 'bux'): ?>
        <img class="GamesBullet" src="/images/games_bullet.png">
    <?php endif; ?>
    <a class="<?= $currency === 'bux' ? 'Selected' : '' ?>" href="Catalog.aspx?type=<?=$type?>&currency=bux"><?=$bux?></a>
</li>

<li>
    <?php if ($currency === 'tix'): ?>
        <img class="GamesBullet" src="/images/games_bullet.png">
    <?php endif; ?>
    <a class="<?= $currency === 'tix' ? 'Selected' : '' ?>" href="Catalog.aspx?type=<?=$type?>&currency=tix">Tix</a>
</li>

<li>
    <?php if ($currency === 'free'): ?>
        <img class="GamesBullet" src="/images/games_bullet.png">
    <?php endif; ?>
    <a class="<?= $currency === 'free' ? 'Selected' : '' ?>" href="Catalog.aspx?type=<?=$type?>&currency=free">Free</a>
</li>
            </ul>
        </div>
    </div>

  <div class="Assets">
<span id="ctl00_cphRoblox_rbxCatalog_AssetsDisplaySetLabel" class="AssetsDisplaySet"><?= ucfirst($sort) ?> items All time</span>
	    <div id="ctl00_cphRoblox_rbxCatalog_HeaderPagerPanel" class="HeaderPager">
            <span class="PagerText">Page <?= $page ?></span>
            <?php if ($page > 1): ?>
                <a class="PagerLink" href="Catalog.aspx?type=<?= $type ?>&currency=<?= $currency ?>&page=<?= $page - 1 ?>">Previous</a>
            <?php endif; ?>
            <a class="PagerLink" href="Catalog.aspx?type=<?= $type ?>&currency=<?= $currency ?>&page=<?= $page + 1 ?>">Next</a>
        </div>
<?php if (!$items): ?>
    <p>No items found.</p>
<?php endif; ?>

<?php foreach ($items as $item): 
    $itemId = $item['id'];
    $itemName = $item['name'];
    $itemCreatorId = $item['creator_id'];
    $itemCreatorName = $item['creator_name'];
    $itemLastModified = $item['last_modified'];
    $itemCurrency = $item['currency'];
     $status   = $item['status'];
    $itemPrice = ($itemCurrency == 'tix') ? $item['price_tix'] : $item['price_bux'];
$imgStyle = "";
    $thumbImg = $item['thumbnail'];
    if ($status === 'pending') {
    $thumbImg = '/images/reviewpending.png';
} elseif ($status === 'declined') {
    $thumbImg = '/images/unnaproved.png';
}
    $imgWidth = 120;
    $imgHeight = 120;
    if ($type === 'tshirt') {
    $imgWidth  = 80;
    $imgHeight = 80;
    $imgStyle = "height: 70px; width: 70px; margin-top: 27px;";

}
?>
    <div class="Asset" style="display:inline-block; padding:7px; cursor:pointer;">
        <div class="AssetThumbnail <?= $type === 'tshirt' ? 'TShirtTemplate' : '' ?>"
     style="text-align:center; border:1.5px solid black; padding:2px;">
            <img src="<?= $thumbImg ?>?rand=<?php echo random_int(1,999999999999999999); ?>"href="/Item.aspx?ID=<?= $itemId ?>"
                 width="<?= $imgWidth ?>"
                 height="<?= $imgHeight ?>"
                 border="0"
                 alt="<?= htmlspecialchars($itemName) ?>"
                 style="<?= $imgStyle ?>"
                
            />
        </div>

        <div class="AssetDetails" style="margin-top:4px; width:120px;">
            <strong>
                <a href="/Item.aspx?ID=<?= $itemId ?>">
                    <?= htmlspecialchars($itemName) ?>
                </a>
            </strong>

            <div class="AssetLastUpdate">
                <span class="Label">Updated:</span>
                <span class="Detail"><?= date("M d, Y", strtotime($item['last_modified'])) ?></span>
            </div>

            <div class="AssetCreator">
                <span class="Label">Creator:</span>
                <span class="Detail">
                    <a href="/User.aspx?ID=<?= $itemCreatorId ?>"><?= htmlspecialchars($itemCreatorName) ?></a>
                </span>
            </div>

            <div class="AssetsSold">
                                    <?php 
                    $stmt2 = $db->prepare("SELECT * FROM owned_items WHERE itemid=:itemid");
                    $stmt2->bindValue(':itemid', $itemId, PDO::PARAM_STR);
                    $stmt2->execute();
                    $own = $stmt2->rowCount();
                    
                    ?>
                <span class="Label">Number Sold:</span> 
                <span class="Detail"><?= $own ?></span>
            </div>
<?php $whattje = $db->prepare("SELECT * FROM favorites WHERE userid=? AND itemid=?");
$whattje->execute([$_USER['id'], $itemId]);
$favortie = $whattje->rowCount();
?>
            <div class="AssetFavorites">
                <span class="Label">Favorited:</span> 
                <span class="Detail"><?= $favortie ?> times</span>
            </div>

            <div class="AssetPrice" style="margin-top:4px;">
                <?php if ($itemCurrency == 'tix'): ?>
                    <span class="PriceInTickets">Tx: <?= htmlspecialchars($itemPrice) ?></span>
                <?php elseif ($itemCurrency == 'bux'): ?>
                    <span style="<?= $buxcolo ?>" class="PriceInRobux"><?= $buxalt ?>: <?= htmlspecialchars($itemPrice) ?></span>
                    <?php elseif ($itemCurrency == 'free'): ?>
                        <span class="PriceInRobux"></span>
                        <?php elseif ($itemCurrency == 'both'): ?>
                        <span style="<?= $buxcolo ?>" class="PriceInRobux"><?= $buxalt ?>: <?= htmlspecialchars($itemPrice) ?></span> <div>
                         <span class="PriceInTickets">Tx: <?= htmlspecialchars($itemPrice) ?></span>
                        </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endforeach; ?>

</div>
	<?php
require_once($_SERVER["DOCUMENT_ROOT"]."/maincore/foot.php");
?>