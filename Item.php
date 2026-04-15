<?php
include 'maincore/header.php';
error_reporting(E_ALL);
ini_set("display_errors", 1);

if (!isset($_GET["ID"]) || !is_numeric($_GET["ID"])) {
    die("Invalid ID.");
}
$id = filter_var($_GET["ID"], FILTER_SANITIZE_NUMBER_INT);

$sql = "SELECT * FROM catalog WHERE id = :id LIMIT 1;";
$stmt = $db->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$result = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$result) {
    die("Item not found.");
}
if (!isset($_USER['id'])) {
    die("<center>You must be logged in to buy items</center>");
}

 $numbersq = $db->prepare("SELECT * FROM comments WHERE assetid = :id");
    $numbersq->bindValue(':id', $id, PDO::PARAM_INT);
    $numbersq->execute();
    $numbers = $numbersq->rowCount();

$typeNames = ["hat" => "Hat", "shirt" => "Shirt", "pants" => "Pants", "tshirt" => "T-Shirt", "face" => "Face"];
$type = isset($typeNames[$result['type']]) ? $typeNames[$result['type']] : ucfirst($result['type']);

$itemImage = ($result['status'] === "accepted") ? $result['thumbnail'] : "/images/reviewpending.png";

$creator_id = $result['creator_id'] ?? 0;
$creator_name = $result['creator_name'] ?? "Unknown";
$creatorq = $db->prepare("SELECT id, username FROM users WHERE id=:creatorid LIMIT 1");
$creatorq->bindValue(':creatorid', $creator_id, PDO::PARAM_INT);
$creatorq->execute();
$creator = $creatorq->fetch(PDO::FETCH_ASSOC);
if (!$creator) $creator = ['id' => $creator_id, 'username' => $creator_name];

$owneditemsq = $db->prepare("SELECT * FROM owned_items WHERE itemid=:itemid AND ownerid=:ownerid LIMIT 1");
$owneditemsq->bindValue(':itemid', $result['id'], PDO::PARAM_INT);
$owneditemsq->bindValue(':ownerid', $_USER['id'], PDO::PARAM_INT);
$owneditemsq->execute();
$owned = $owneditemsq->fetch(PDO::FETCH_ASSOC) ? 'yes' : 'no';
$userBux = (int)$_USER['bux'];
$userTix = (int)$_USER['tix'];
$whattje = $db->prepare("SELECT * FROM favorites WHERE userid=? AND itemid=?");
$whattje->execute([$_USER['id'], $result['id']]);
$favortie = $whattje->rowCount();


$lolo = ($result['type'] == "tshirt") ? "250" : "120";
$name = $result['name']

