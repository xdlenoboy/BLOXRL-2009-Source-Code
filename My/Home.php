
<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/header.php');
$maxPlaces = 3;
$builders = (int)$_USER['buildersclub'] * 5;
$maxPlaces += $builders;

$stmt = $con->prepare("SELECT COUNT(*) FROM games WHERE creatorid = ?");
$stmt->execute([$_USER['id']]);
$currentPlaces = (int)$stmt->fetchColumn();

$remainingPlaces = max(0, $maxPlaces - $currentPlaces);
?>

<style>
  #FriendsPane,
#FriendsPane * {
    font-family: Verdana, Arial, Helvetica, sans-serif !important;
}
#Statistic,
#Statistic * {
    font-family: Verdana, Arial, Helvetica, sans-serif !important;
}
  #ProfilePane,
#ProfilePane * {
    font-family: Verdana, Arial, Helvetica, sans-serif;
}
</style>
<style>
#FavoritesPane {
    margin-top: 15px;
}
#UserAssetsPane {
    margin-top: 15px;
}
#idk {
    margin-top: 15px;
}
</style>

<title>
  Home - <?=$sitename?>
</title>
<div id="Body">
<div id="UserContainer">
  <div id="LeftBank">
    <div id="ProfilePane">
      <table width="100%" bgcolor="lightsteelblue" cellpadding="6" cellspacing="0">
        <tr>
          <td>
            <span class="Title">Hi, <?=$_USER['username']?>!</span><br>
          </td>
        </tr>
        <tr>
          <td>
            <span>Your <?=$sitename?>:</span><br>
            <a href="/User.aspx?ID=<?=$_USER['id']?>">https://<?=$sitelink?>/User.aspx?ID=<?=$_USER['id']?></a>
            <br><br>

            <div style="left:0; float:left; position:relative; top:0; margin-top:67px; margin-left:10px;">
              <a title="<?=$_USER['username']?>" style="display:inline-block;height:50px;width:180px;">
                <img src="/renders/render_user_<?=$_USER['id']?>.png?rand=<?php echo random_int(1,999999999999999999); ?>" 
                     border="0" 
                     style="height:265px;width:200px;" 
                     alt="<?=$_USER['username']?>">
              </a><br>
            </div>

            <div style="float:right;text-align:left;width:210px;">
              <p><a href="/My/Messages/Inbox.aspx">Inbox </a>(<?=$message?>)</p>
              <p><a href="/My/Character.aspx">Change Character</a></p>
              <?php if ($_USER['schooldude'] === 'yea')  { ?><p><a href="/FriendsOnly/index.aspx">Post A Splash! </a>(NEW)</p><?php }?>
              <p><a href="/My/EditProfile.aspx">Edit Profile</a></p>
              <p><a href="/Upgrades/BuildersClub.aspx">Account Upgrades</a></p>
              <p><a href="/My/AccountBalance.aspx">Account Balance</a></p>
              <p><a href="/User.aspx?ID=<?=$_USER['id']?>">View Public Profile</a></p>
              <p>
																				<p>
<?php if ($remainingPlaces > 0): ?>
    <a href="/My/ChoosePlace.aspx">Create New Place</a><br>
    (<?= $remainingPlaces ?> Remaining)
<?php else: ?>
    <span style="color:#888; cursor:not-allowed;">
        Create New Place
    </span><br>
    <span style="color:#888;">
        (0 Remaining)
    </span>
