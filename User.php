<?php
require_once("maincore/header.php");

$id = isset($_GET['ID']) ? filter_var($_GET['ID'], FILTER_SANITIZE_NUMBER_INT) : 0;

$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) {
    http_response_code(404);
    ?>
    <title>Free Games at <?= $sitelink4 ?></title>
    <div id="Body">
       <div id="Body">
<br>
<br>
<br>
<br>
<h2 style="text-align:center">Error, this user does not exist!</h2>
<img src="/images/whois.png" style="display:block;margin:0 auto;">
<br>
<br>
<br>
<br>
    </div>
    <?php
    require_once("maincore/foot.php");
    exit;
}

$isFriend = false;
$pendingRequest = false;

$isFriend = false;
$pendingRequest = false;
$declinedRequest = false;

if ($loggedin && $_USER['id'] != $user['id']) {

    $f = $db->prepare("
        SELECT accepted, declined FROM friends
        WHERE 
        (
            (sent_from = :me AND sent_to = :them)
            OR
            (sent_from = :them AND sent_to = :me)
        )
        LIMIT 1
    ");

    $f->execute([
        ':me'   => $_USER['id'],
        ':them' => $user['id']
    ]);

    if ($f->rowCount() > 0) {
        $fr = $f->fetch(PDO::FETCH_ASSOC);

        if ((int)$fr['accepted'] === 1) {
            $isFriend = true;
        } elseif ((int)$fr['declined'] === 1) {
            $declinedRequest = true;
        } else {
            $pendingRequest = true;
        }
    }
}

?>

<title><?= htmlspecialchars($user['username']) ?> | <?= $sitename ?></title>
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
<div id="Body">
    <div id="UserContainer">
        <div id="LeftBank">
            <div id="ProfilePane">
                <table width="100%" bgcolor="lightsteelblue" cellpadding="6" cellspacing="0">
                    <tr>
                        <td>
                            <span class="Title"><?= htmlspecialchars($user['username']) ?></span><br>
                        <?php
$onlinetext = ($user['lastseen'] + 300 >= time())
    ? "<span class='UserOnlineMessage'>[ Online: Website ]</span>"
    : "<span class='UserOfflineMessage'>[ Offline ]</span>";

echo $onlinetext;
?>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <span><?= htmlspecialchars($user['username']) ?>'s <?= $sitename ?>:</span><br>
                            <a href="/User.aspx?ID=<?= $user['id'] ?>">https://<?= htmlspecialchars($sitelink) ?>/User.aspx?ID=<?= $user['id'] ?></a><br><br>
                            
                            <table width="100%">
                                <tr>
                                    <td>
                                        <a class="AvatarImage" title="<?= htmlspecialchars($user['username']) ?>" style="display:inline-block;">
                                            <img src="/renders/render_user_<?= $user['id'] ?>.png?rand=<?php echo random_int(1,999999999999999999); ?>" height="230" border="0" alt="Avatar">
                                        </a>
                                    </td>
                                    <td>
                                       <?php if ($loggedin && $_USER['id'] != $user['id']) : ?>

    <p>
        <a href="/My/PrivateMessage.aspx?RecipientID=<?= $user['id'] ?>">
            Send Message
        </a>
    </p>

    <?php if ($isFriend): ?>
        <p style="color:gray;">
            You are friends with this user!
        </p>

    <?php elseif ($pendingRequest): ?>
        <p style="color:#888;">
            Friend request sent.
        </p>

    <?php elseif ($declinedRequest): ?>
        <p style="color:#a00;">
            Friend request was declined.
        </p>

    <?php else: ?>
        <p>
            <a href="/api/userthing/addFriend.aspx?sentto=<?= $user['id'] ?>">
                Send Friend Request
            </a>
        </p>
    <?php endif; ?>

<?php endif; ?>
                                        <p><?= nl2br(htmlspecialchars($user['description'])) ?></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <a href="/AbuseReport.aspx?id=<?= $user['id'] ?>">
                                            <span class="AbuseIcon"><img src="/images/abuse.gif" alt="Report Abuse" border="0"></span>
                                        </a>
                                        <a href="/AbuseReport.aspx?id=<?= $user['id'] ?>">
                                            <span class="AbuseButton">Report Abuse</span>
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

                <?php if ($user['buildersclub'] == '1') : ?>
                    <div class="Header">
                        <h4 style="font-size: medium; font-family: 'Comic Sans MS', cursive;">
                            Builders Club subscriber until <?= $user['bcexpire']; ?>
                        </h4>
                    </div>
                <?php endif; ?>
            </div>

          <div id="UserBadgesPane">
    <div id="UserBadges">
        <h4><a href="/Badges.aspx">Badges</a></h4>

        <style>
            .Badge {
                font-family: Verdana, Arial, Helvetica, sans-serif !important;
                text-align: center;
            }

            .BadgeImage img {
                border-radius: 4px;
            }

        </style>

        <div style="display:flex; gap:10px; flex-wrap:wrap; justify-content:center;">
            <?php
            $hasBadge = false;

            if ($user["user_admin"] === "Administrator") {
                $hasBadge = true;
                echo '<div class="Badge"><div class="BadgeImage"><img src="/images/Badges/Administrator-75x75.png" width="75" height="75" title="Administrator" alt="Administrator"></div><div class="BadgeLabel"><a href="/Badges.aspx">Administrator</a></div></div>';
            }

            if ($user["schooldude"] === "yea") {
                $hasBadge = true;
                echo '<div class="Badge"><div class="BadgeImage"><img src="/images/Badges/pepe.png" width="75" height="75" title="Friend" alt="Friend"></div><div class="BadgeLabel"><a href="/Badges.aspx">Friends</a></div></div>';
            }

            $stmt = $db->prepare("SELECT COUNT(*) FROM friends WHERE (sent_to=:uid OR sent_from=:uid) AND accepted=1");
            $stmt->execute(['uid' => $user['id']]);
            $friendCount = (int)$stmt->fetchColumn();

            if ($friendCount >= 2) {
                $hasBadge = true;
                echo '<div class="Badge"><div class="BadgeImage"><img src="/images/Badges/Friendship-75x75.jpg" width="75" height="75" title="Friendship Badge" alt="Friendship Badge"></div><div class="BadgeLabel"><a href="/Badges.aspx">Friendship</a></div></div>';
            }

            if ($user["user_admin"] === "beta_tester") {
                $hasBadge = true;
                echo '<div class="Badge"><div class="BadgeImage"><img src="/images/Badges/beta.jpg" width="75" height="75" title="Beta Tester" alt="Beta Tester"></div><div class="BadgeLabel"><a href="/Badges.aspx">Beta Tester</a></div></div>';
            }

            if ((int)$user["buildersclub"] === 1) {
                $hasBadge = true;
                echo '<div class="Badge"><div class="BadgeImage"><img src="/images/Badges/BuildersClub-75x75.png" width="75" height="75" title="Builders Club" alt="Builders Club"></div><div class="BadgeLabel"><a href="/Badges.aspx">Builders Club</a></div></div>';
            }

            if (isset($user['discord_verified']) && $user['discord_verified'] === 'YES') {
                $hasBadge = true;
                ?>
                <div class="Badge">
                    <div class="BadgeImage">
                        <img src="/images/verified.png" width="75" height="75" title="This badge is given to people who verified with Discord!" alt="Verified">
                    </div>
                    <div class="BadgeLabel">
                        <a href="/Badges.aspx">
                            Verified<br><?php if ($_USER['user_admin'] === 'Administrator') { echo 'aka ' . htmlspecialchars($user['discord_username']); } ?>
                        </a>
                    </div>
                </div>
                <?php
            }

            if (!$hasBadge) {
                echo "<p>This user doesn't have any $sitename badges.</p>";
            }
            ?>
        </div>
    </div>
</div>

            <?php
                    $frs = $db->prepare("SELECT * FROM friends WHERE (sent_to=:id OR sent_from=:id) AND accepted=1 LIMIT 0,6");
                    $frs->execute([':id'=>$user['id']]);
                    $frss = $db->prepare("SELECT * FROM friends WHERE (sent_to=:id OR sent_from=:id) AND accepted=1");
                    $frss->execute([':id'=>$user['id']]);
                    $friendss = $frss->rowCount();
                    ?>
            <div id="UserStatisticsPane">
                <div id="UserStatistics">
                    <div id="StatisticsPanel" style="transition: height 0.5s ease-out; overflow: hidden; height: 200px;">
                        <h4>Statistics</h4>
                        <div style="margin: 10px;" id="Results">
                            <div class="Statistic"><div class="Label">Friends:</div><div class="Value"><span><?= $friendss ?> (<?= $friendss ?> last week)</span></div></div>
                            <div class="Statistic"><div class="Label">Forum Posts:</div><div class="Value"><span>?</span></div></div>
                            <div class="Statistic"><div class="Label">Profile Views:</div><div class="Value"><span>? (? last week)</span></div></div>
                            <div class="Statistic"><div class="Label">Place Visits:</div><div class="Value"><span>???</span></div></div>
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
$stmt->execute([$user['id']]);
$places = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$places) {
    echo '<style>.thingg{display:none}</style>';
    echo '<div style="padding:10px">' . $user['username'] . ' doesn\'t have any '.$sitename.' places.</div>';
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

    <div class="Statistics">
        <span>Visited 0 times (0 last week)</span>
    </div>

    <div class="Thumbnail">
        <a href="/PlaceItem.aspx?ID=<?=$place['id']?>" title="<?=htmlentities($place['name'])?>">
            <img 
                src="<?=$thumbUrl?>"
                alt="<?=htmlentities($place['name'])?>"
                style="width:421px;height:230px"
            >
        </a>
    </div>

    <div class="Description">
        <?=nl2br(htmlspecialchars($place['description']))?>
    </div>

</div>
</div>

<?php endforeach; ?>

</div>
</div>

            </div>

            <div id="FriendsPane">
                <div id="Friends">
                    <h4><?= htmlspecialchars($user['username']) ?> friends <a href="/Friends.aspx?UserID=<?=$user['id'] ?>">See all <?= $friendss ?></a></h4>
                    <table cellspacing="0" align="center" border="0" style="border-collapse:collapse;">
                        <tbody>
                            <tr>
                            <?php
                            if ($frs->rowCount() < 1) {
                                echo "<p style='padding: 10px;'>{$user['username']} doesn't have any $sitename friends.</p>";
                            } else {
                                $roww = 0;
                                while ($b = $frs->fetch(PDO::FETCH_ASSOC)) {
                                    $friendid = ($b['sent_from'] == $user['id']) ? $b['sent_to'] : $b['sent_from'];
                                    $userq = $db->prepare("SELECT * FROM users WHERE id=:id");
                                    $userq->execute([":id"=>$friendid]);
                                    $row = $userq->fetch(PDO::FETCH_ASSOC);

                                    $onlinetest = ($row['lastseen'] + 30 > time()) 
                                        ? "<img src='/images/Online.gif' style='border-width:0px;'>"
                                        : "<img src='/images/Offline.gif' style='border-width:0px;'>";

                                    echo "<td>
                                            <div class='Friend'>
                                                <div class='Avatar'>
                                                    <a title='{$row['username']}' href='/User.aspx?ID=$friendid' style='display:inline-block;max-height:100px;max-width:100px;cursor:pointer;'>
                                                        <img src='/renders/render_user_{$row['id']}.png?rand=" . random_int(1, 999999999999999999) . "' width='95' border='0' alt='{$row['username']}'>
                                                    </a>
                                                </div>
                                                <div class='Summary'>
                                                    <span class='OnlineStatus'>{$onlinetest}</span>
                                                    <span class='Name'><a href='/User.aspx?ID=$friendid'>{$row['username']}</a></span>
                                                </div>
                                            </div>
                                        </td>";

                                    $roww++;
                                    if ($roww >= 3) { echo "</tr><tr>"; $roww=0; }
                                }
                            }
                            ?>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            
<script>
function getInventory(type, page, event) 
{
  if(page == undefined){ page = 1; }
  if(event != undefined){ event.preventDefault(); }
  $.post("/Api/userthing/getthing.php", {uid:<?=$user['id'];?>,type:type,page:page}, function(data) 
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
      <h4><?= htmlspecialchars($user['username']) ?>'s Stuff</h4>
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
require_once("maincore/foot.php");
?>