?>
<title><?= htmlspecialchars($result['name']) ?> - <?= $sitename ?> <?= $type ?></title>
<style>
#AdsPane { float: right; width: 160px; margin-left: 10px; }
#PageContent { width: 920px; margin: 0 auto; }
#ItemContainer { background-color: #eee; border: solid 1px #555; color: #555; margin: 0 auto; width: 728px; float: left; }
#Actions { background-color: #fff; border: dashed 1px #555; clear: left; float: left; padding: 5px; text-align: center; min-width: 0; }
.AssetPrice span { font-weight: bold; }
.MediumButton { background-color: #F5CD2F; border: 1px solid #000; cursor: pointer; padding: 5px; margin-top: 5px; width: 100%; }
.MediumButton:hover { background-color: #cfae2aff; }
#ItemContainer #Summary #RobuxPurchase #BuyWithRobux .Button:hover
{
    background-color: #000000;
    border: solid 1px #000;
}
</style>

<?php require $_SERVER['DOCUMENT_ROOT']."/maincore/thingy.php"; ?>
<br>
<div id="AdsPane">
    <div class="Ads_WideSkyscraper">
        <?php include $_SERVER['DOCUMENT_ROOT']."/maincore/ads2.php"; ?>
    </div>
</div>

<div id="ItemContainer">
    <h2><?= htmlspecialchars($result['name']) ?></h2>
    <div id="Item">
        <div id="Thumbnail">
            <a title="<?= htmlspecialchars($result['name']) ?>" style="display:inline-block; <?php if($result['type'] == 'tshirt'){ ?>background-size: <?=$lolo?>px <?=$lolo?>px; height: <?=$lolo?>px; width: <?=$lolo?>px; background-image: url(/images/tshirt.png);<?php } ?>">
                <?php if($result['type'] == "tshirt") echo "<center>"; ?>
                <img src="<?= htmlspecialchars($itemImage) ?>?rand=<?php echo random_int(1,999999999999999999); ?>" border="0" id="img" alt="<?= htmlspecialchars($result['name']) ?>"
                    style="<?php if($result['type'] !== 'tshirt'){ ?>display:inline-block;height:250px;width:250px;<?php } else { ?>height:130px; width:130px; margin-top:65px;<?php } ?>">
                <?php if($result['type'] == "tshirt") echo "</center>"; ?>
            </a>
             <div id="Actions" style="width:240px;">
            <a href="/Api/userthing/<?php if($favortie > 0){ ?>Un<?php } ?>FavoriteItem.php?itemid=<?=$result['id']?>"><?php if($favortie < 1){ ?>Favorite<?php }else{?> Unfavorite <?php } ?> </a>
        </div>
        </div>
      <div id="Summary" style="min-height:264px;">
    <h3><?= strtoupper($sitename) ?> <?= $type ?></h3>

<?php
$currency   = $result['currency'];
$priceBux  = (int)$result['price_bux'];
$priceTix  = (int)$result['price_tix'];

if ($result['status'] !== 'accepted') {
    echo '<div style="color:orange;font-weight:bold;">This item is not for sale.</div>';

} elseif ($owned === 'yes') { ?>
    <div id="RobuxPurchase">
        <div id="PriceInRobux" style="<?=$buxcolo?>">
            You already own this item!
        </div>
    </div>

<?php
} else {

    $isFree = ($currency === 'free');
?>

    <?php if ($currency === 'bux' || $currency === 'both') { ?>
    <div id="RobuxPurchase">
        <div id="PriceInRobux" style="<?=$buxcolo?>">
            <?=$buxalt?>: <?= $priceBux ?>
        </div>
        <div id="BuyWithRobux">
<a onclick="showPurchaseDiag('bux')" class="Button">
    Buy with <?=$buxalt?>
</a>
        </div>
    </div>
    <?php } ?>

    <?php if ($currency === 'tix' || $currency === 'both') { ?>
    <div id="TicketsPurchase">
        <div id="PriceInTickets">
            Tx: <?= $priceTix ?>
        </div>
        <div id="BuyWithTickets">
<a onclick="showPurchaseDiag('tix')" class="Button">
    Buy with Tx
</a>
        </div>
    </div>
    <?php } ?>

    <?php if ($isFree) { ?>
    <div id="RobuxPurchase">
        <div id="PriceInRobux">
            FREE
        </div>
        <div id="BuyWithRobux">
<a onclick="showPurchaseDiag('free')" class="Button" >
    Take one!
</a>
        </div>
    </div>
    <?php } ?>

<?php } ?>

            <br><br>

            <div id="Creator">
                <br>
                <a href="/User.aspx?ID=<?= $creator['id'] ?>">
                    <img src="/renders/render_user_<?= $creator['id'] ?>.png?rand=<?= random_int(1,999999999) ?>" width="100" height="130">
                </a>
                <br>
                <span style="color:#555;">Creator: </span>
                <a href="/User.aspx?ID=<?= $creator['id'] ?>"><?= htmlspecialchars($creator['username']) ?></a>
            </div>
            <div id="LastUpdate">Updated: <?= date("M d, Y", strtotime($result['last_modified'])) ?></div>
             <div id="Favourites">Favorited: <?= $favortie ?> times</div>
           
            <div>
                 <?php if (!empty($result['description'])) { ?>
                <div id="DescriptionLabel">Description:</div>
                <div id="Description"><?= nl2br(htmlspecialchars($result['description'])) ?></div>
                <?php } ?>
            </div>
        </div>

        <div style="clear: both;"></div>

        <?php if($result['creator_id'] == $_USER['id']){ ?>
            <div id="Configuration">
                <a href="/My/Item.aspx?ID=<?= $result['id'] ?>">Edit <?= htmlspecialchars($type) ?></a>
            </div>
        <?php } ?>
         <div style="clear: both;">
         <?php if($result['creator_id'] == $_USER['id']){ ?>
            <div id="Configuration">
                <a href="/My/NewAd.aspx?targetId=<?= $result['id'] ?>">Make an ad</a>
            </div>
        <?php } ?>
 </div><div style="clear: both;">
        <?php if ($owned == 'yes' && $result['creator_id'] !== $_USER['id']) { ?>
            <div id="Ownership">
                <a class="Button" href="#">Delete from My Stuff</a>
            </div>
        <?php } ?>
               <div id="ctl00_cphRoblox_CommentsPane_CommentsUpdatePanel">
<?php
$recItemsQ = $db->prepare("
    SELECT c.*, u.username 
    FROM catalog c
    JOIN users u ON c.creator_id = u.id
    WHERE c.id != ? 
    AND c.type = ?
    AND c.status = 'accepted'
    ORDER BY RAND()
    LIMIT 3
");

$recItemsQ->execute([$result['id'], $result['type']]);
$recItems = $recItemsQ->fetchAll(PDO::FETCH_ASSOC);?>
<div style="margin: 10px; width: 703px; border: solid 1px black; background-color: White;">
    <div style="padding: 5px;">
        <div style="border: solid 1px grey; background-color: White;">
            <h3>Recommended <?= $type ?>s</h3>
            <div style="font-size: x-small;">
                Here are some other <?= strtolower($type) ?>s you might like.
            </div>

            <table cellspacing="0" align="center" border="0" width="600">
                <tr>
                    <?php foreach($recItems as $rec): 
                        $thumb = ($rec['status'] === "accepted") 
                            ? $rec['thumbnail'] 
                            : "/images/reviewpending.png";
                    ?>
                    <td>
                        <div style="width: 162px; height: 170px; overflow:hidden;">
                            <div class="AssetThumbnail">
                                <a href="/Item.aspx?ID=<?=$rec['id']?>">
                                    <img src="<?=$thumb?>?rand=<?=rand()?>"
                                         width="100" height="100">
                                </a>
                            </div>

                            <div class="AssetDetails">
                                <div class="AssetName">
                                    <a href="/Item.aspx?ID=<?=$rec['id']?>">
                                        <?=htmlspecialchars($rec['name'])?>
                                    </a>
                                </div>

                                <div class="AssetCreator">
                                    Creator:
                                    <a href="/User.aspx?ID=<?=$rec['creator_id']?>">
                                        <?=htmlspecialchars($rec['username'])?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </td>
                    <?php endforeach; ?>
                </tr>
            </table>
        </div>
    </div>
</div>
    <div class="CommentsContainer">  
              
        <div style="/* margin: 10px; width: 703px; */">
      <div class="ajax__tab_xp ajax__tab_container ajax__tab_default" id="TabbedInfo">
        <div id="TabbedInfo_header" class="ajax__tab_header">
          <span id="__tab_TabbedInfo_CommentaryTab" >
            <span><span><a id="__tab_TabbedInfo_CommentaryTab" href="#" style="text-decoration:none;"><h3>Commentary</h3></a></span></span>
          </span>
        </div>
                    <?php
                    $sql = "SELECT * FROM comments WHERE assetid=:id ORDER BY time_posted DESC";
                    $stmt = $db->prepare($sql);
                    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
                    $stmt->execute();
                    $result = $stmt->fetchAll();
                    $resultCheck = count($result);

echo '<div id="TabbedInfo_body" class="ajax__tab_body">';
echo '<div id="TabbedInfo_CommentaryTab" class="ajax__tab_panel">';
echo '<div id="TabbedInfo_CommentaryTab_CommentsPane_CommentsUpdatePanel">';
echo '<h3>Comments ('.$numbers.')</h3>';
echo '<div class="CommentsContainer">';

                    if ($resultCheck > 0) {
echo '<div class="Comments">';
                        foreach ($result as $row) {
                            $creatorq = $db->prepare("SELECT * FROM users WHERE id=:userid");
                            $creatorq->bindValue(':userid', $row['userid'], PDO::PARAM_INT);
                            $creatorq->execute();
                            $creatord = $creatorq->fetch(PDO::FETCH_ASSOC);
                    ?>

                    <div class="Comment">
                        <div class="Commenter">
                            <div class="Avatar">
                                <a id="ctl00_cphRoblox_CommentsPane_CommentsRepeater_ctl01_AvatarImage"
                                    title="<?php echo htmlspecialchars($creatord['username']); ?>"
                                    href="/User.aspx?ID=<?=$creatord['id']?>"
                                    style="display:inline-block;height:70px;width:70px;cursor:pointer;"><img
                                        src="/renders/render_user_<?=$creatord['id']?>.png?rand=<?php echo random_int(1,999999999999999999); ?>"
                                        width="65" height="73" border="0" id="img"
                                        alt="<?php echo htmlspecialchars($creatord['username']); ?>"></a>
                            </div>
                        </div>
                        <div class="Post">
                            <div class="Audit">
                                Posted
                                <?php $timestamp = $row['time_posted'];
                                $currentTimestamp = time();
                                date_default_timezone_set('UTC');
$timeDifference = $currentTimestamp - $timestamp;

if ($timeDifference >= 31536000) {
    // More than a year
    $yearsAgo = floor($timeDifference / 31536000);
    echo $yearsAgo . ' year' . ($yearsAgo > 1 ? 's' : '') . ' ago';
} elseif ($timeDifference >= 2419200) {
    // More than a month
    $monthsAgo = floor($timeDifference / 2419200);
    echo $monthsAgo . ' month' . ($monthsAgo > 1 ? 's' : '') . ' ago';
} elseif ($timeDifference >= 604800) {
    // More than a week
    $weeksAgo = floor($timeDifference / 604800);
    echo $weeksAgo . ' week' . ($weeksAgo > 1 ? 's' : '') . ' ago';
} elseif ($timeDifference >= 86400) {
    // More than a day
    $daysAgo = floor($timeDifference / 86400);
    echo $daysAgo . ' day' . ($daysAgo > 1 ? 's' : '') . ' ago';
} elseif ($timeDifference >= 3600) {
    // More than an hour
    $hoursAgo = floor($timeDifference / 3600);
    echo $hoursAgo . ' hour' . ($hoursAgo > 1 ? 's' : '') . ' ago';
} elseif ($timeDifference >= 60) {
    // More than a minute
    $minutesAgo = floor($timeDifference / 60);
    echo $minutesAgo . ' minute' . ($minutesAgo > 1 ? 's' : '') . ' ago';
} else {
    // Less than a minute
    echo $timeDifference . ' second' . ($timeDifference > 1 ? 's' : '') . ' ago';
}

?>
                                by
                                <a id="ctl00_cphRoblox_CommentsPane_CommentsRepeater_ctl01_UsernameHyperLink" href="/User.aspx?ID=<?php echo htmlspecialchars($creatord['id']); ?>">
                                    <?php echo htmlspecialchars($creatord['username']); ?>
                                    <?php
                                        $badge = "";
                                        if($creatord["user_admin"] === "Administrator") $badge = "/images/Badges/Administrator-75x75.png";
                                    
                                        if(strlen($badge) >= 1) $badge = '<img src="'.$badge.'" style="width: 13px;margin-left: -1px;margin-bottom: -3px;">';

                                        echo $badge;
                                    ?>
                                </a>
                            </div>
                            <div class="Content"><?php echo htmlspecialchars($row['content']); ?></div>
                            <div id="ctl00_cphRoblox_CommentsPane_CommentsRepeater_ctl01_Actions" class="Actions">
                                <div id="ctl00_cphRoblox_CommentsPane_CommentsRepeater_ctl01_AbuseReportButton_AbuseReportPanel"
                                    class="ReportAbusePanel">
                                    <span class="AbuseIcon"><a
                                            id="ctl00_cphRoblox_CommentsPane_CommentsRepeater_ctl01_AbuseReportButton_ReportAbuseIconHyperLink"
                                            href="/AbuseReport/Comment.aspx?ID=114910&amp;ReturnUrl=http%3a%2f%2fwww.roblox.com%2fItem.aspx%3fID%3d1061325%26UserAssetID%3d78142"><img
                                                src="/images/abuse.gif" alt="Report Abuse"
                                                style="border-width:0px;"></a></span>
                                    <span class="AbuseButton"><a
                                            id="ctl00_cphRoblox_CommentsPane_CommentsRepeater_ctl01_AbuseReportButton_ReportAbuseTextHyperLink"
                                            href="/AbuseReport/Comment.aspx?ID=114910&amp;ReturnUrl=http%3a%2f%2fwww.roblox.com%2fItem.aspx%3fID%3d1061325%26UserAssetID%3d78142">Report
                                            Abuse</a></span>
                                </div>
                            </div>
                        </div>
                        <div style="clear: both;"></div>
                        
                    </div>
                    <?php
                        }
echo '</div>';
                    }
echo '</div>';
echo '</div>';
echo '</div>';
echo '</div>';
echo '</div>';
                    ?>
                    <?php if ($loggedin == 'yes') { ?>
            <form action="/Api/postcomment.aspx?id=<?php echo $id; ?>" method="post">
                <div id="ctl00_cphRoblox_CommentsPane_PostAComment" class="PostAComment">
                    <h3>Comment on this <?php echo $type; ?></h3>
                    <div class="CommentText"><textarea name="content" rows="5" cols="20"
                            id="ctl00_cphRoblox_CommentsPane_NewCommentTextBox"
                            class="MultilineTextBox"></textarea></div>
                    <div class="Buttons"><input id="ctl00_cphRoblox_CommentsPane_NewCommentButton" class="Button"
                            type="submit" value="Post Comment"></div>
                </div>
            </form>
            <?php } ?>
            </div>
        </div>
                </div>


    </div>

    </div>
</div>

<script>
var currency = null;

var suffTix = <?= ($userTix ?? 0) >= ($priceTix ?? 0) ? 'true' : 'false' ?>;
var suffBux = <?= ($userBux ?? 0) >= ($priceBux ?? 0) ? 'true' : 'false' ?>;

function showPurchaseDiag(curr) {

    currency = curr;

    $(".PurchaseBox").hide();
    $("#itemPurchaseFade").show();

    if (currency === "tix") {
        if (suffTix) {
            $("#VerifyPurchaseTix").show();
        } else {
            $("#VerifyPurchaseTixIn").show();
        }
    }

    if (currency === "bux") {
        if (suffBux) {
            $("#VerifyPurchaseBux").show();
        } else {
            $("#VerifyPurchaseBuxIn").show();
        }
    }

    if (currency === "free") {
        $("#VerifyPurchaseFree").show();
    }
}

function closePurchase() {
    $("#itemPurchaseFade").hide();
    $(".PurchaseBox").hide();
}

function confirmPurchase() {

    $(".PurchaseBox").hide();
    $("#ProcessPurchase").show();

    fetch("/Api/BuyItem.php?id=<?= (int)$id ?>", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "currency=" + encodeURIComponent(currency)
    })
    .then(res => res.text())
    .then(response => {

    setTimeout(() => {

        if (response.trim() === "OK") {
            closePurchase();
            showSuccessPopup();
        } else {
            closePurchase();
            alert(response);
        }

    }, 4000); 

})
    .catch(() => {
        closePurchase();
        alert("Purchase failed.");
    });
}

function showSuccessPopup() {

    const popup = document.createElement("div");
    popup.id = "successPopup";
    popup.style.position = "fixed";
    popup.style.inset = "0";
    popup.style.background = "rgba(100,100,100,.3)";
    popup.style.display = "flex";
    popup.style.alignItems = "center";
    popup.style.justifyContent = "center";
    popup.style.zIndex = "2000";

    popup.innerHTML = `
        <div style="width:300px;background:#FFFFE0;border:3px solid gray;box-shadow:5px 5px black;padding:20px;text-align:center;">
            <h3>Item purchased successfully!</h3>
            <p>You have successfully purchased <?=$type?>.</p>
            <br>
            <button class="MediumButton" style="margin-bottom:10px;" onclick="changeCharacter()">
                Change Character
            </button>
            <button class="MediumButton" onclick="closeSuccess()">
                Close
            </button>
        </div>
    `;

    document.body.appendChild(popup);
}

function changeCharacter() {
    window.location.href = "/My/Character.aspx";
}

function closeSuccess() {
    location.reload();
}
</script>

<div id="itemPurchaseFade" style="display:none; position:fixed; inset:0; background:rgba(100,100,100,.3); z-index:1000;">
    <div style="width:325px; background:#FFFFE0; border:3px solid gray; box-shadow:5px 5px black;
        position:absolute; top:50%; left:50%; transform:translate(-50%,-50%);">
        <div id="VerifyPurchaseBux" class="PurchaseBox" style="display:none; margin:1.5em;">
            <h3>Purchase Item</h3>
            <p>Would you like to purchase <b><?=$name?> <?= $type ?></b> from <?=$creator_name?>?</p>
            <p>This will cost <b><?= $priceBux ?> <?=$buxalt?></b>.</p>
            <p>Your balance: <?= $userBux ?> <?=$buxalt?></p>
            <input type="button" value="Buy Now!" onclick="confirmPurchase()" class="MediumButton" style="width:100%;">
            <br><br>
            <input type="button" value="Cancel" onclick="$('#itemPurchaseFade').hide();" class="MediumButton" style="width:100%;">
        </div>
        <div id="VerifyPurchaseBuxIn" class="PurchaseBox" style="display:none; margin:1.5em;">
            <h3>Insufficient Funds</h3>
            <p>You do not have enough <?=$buxalt?>.</p>
            <input type="button" value="Cancel" onclick="closePurchase();" class="MediumButton" style="width:100%;">
        </div>

        <div id="VerifyPurchaseTix" class="PurchaseBox" style="display:none; margin:1.5em;">
            <h3>Purchase Item</h3>
            <p>Would you like to purchase <b><?=$name?> <?= $type ?></b> from <?=$creator_name?>?</p>
            <p>This will cost <b><?= $priceTix ?> Tx</b>.</p>
            <p>Your balance: <?= $userTix ?> Tx</p>
            <input type="button" value="Buy Now!" onclick="confirmPurchase()" class="MediumButton" style="width:100%;">
            <br><br>
            <input type="button" value="Cancel" onclick="closePurchase();" class="MediumButton" style="width:100%;">
        </div>

        <div id="VerifyPurchaseTixIn" class="PurchaseBox" style="display:none; margin:1.5em;">
            <h3>Insufficient Funds</h3>
            <p>You do not have enough Tickets.</p>
            <input type="button" value="Cancel" onclick="closePurchase();" class="MediumButton" style="width:100%;">
        </div>

        <div id="VerifyPurchaseFree" class="PurchaseBox" style="display:none; margin:1.5em;">
            <h3>Purchase Item</h3>
            <p>Would you like to purchase <b><?=$name?> <?= $type ?></b> from <?=$creator_name?>?</p>
            <p>This will cost <b>Nothing</b>.</p>
            <input type="button" value="Take One!" onclick="confirmPurchase()" class="MediumButton" style="width:100%;">
            <br><br>
            <input type="button" value="Cancel" onclick="closePurchase();" class="MediumButton" style="width:100%;">
        </div>

        <div id="ProcessPurchase" style="margin: 2.5em auto; display: none;">
							<div id="Processing_Tickets" style="margin: 0 auto; text-align: center; vertical-align: middle;">
								<img id="ctl00_cphRoblox_ProcessingTicketsPurchaseIconImage" src="/images/ProgressIndicator2.gif" style="border-width:0px;" align="middle">&nbsp;&nbsp;
								Processing transaction ...
							</div>
						</div>
    </div>
</div>