<?php endif; ?>
</p>

              <p><a href="/My/InviteAFriend.aspx">Share <?=$sitename?></a></p>
              <p><a href="/Upgrades/Rlbux.aspx">Buy <?=$bux?></a></p>
              <p><a href="/My/TradeCurrency.aspx">Trade Currency</a></p>
              <p><a href="/My/AdInventory.aspx">Ad Inventory</a></p>
              <p><a href="/info/TermsOfService.aspx">Terms, Conditions, and Rules</a></p>
            </div>
          </td>
        </tr>
      </table>
              <style>
            .Badge {
                font-family: Verdana, Arial, Helvetica, sans-serif !important;
                text-align: center;
            }

            .BadgeImage img {
                border-radius: 4px;
            }

        </style>
                     <?php if($_USER['buildersclub'] == '1') {    ?>
           <div class="Header">
       <h4 style="font-size: medium; font-family: 'Comic Sans MS', cursive;">Builders Club subscriber until <?php echo $_USER['bcexpire'];?></h4>
        </div>
        <?php } ?>
    </div>
    <div id="idk">
        <center>
    <?php require ($_SERVER['DOCUMENT_ROOT'].'/maincore/ad3.php'); ?>
</center>
    </div>
<div id="UserBadgesPane">
  <div id="UserBadges">
    <h4><a href="/Badges.aspx">Badges</a></h4>

    <div style="display:flex; gap:10px; flex-wrap:wrap; justify-content:center;">

      <?php
      $hasBadge = false;

      if ($_USER["user_admin"] === "Administrator") {
          $hasBadge = true;
          ?>
          <div class="Badge">
            <div class="BadgeImage">
              <img src="/images/Badges/Administrator-75x75.png" width="75" height="75" title="This badge is given to administrators on the site." alt="Administrator">
            </div>
            <div class="BadgeLabel"><a href="/Badges.aspx">Administrator</a></div>
          </div>
      <?php }

if ($_USER["schooldude"] === "yea") {
          $hasBadge = true;
          ?>
          <div class="Badge">
            <div class="BadgeImage">
              <img src="/images/Badges/pepe.png" width="75" height="75" title="This badge is given to my friends!" alt="Friends">
            </div>
            <div class="BadgeLabel"><a href="/Badges.aspx">Friends</a></div>
          </div>
      <?php }

      if ($_USER["user_admin"] === "beta_tester") {
          $hasBadge = true;
          ?>
          <div class="Badge">
            <div class="BadgeImage">
              <img src="/images/Badges/beta.jpg" width="75" height="75" title="This badge is awarded to Beta Testers who helped test <?=$sitename?> before release." alt="Beta Tester">
            </div>
            <div class="BadgeLabel"><a href="/Badges.aspx">Beta Tester</a></div>
          </div>
      <?php }

