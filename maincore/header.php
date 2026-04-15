<?php 

require('config.php'); 

if($loggedin == 'yes') {
    if($_USER['bantype'] !== 'None'){
        header("Location: /Membership/NotApproved.aspx");
    }
}

?>



<?php

if (isset($_USER['id'])) {
    $userId = $_USER['id'];

    $dailyReward = 15;

    $stmt = $con->prepare("SELECT tix, reward_tix FROM users WHERE id = :id");
    $stmt->execute([':id' => $userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    $now = time(); // timestamp lol
    $lastClaim = (int)$user['reward_tix'];

    // +24 hours
    if ($now - $lastClaim >= 86400) {
        $newTix = $user['tix'] + $dailyReward;

        $stmt = $con->prepare("UPDATE users SET tix = :tix, reward_tix = :now WHERE id = :id");
        $stmt->execute([
            ':tix' => $newTix,
            ':now' => $now,
            ':id' => $userId
        ]);
    }
}
?>
<?php
if ($_USER["buildersclub"] === "1")
if (isset($_USER['id'])) {
    $userId = $_USER['id'];

    $dailyReward = 50;

    $stmt = $con->prepare("SELECT bux, reward_bucks FROM users WHERE id = :id");
    $stmt->execute([':id' => $userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    $now = time();
    $lastClaim = (int)$user['reward_bucks'];

    if ($now - $lastClaim >= 86400) {
        $newTix = $user['bux'] + $dailyReward;

        $stmt = $con->prepare("UPDATE users SET bux = :bux, reward_bucks = :now WHERE id = :id");
        $stmt->execute([
            ':bux' => $newTix,
            ':now' => $now,
            ':id' => $userId
        ]);
    
    }
}
?>
<?php if ($loggedin) {
    $q = $db->prepare("
        UPDATE users 
        SET lastseen = :currenttime 
        WHERE id = :id
    ");
    $q->execute([
        ":currenttime" => time(),
        ":id" => $_USER['id']
    ]);
}
?>
<?php
if (!isset($local) || !$local) {
    $ip = $_SERVER['HTTP_CF_CONNECTING_IP'] ??
          ($_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR']);


    if (!filter_var($ip, FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['REMOTE_ADDR'];
    }

    if (empty($ip_hash_key)) {
        error_log("ip_hash_key no in config.php");
    } else {
        try {
            $ip_hash = hash_hmac('sha256', $ip, $ip_hash_key);

            if (isset($_USER['id'])) {
                $userId = (int)$_USER['id'];

                $stmt = $con->prepare("SELECT COUNT(*) FROM ips WHERE ip_hash = :ip_hash AND user = :user");
                $stmt->execute([':ip_hash' => $ip_hash, ':user' => $userId]);
                $exists = (int)$stmt->fetchColumn();

                if (!$exists) {
                    $ins = $con->prepare("INSERT INTO ips (ip_hash, user, created_at) VALUES (:ip_hash, :user, NOW())");
                    $ins->execute([':ip_hash' => $ip_hash, ':user' => $userId]);
                }
            }
        } catch (Exception $e) {
            error_log("ip logger error: " . $e->getMessage());
        }
    }
}

?>

<?php
 $message = 0;

if (isset($_USER['id'])) {
    $stmt = $db->prepare("
        SELECT COUNT(*) 
        FROM messages 
        WHERE readto = 0 
        AND user_to = :user_to
    ");
    $stmt->execute([':user_to' => $_USER['id']]);
    $message = (int)$stmt->fetchColumn();
}
?>


<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml" id="bloxrl-lol">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Language" content="en-us">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" type="image/png" href="<?=$favicon?>">
<link rel="shortcut icon" href="<?=$favicon?>">

    <link rel="stylesheet" type="text/css" href="<?=$stylecss?>?v=<?=rand(1,999999999)?>">
    <link rel="stylesheet" type="text/css" href="/CSS/Tabs.css?v=<?=rand(1,999999999)?>">

    <meta name="author" content="Lenop">
    <meta name="description" content="<?=$sitename?> is a FREE casual virtual world with fully constructible/destructible 3D environments and immersive physics. Build, battle, chat, or just hang out.">
    <meta name="keywords" content="game, video game, building game, construction game, online game, LEGO game, MMO, bloxrl, old roblox">
    <meta name="robots" content="all">
    <meta property="og:image" content="https://bloxrl.lol/embed.png">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>


      <div id="Container">


        
        <div id="AdvertisingLeaderboard">
<?php include $_SERVER['DOCUMENT_ROOT'].'/maincore/adss.php'; ?>

</div>
         <div id="Header">
          <div id="Banner">
            <div id="Options">
              <div id="Authentication">
  <?php if($loggedin == "yes"){ ?> Logged in as <?=htmlspecialchars($_USER['username'])?> &nbsp;<strong>|</strong>&nbsp;<a href="/Api/Logout.aspx">Logout</a> <?php if($_USER['user_admin'] == "Administrator"){?>&nbsp;<strong>|</strong>&nbsp;<a href="/admin/index.aspx" style="color: #ff0000ff">Admin</a>     <?php } ?>  <?php } else { ?> <a id="ctl00_BannerOptionsLoginView_BannerOptions_Anonymous_LoginHyperLink" href="/Login/Default.aspx">Login</a> <?php } ?>
              </div><?php if($loggedin == "yes"){ ?><div id="Settings">Age 13+, Chat Mode: Filter</div><?php } ?>
            </div>
            <div id="Logo"><a id="ctl00_rbxImage_Logo" title="<?=$sitename?>" href="<?php echo $siteurl; ?>/" style="display:inline-block;cursor:pointer;"><img style="width:257px;height:67px;" src="<?=$logo?>" border="0" id="img" alt="<?=$sitename?>" blankurl="http://t2.roblox.com:80/blank-267x70.gif" class="thebannerlogo"/></a>
            </div>
            <div id="Alerts">
              <table style="width:100%;height:100%">
                <tr>
                    <?php if($loggedin == "yes") { ?>
                  <td valign="middle">
                                        <table style="width:123%;height:101%;padding-right:20px;">
                <tbody><tr>
                  <td valign="middle">
          
                    <div>
                     <div id="AlertSpace" style="background-opacity: 0.5">
                        <?php if($message > 0){ ?>
                          
                          <div id="MessageAlert">
                              <a class="TicketsAlertIcon"><img src="/images/Message.gif" style="border-width:0px;"></a>&nbsp;
                              <a href="/My/Messages/Inbox.aspx" class="TicketsAlertCaption"><?=$message?> New Messages!</a>
                            </div>
                          
                          <?php } ?>
                          <?php if($_USER['bux'] > 0) { ?>
                         <div id="RobuxAlert">
    <a class="RobuxAlertIcon">
      <img src="<?=$buximg?>" style="border-width:0px;">
    </a>&nbsp;
    <a href="/My/Accountbalance.aspx" class="RobloxAlertCaption" style="<?=$buxcolo?>">
      <?=$_USER['bux']?> <?=$bux?>
    </a>
  </div>
            <?php } ?>
                          <div id="TicketsAlert">
                            <a class="TicketsAlertIcon"><img src="/images/Tickets.png" style="border-width:0px;"></a>&nbsp;
                            <a href="/My/Accountbalance.aspx" class="TicketsAlertCaption"><?=$_USER['tix']?> Tickets</a>
						</div> 
                  </div>
                      </div>
                    </div>
                  </td>
                      </tr>
                    </tbody></table>              
</td><?php } else { ?>
<td valign="middle">
            <a id="ctl00_rbxAlerts_SignupAndPlayHyperLink" class="SignUpAndPlay" href="/Login/NewAge.aspx"><img src="/images/Holiday3Button.png" alt="Sign-up and Play!" border="0"></a>                          
</td>
<?php } ?>
                </tr>
              </table>
            </div>
          </div>

<div class="Navigation">
  <span><a id="ctl00_Menu_hlMyRoblox" class="MenuItem" href="/My/Home.aspx">My <?=$sitename?></a></span>
  <span class="Separator">&nbsp;|&nbsp;</span>
  <span><a id="ctl00_Menu_hlGames" class="MenuItem" href="/Games.aspx">Games</a></span>
  <span class="Separator">&nbsp;|&nbsp;</span>
  <span><a id="ctl00_Menu_hlCatalog" class="MenuItem" href="/Catalog.aspx">Catalog</a></span>
  <span class="Separator">&nbsp;|&nbsp;</span>
  <span><a id="ctl00_Menu_hlBrowse" class="MenuItem" href="/Browse.aspx">People</a></span>
  <span class="Separator">&nbsp;|&nbsp;</span>
    <span><a id="ctl00_Menu_hlBuildersClub" class="MenuItem" href="/Upgrades/BuildersClub.aspx">Builders Club</a></span>
  <span class="Separator">&nbsp;|&nbsp;</span>
  <span><a id="ctl00_Menu_hlForum" class="MenuItem" href="/Forum/Default.aspx">Forum</a></span>
  <span class="Separator">&nbsp;|&nbsp;</span>
  <span><a id="ctl00_Menu_hlNews" class="MenuItem" href="https://blog.blxrl.xyz/" target="_blank">News</a>&nbsp;<a id="ctl00_Menu_hlNewsFeed" href="https://blog.blxrl.xyz/?feed=rss"><img src="/images/feed-icons/feed-icon-14x14.png" alt="RSS" border="0"/></a></span>
    <span class="Separator">&nbsp;|&nbsp;</span>  
  <span><a id="ctl00_Menu_hlForum" class="MenuItem" href="https://discord.gg/JBjfEWxM6X" target="_blank">Discord</a>&nbsp;<a id="ctl00_Menu_hlNewsFeed" href=""><img src="/images/feed-icons/discord.png" alt="Discord" border="0"/></a></span>
</div>
</div>
 <?php
$stmt = $conn->prepare("SELECT alert_text, alert_color FROM system_alerts WHERE active = 1 ORDER BY id DESC LIMIT 5");
$stmt->execute();
$alerts = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($alerts) {
    foreach ($alerts as $alert) {
        $alertText = htmlspecialchars($alert['alert_text']);
        $alertColor = htmlspecialchars($alert['alert_color']);
        echo "
        <div class='SystemAlert'>
            <div class='SystemAlertText' style='background-color: {$alertColor};'>
                <div class='Exclamation'></div>
                <div>{$alertText}</div>
            </div>
        </div>
        ";
    }
}
?>
<style>
@keyframes smoothFlow {
    0%   { background-position: 0% 50%; }
    50%  { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}


.CustomAlert {
    background: linear-gradient(90deg, #FF0000, #FF8C00, #FFFF00, #00FF00, #00FFFF, #0000FF, #8A2BE2);
    background-size: 300% 300%;
    animation: smoothFlow 2s ease-in-out infinite;
}


.CustomAlertBlue {
    background: linear-gradient(90deg, #FF0000, #FF8C00, #FFFF00, #00FF00, #00FFFF, #0000FF, #8A2BE2);
    background-size: 300% 300%;
    animation: smoothFlow 2s ease-in-out infinite;
}
</style>
 <?php
if (isset($_USER['schooldude']) && $_USER['schooldude'] === 'yea') {
    require_once $_SERVER["DOCUMENT_ROOT"] . "/maincore/Splasher.php";
    Splasher::GenerateSplashHeader();
}
?>
<div id="Body">