$stmt = $db->prepare("
    SELECT COUNT(*) 
    FROM friends 
    WHERE (sent_to = :uid OR sent_from = :uid)
    AND accepted = 1
");
$stmt->execute(['uid' => $_USER['id']]);
$friendCount = (int)$stmt->fetchColumn();

if ($friendCount >= 5) {
    $hasBadge = true; ?>
    <div class="Badge">
      <div class="BadgeImage">
        <img src="/images/Badges/Friendship-75x75.jpg" width="75" height="75"
             title="This badge is awarded to users who have 2 or more friends."
             alt="Friendship Badge">
      </div>
      <div class="BadgeLabel"><a href="/Badges.aspx">Friendship</a></div>
    </div>
<?php }

      if ((int)$_USER["buildersclub"] === 1) {
          $hasBadge = true;
          ?>
          <div class="Badge">
            <div class="BadgeImage">
              <img src="/images/Badges/BuildersClub-75x75.png" width="75" height="75" title="This badge is given to people who have Builders Club!!" alt="Builders Club">
            </div>
            <div class="BadgeLabel">
               <div class="BadgeLabel"><a href="/Badges.aspx">Builders Club</a></div>
            </div>
          </div>
      <?php }

 if (isset($_USER['discord_verified']) && $_USER['discord_verified'] === 'YES') {
    $hasBadge = true;
    ?>
    <div class="Badge">
        <div class="BadgeImage">
            <img src="/images/verified.png" width="75" height="75" title="This badge is given to people who verified with Discord!" alt="Verified">
        </div>
        <div class="BadgeLabel">
            <a href="/Badges.aspx">
                Verified<br><?php if ($_USER['user_admin'] === 'Administrator') { echo 'aka ' . htmlspecialchars($_USER['discord_username']); } ?>
            </a>
        </div>
    </div>
<?php
}

      if (!$hasBadge) { ?>
        <p>This user doesn't have any <?=$sitename?> badges.</p>
      <?php } ?>

    </div>
  </div>
</div>
					<?php
$frs = $db->prepare("SELECT * FROM friends WHERE sent_to=:id AND accepted=1 OR sent_from=:id AND accepted=1 LIMIT 0, 6");
$frs->execute([':id' => $_USER['id']]);

$frss = $db->prepare("SELECT * FROM friends WHERE sent_to=:id AND accepted=1 OR sent_from=:id AND accepted=1");
$frss->execute([':id' => $_USER['id']]);
$friendss = $frss->rowCount();

$maxRows = 6;
$rowCount = 0;
$roww = 0;
?>
    <div id="UserStatisticsPane" style="margin-bottom: 0px;">
      
        <div id="UserStatistics">
          <div id="StatisticsPanel" style="transition: height 0.5s ease-out; overflow: hidden; height: 200px;">
            <h4>Statistics</h4> 
            <div style="margin: 10px 10px 150px 10px;" id="Results">
              <div class="Statistic"><div class="Label">Friends:</div><div class="Value"><span><?= $friendss ?> (<?= $friendss ?> last week)</span></div></div>
              <div class="Statistic"><div class="Label">Forum Posts:</div><div class="Value"><span>? (? last week)</span></div></div>
              <div class="Statistic"><div class="Label">Profile Views:</div><div class="Value"><span>? (? last week)</span></div></div>
              <div class="Statistic"><div class="Label">Place Visits:</div><div class="Value"><span>? (? last week)</span></div></div>
              <div class="Statistic"><div class="Label">Model Views:</div><div class="Value"><span>? (? last week)</span></div></div>
              <div class="Statistic"><div class="Label">Knockouts:</div><div class="Value"><span>? (? last week)</span></div></div>
              <div class="Statistic"><div class="Label">Wipeouts:</div><div class="Value"><span>? (? last week)</span></div></div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div id="RightBank">
            <div id="UserPlacesPane">
                
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js" type="text/javascript"></script>
<script src="/CSS/ajax.js" type="text/javascript"></script>
<script src="/CSS/ajaxcommon.js" type="text/javascript"></script>
<script src="/CSS/ajaxtimer.js" type="text/javascript"></script>
<script src="/CSS/ajaxanimations.js" type="text/javascript"></script>
<script src="/CSS/ajaxextenderbase.js" type="text/javascript"></script>
<script src="/CSS/accordian.js" type="text/javascript"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    var headers = document.querySelectorAll(".AccordionHeader");
    var speed = 10;

    headers.forEach(function (header) {
        header.addEventListener("click", function () {

            var content = header.nextElementSibling;

            headers.forEach(function (h) {
                var c = h.nextElementSibling;
                if (c !== content) {
                    slideUp(c);
                }
            });

            if (content.style.height && content.style.height !== "0px") {
                slideUp(content);
            } else {
                slideDown(content);
            }
        });
    });

    function slideDown(el) {
        el.style.display = "block";
        el.style.overflow = "hidden";
        el.style.height = "0px";

        var fullHeight = el.scrollHeight;
        var current = 0;

        var interval = setInterval(function () {
            current += speed;
            if (current >= fullHeight) {
                el.style.height = "auto";
                clearInterval(interval);
            } else {
                el.style.height = current + "px";
            }
        }, 10);
    }

    function slideUp(el) {
        if (!el.style.height || el.style.height === "0px") return;

        el.style.overflow = "hidden";
        var current = el.scrollHeight;

        var interval = setInterval(function () {
            current -= speed;
            if (current <= 0) {
                el.style.height = "0px";
                el.style.display = "none";
                clearInterval(interval);
            } else {
                el.style.height = current + "px";
            }
        }, 10);
    }

});
</script>

                <div id="UserPlaces">

<h4 class="thingg">Showcase</h4>

<div id="ShowcasePlacesAccordion" style="height:auto; overflow:auto;">

<?php
$stmt = $db->prepare("
    SELECT id, name, access 
    FROM games 
    WHERE creatorid = ? 
    ORDER BY id DESC 
    LIMIT 10
");
$stmt->execute([$_USER['id']]);
$places = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$places) {
    echo '<style>.thingg{display:none}</style>';
    echo '<div style="padding:10px">You don\'t have any '.$sitename.' places.</div>';
}

foreach ($places as $place):

$thumbPath = $_SERVER['DOCUMENT_ROOT']."/Thumbs/Places/".$place['id'].".png";
$thumbUrl  = file_exists($thumbPath)
    ? "/Thumbs/Places/".$place['id'].".png?rand=".rand()
    : "/images/unavail.png";
?>

<div class="AccordionHeader">
    <?=htmlentities($place['name'])?>
</div>

<div class="AccordionContent" style="display:none;">
<div class="Place" style="background:#fff;">

    <div class="PlayStatus">
        <?php if ($place['access'] === 'friends'): ?>
            <img src="/images/locked.png"> Friends-only
        <?php else: ?>
            <img src="/images/public.png"> Public
        <?php endif; ?>
    </div>

    <br>

    <div class="PlayOptions">
        <a href="#">
            <img class="ImageButton" src="/images/Play.png" alt="Visit Online">
        </a>
    </div>
      <div id="ctl00_cphRoblox_rbxUserPlacesPane_ctl05_rbxPlatform_rbxVisitButtons_VisitSoloButton" style="display: inline; width: 10px;">
        <input type="image" name="ctl00$cphRoblox$rbxUserPlacesPane$ctl05$rbxPlatform$rbxVisitButtons$VisitSoloButton" id="ctl00_cphRoblox_rbxUserPlacesPane_ctl05_rbxPlatform_rbxVisitButtons_VisitSoloButton" class="ImageButton" src="/images/Build.png" alt="Visit Solo" onclick='BuildMode("106")'/>
    </div>

    <div class="Statistics">
        <span>Visited 0 times (0 last week)</span>
    </div>

    <div class="Thumbnail">
        <a href="/PlaceItem.aspx?ID=<?=$place['id']?>" title="<?=htmlentities($place['name'])?>">
            <img 
                src="<?=$thumbUrl?>?rand=<?php echo (int)random_int(1,getrandmax()); ?>"
                alt="<?=htmlentities($place['name'])?>"
                style="width:421px;height:230px"
            >
        </a>
    </div>

    <div class="Description">
        <center>
            <a href="/My/Place.aspx?ID=<?=$place['id']?>">Configure This Place</a>
        </center>
    </div>

</div>
</div>

<?php endforeach; ?>

</div>
</div>

            </div>
    <div id="ctl00_cphRoblox_pFriends">
        <div id="FriendsPane">
<div id="Friends">
<h4>My friends <a href="/Friends.aspx?UserID=<?=$_USER['id']?>">See all <?= $friendss ?></a> (<a href="/My/EditFriends.aspx">Edit</a>)</h4>
<table cellspacing="0" align="center" border="0" style="border-collapse:collapse;">
    <tbody>
        <tr>
            <?php
            if ($frs->rowCount() < 1) {
                echo ("<p style='padding: 10px 10px 10px 10px;'>You don't have any $sitename friends.</p>");
            } else {
                while ($b = $frs->fetch(PDO::FETCH_ASSOC)) {
                    if ($b['sent_from'] == $_USER['id']) {
                        $friendid = $b['sent_to'];
                    } else {
                        $friendid = $b['sent_from'];
                    }
                    $userq = $db->prepare("SELECT * FROM users WHERE id=:id");
                    $userq->execute([":id" => $friendid]);
                    $row = $userq->fetch(PDO::FETCH_ASSOC);

                    echo "<td><div class=\"Friend\">
                        <div class=\"Avatar\">
                            <a title=\"{$row['username']}\" href=\"/User.aspx?ID=$friendid\" style=\"display:inline-block;max-height:100px;max-width:100px;cursor:pointer;\">
                                <img src=\"/renders/render_user_" . $row['id'] . ".png?rand=" . random_int(1, 999999999999999999) . "\" width=\"95\" border=\"0\" alt=\"{$row['username']}\" blankurl=\"http://t6.roblox.com:80/blank-100x100.gif\">
                            </a>
                        </div>
                        <div class=\"Summary\">
                            <span class=\"OnlineStatus\">";
                            
                    $onlinetest = ($finfo['lastseen'] + 30 <= time()) ? "<img src=\"/images/Offline.gif\" style=\"border-width:0px;\">" : "<img src=\"/images/Online.gif\" style=\"border-width:0px;\">";
                    echo "$onlinetest</span>

                            <span class=\"Name\"><a href=\"/User.aspx?ID=$friendid\">{$row['username']}</a></span>
                        </div>
                    </div></td>";

                    $total++;
                    $roww++;

                    if ($roww >= 3) {
                        echo "</tr><tr>";
                        $roww = 0;
                    }
                }
            }
            ?>
        </tr>
    </tbody>
</table>
</div>

<style>
fix {
    display: table-cell;
    vertical-align: inherit;
}
</style>
<table cellspacing="0" align="Center" border="0" style="border-collapse:collapse;width: 360px;">
          <tbody><tr></tr>
					<tr>
										</tr>
										
				</tbody></table>
							</div>
							
		</div>
		<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<div id="FavoritesPane">
    <div id="Favorites">
        <h4>Favorites</h4>
        <div id="FavoritesContent">
            <div class="HeaderPager"></div>
            <table cellspacing="0" border="0" style="margin:auto;">
                <tbody>
                </tbody>
            </table>
            <div class="FooterPager"></div>
        </div>
        <div class="PanelFooter">
            Category:&nbsp;
            <select id="FavCategories">
                <option value="7">Heads</option>
                <option value="8">Faces</option>
                <option value="2">T-Shirts</option>
                <option value="5">Shirts</option>
                <option value="6">Pants</option>
                <option value="1">Hats</option>
                <option value="4">Decals</option>
                <option value="3">Models</option>
                <option selected="selected" value="0">Places</option>
            </select>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        function getParameterByName(name, url) {
            if (!url) url = window.location.href;
            name = name.replace(/[\[\]]/g, "\\$&");
            var regex = new RegExp("[?&]" + name + "(=([^&#]*)|&|#|$)"),
                results = regex.exec(url);
            if (!results) return null;
            if (!results[2]) return '';
            return decodeURIComponent(results[2].replace(/\+/g, " "));
        }

        function loadContent(wtype) {

            var id = <?=$_USER['id']?>;

            switch (wtype) {
                case '7':
                    console.log('Heads selected');
                    wtype = "head";
                    break;
                case '8':
                    console.log('Faces selected');
		    wtype = "face";
                    break;
                case '2':
                    console.log('T-Shirts selected'); 
                    wtype = "tshirt";
                    break;
                case '5':
                    console.log('Shirts selected');
                    break;
                case '6':
                    console.log('Pants selected');
                    wtype = "pants";
                    break;
                case '1':
                    console.log('Hats selected');
                    wtype = "hat";
                    break;
                case '4':
                    console.log('Decals selected');
                    break;
                case '3':
                    console.log('Models selected');
                    break;
                case '0':
                    console.log('Places selected');
                    break;
                default:
                    console.log('Default action');
                    break;
            }

            $.ajax({
                url: '/Api/userthing/getfavorites.php',
                type: 'GET',
                data: { id: id, wtype: wtype },
                success: function (responseData) {
                    $('#FavoritesContent table tbody').html(responseData);
                },
                error: function (xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }

        $('#FavCategories').change(function () {
            var selectedWtype = $(this).val();
            loadContent(selectedWtype);
        });

        loadContent('0');
    });
</script>
   <?php
$frs = $db->prepare("SELECT * FROM friends WHERE sent_to=:id AND accepted=0 AND declined=0");
$frs->execute([':id' => $_USER['id']]);

if ($frs->rowCount() > 0):
?>
<div id="FriendRequestsPane" style="margin-top:15px;">
    <div id="FriendRequests">
        <h4>My Friend Requests</h4>
        <table cellspacing="0" border="0" style="border-collapse:collapse;">
            <tbody>
                <tr>
<?php
    while ($frz = $frs->fetch(PDO::FETCH_ASSOC)) {
        $stmt = $db->prepare("SELECT * FROM users WHERE id=:sent_id");
        $stmt->execute([':sent_id' => $frz['sent_from']]);
        $userar = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<td>
    <div class='Friend'>
        <div class='Avatar'>
            <a href='/My/FriendInvitation.aspx?ID=<?=$frz['id']?>'>
                <img height='100' src='/renders/render_user_<?=$userar['id']?>.png?rand=<?=random_int(1,999999999999999999)?>'>
            </a>
        </div>
        <div class='Summary'>
            <span class="OnlineStatus">
                <?php
                $onlinetest = ($userar['lastseen'] + 300 <= time())
                    ? "<img src='/images/Offline.gif'>"
                    : "<img src='/images/Online.gif'>";
                echo $onlinetest;
                ?>
            </span>
            <span class='Name'>
                <a href='/My/FriendInvitation.aspx?ID=<?=$frz['id']?>'>
                    <?=$userar['username']?>
                </a>
            </span>
        </div>
    </div>
</td>
<?php } ?>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

  
<script>
function getInventory(type, page, event) 
{
  if(page == undefined){ page = 1; }
  if(event != undefined){ event.preventDefault(); }
  $.post("/Api/userthing/getthing.php", {uid:<?=$_USER['id'];?>,type:type,page:page}, function(data) 
  {
    $("#AssetsContent").empty();
    $("#AssetsContent").html(data);
  })
  .fail(function() 
  {
    $("#AssetsContent").text("error blud");
  });

  $('*[data-id]').removeClass().addClass("AssetsMenuItem");
  $('*[data-id]').children().removeClass().addClass("AssetsMenuButton");

  $('*[data-id="'+type+'"]').removeClass().addClass("AssetsMenuItem_Selected");
  $('*[data-id="'+type+'"]').children().removeClass().addClass("AssetsMenuButton_Selected");
}

$(function() 
{
  $('.AssetsMenuItem').on('click', this, function(){ getInventory($(this).attr("data-id")); });

  getInventory(1); 
});
    </script>
</div>
<br>
<div id="UserAssetsPane">
    <div id="UserAssets" style="background-color:white;">
      <h4><?= htmlspecialchars($_USER['username']) ?>'s Stuff</h4>
      <div id="AssetsMenu">
            <div class="AssetsMenuItem" data-id="7" onclick="getInventory(7)">
              <a class="AssetsMenuButton">Heads</a>
            </div>
            <div class="AssetsMenuItem" data-id="8" onclick="getInventory(8)">
              <a class="AssetsMenuButton">Faces</a>
            </div>
            <div class="AssetsMenuItem_Selected" data-id="1" onclick="getInventory(1)">
              <a class="AssetsMenuButton_Selected">Hats</a>
            </div>
            <div class="AssetsMenuItem" data-id="2" onclick="getInventory(2)">
              <a class="AssetsMenuButton">T-Shirts</a>
            </div>
            <div class="AssetsMenuItem" data-id="5" onclick="getInventory(5)">
              <a class="AssetsMenuButton">Shirts</a>
            </div>
            <div class="AssetsMenuItem" data-id="6" onclick="getInventory(6)">
              <a class="AssetsMenuButton">Pants</a>
            </div>
      </div>
      <div id="AssetsContent"></div>
      <div style="clear:both;"></div>
    </div>
  </div>
</div>
<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/footer.php');
?>