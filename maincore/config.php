<?php
ob_start();
require 'database.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$con = $db;

function generateSessionCookie($userId, $con) {
    $token = bin2hex(random_bytes(32));
    $created = time();

    $stmt = $con->prepare("INSERT INTO sessions (sessKey, userId, created) VALUES (:sessKey, :userId, :created)");
    $stmt->execute([
        ':sessKey' => $token,
        ':userId' => $userId,
        ':created' => $created
    ]);

    setcookie("session_token", $token, $created + 86400, "/", "", false, true);
}

$_USER = null;
$loggedin = false;

if (isset($_COOKIE['session_token'])) {
    $token = $_COOKIE['session_token'];

    $stmt = $con->prepare("SELECT users.* FROM users 
        JOIN sessions ON users.id = sessions.userId 
        WHERE sessions.sessKey = :sessKey LIMIT 1");
    $stmt->execute([':sessKey' => $token]);
    $_USER = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($_USER) {
        $loggedin = true;
    }
}

$errors = 0;
if($errors == 1){
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}else{
    error_reporting(0);
    ini_set('display_errors', 0);
}  

// maintenance system
include_once($_SERVER["DOCUMENT_ROOT"]."/maincore/maintenance_status.php");

if ($maintenance == 'yes') {
    $isAdmin = isset($_USER['user_admin']) && $_USER['user_admin'] === 'Administrator';
    $isMaintenancePage = ($_SERVER['REQUEST_URI'] === '/Maintenance.aspx');
    if (!$isAdmin && !$isMaintenancePage) {
        header('Location: /Maintenance.aspx');
        exit;
    }
}

require_once("servicercc.php");
$RCCServiceSoap = new RCCServiceSoap08("127.0.0.1", 64989, "roblox.com", true);

$ip_hash_key = 'polnitoasjksakj64hex';

function registrationsOpen($db) {
    $q = $db->prepare("
        SELECT setting_value 
        FROM site_settings 
        WHERE setting_name = 'registrations_open' 
        LIMIT 1
    ");
    $q->execute();
    return $q->fetchColumn() == '1';
}


$sitedomain = "bloxrl.lol";
$sitedomain2 = "bloxrl.lol";
$versions = "2009e";
$buxalt = "R$";
$ticketsalt = "Tx";

if ($loggedin) {

    if($_USER['themes'] == 'Roblox') {
        $sitename = "ROBLOX";
        $sitename2 = "Roblox";
        $sitename3 = "roblox";
        $motto = "Online Building Toy.";
        $plog = "A FREE Virtual World-Building Game with Avatar Chat, 3D Environments, and Physics";
        $bux = "ROBUX";
        $tickets = "Tickets";
        $corporation = "ROBLOX Corp";
        $sitelink = "roblox.com";
        $sitelink2 = "ROBLOX.COM";
        $sitelink4 = "ROBLOX.com";
        $sitelink3 = "Roblox.com";
        $logo = "/images/roblox_logo.png?v=".rand(1,9999);
        $favicon = "/images/robloxfavicon.png";
        $buximg = "/images/RobuxG.png";
        $buxcolo = "color: green;";
        $stylecss = "/CSS/AllCSSRoblox.css";
    } 
    elseif($_USER['themes'] == 'Hydra Theme') {
        $sitename = "HYDRA";
        $sitename2 = "Hydra";
        $sitename3 = "hydra";
        $motto = "Online Hybrid Toy.";
        $bux = "HYBUX";
        $plog = "We're Hybrid";
        $buxalt = "H$";
        $tickets = "Tickets";
        $corporation = "Hybrid Corp";
        $sitelink = "roblos.xyz";
        $sitelink2 = "ROBLOS.XYZ";
        $sitelink4 = "ROBLOS.xyz";
        $sitelink3 = "Roblos.xyz";
        $logo = "/images/hydra.png?v=".rand(1,9999);
        $favicon = "/images/hydrafavicon.png";
        $buximg = "/images/RobuxP.png";
        $buxcolo = "color: #da26bb;";
        $stylecss = "/CSS/AllCSSHydra.css";
    } 
    elseif($_USER['themes'] == 'BlockVerse Theme') {
        $sitename = "BlockVerse";
        $sitename2 = "BlockVerse";
        $sitename3 = "blockverse";
        $motto = "Epik Online Toy.";
        $bux = "BLOCKS";
        $plog = "We're epik";
        $tickets = "Tickets";
        $corporation = "Universe Corp";
        $sitelink = "xdd.xyz";
        $sitelink2 = "XDD.XYZ";
        $sitelink4 = "XDD.xyz";
        $sitelink3 = "xdd.xyz";
        $logo = "/images/blockverse.png?v=".rand(1,9999);
        $favicon = "/favicon.ico";
        $buximg = "/images/Robux.png";
        $buxcolo = "color: black;";
        $buxalt = "B$";
        $stylecss = "/CSS/AllCSSb.css";
    } 
    elseif($_USER['themes'] == 'GoodBlox') {
        $sitename = "GoodBlox";
        $sitename2 = "GoodBlox";
        $sitename3 = "goodblox";
        $motto = "A Good Online Toy.";
        $bux = "GOODBUX";
        $plog = "We're Good";
        $buxalt = "G$";
        $tickets = "Tickets";
        $corporation = "Goodblox Corp";
        $sitelink = "goodblox.xyz";
        $sitelink2 = "goodblox.XYZ";
        $sitelink3 = "goodblox.xyz";
        $sitelink4 = "GoodBlox.xyz";
        $logo = "/images/goodblox_logo.png?v=".rand(1,9999);
        $favicon = "/images/favicon.ico";
        $buximg = "/images/RobuxG.png";
        $buxcolo = "color: green;";
        $stylecss = "/CSS/AllCSSGood.css";
    } 
    elseif($_USER['themes'] == '???') {
        $sitename = "GooBlox";
        $sitename2 = "GooBlox";
        $sitename3 = "gooblox";
        $motto = "GoogleBlox Toy";
        $bux = "GOOBUX";
        $plog = "A FREE Virtual World-Building Game with Avatar Chat, 3D Environments, and Physics";
        $buxalt = "G$";
        $tickets = "Tickets";
        $corporation = "Google LLC";
        $sitelink = "goox.xyz";
        $sitelink2 = "GOOX.XYZ";
        $sitelink3 = "goox.xyz";
        $logo = "/images/gooblox.png?v=".rand(1,9999);
        $favicon = "/images/goox.png";
        $buximg = "/images/RobuxG.png";
        $buxcolo = "color: green;";
        $stylecss = "/CSS/AllCSS.css";
    } 
        elseif($_USER['themes'] == 'Lenoboy theme') {
        $sitename = "lenoboy_dx";
        $sitename2 = "lenoboy_dx";
        $sitename3 = "lenoboy_dx";
        $motto = "leno";
        $bux = "LENOBUX";
        $plog = "A FREE Virtual World-Building Game with Avatar Chat, 3D Environments, and Physics";
        $buxalt = "L$";
        $tickets = "Tickets";
        $corporation = "Lenop";
        $sitelink = "lenoboy.dx";
        $sitelink2 = "LENOBOY.dx";
        $sitelink3 = "lenoboy.dx";
        $logo = "/images/leno.png?v=".rand(1,9999);
        $favicon = "/images/lenof.png";
        $buximg = "/images/RobuxG.png";
        $buxcolo = "color: green;";
        $stylecss = "/CSS/AllCSS.css";
    } 
    elseif($_USER['themes'] == 'nostro') {
        $sitename = "NOSTRO";
        $sitename2 = "Nostro";
        $sitename3 = "nostro";
        $motto = "Online Building Toy";
        $bux = "NOBUX";
        $plog = "A FREE Virtual World-Building Game with Avatar Chat, 3D Environments, and Physics";
        $buxalt = "N$";
        $tickets = "Tickets";
        $corporation = "nolanwhy";
        $sitelink = "nostro.lol";
        $sitelink2 = "NOSTRO.LOL";
        $sitelink3 = "Nostro.lol";
        $sitelink4 = "NOSTRO.lol";
        $logo = "/images/nostro_logo.png?v=".rand(1,9999);
        $favicon = "/images/n.png";
        $buximg = "/images/nobux.png";
        $buxcolo = "color: #321583;";
        $stylecss = "/CSS/AllCSSNostro.css";
    } 
     elseif($_USER['themes'] == 'dark') {
        $sitename = "BLOXRL";
        $sitename2 = "Bloxrl";
        $sitename3 = "bloxrl";
        $motto = "A Bloxxy Building Toy.";
        $bux = "RLBUX";
        $plog = "We're Epik";
        $tickets = "Tickets";
        $corporation = "Bloxxy Corporation";
        $sitelink = "bloxrl.lol";
        $sitelink2 = "BLOXRL.LOL";
        $sitelink3 = "Bloxrl.lol";
        $sitelink4 = "BLOXRL.lol";
        $logo = "/images/blxrl.png?v=".rand(1,9999);
        $favicon = "/favicon.ico";
        $buximg = "/images/Robux.png";
        $buxcolo = "color: black;";
        $stylecss = "/CSS/AllCSSDark.css";
    } 
     elseif($_USER['themes'] == '2009theme') {
        $sitename = "BLOXRL";
        $sitename2 = "Bloxrl";
        $sitename3 = "bloxrl";
        $motto = "A Bloxxy Building Toy.";
        $bux = "RLBUX";
        $plog = "A FREE Virtual World-Building Game with Avatar Chat, 3D Environments, and Physics";
        $tickets = "Tickets";
        $corporation = "Bloxxy Corporation";
        $sitelink = "bloxrl.lol";
        $sitelink2 = "BLOXRL.LOL";
        $sitelink3 = "Bloxrl.lol";
        $sitelink4 = "BLOXRL.lol";
        $logo = "/images/blxrl.png?v=".rand(1,9999);
        $favicon = "/favicon.ico";
        $buximg = "/images/Robux.png";
        $buxcolo = "color: black;";
        $buxalt = "R$";
        $stylecss = "/CSS/AllCSS09.css";
    } 
    else {
        $sitename = "BLOXRL";
        $sitename2 = "Bloxrl";
        $sitename3 = "bloxrl";
        $motto = "A Bloxxy Building Toy.";
        $bux = "RLBUX";
        $plog = "We're epik";
        $tickets = "Tickets";
        $corporation = "Bloxxy Corporation";
        $sitelink = "bloxrl.lol";
        $sitelink2 = "BLOXRL.LOL";
        $sitelink3 = "Bloxrl.lol";
        $sitelink4 = "BLOXRL.lol";
        $logo = "/images/blxrl.png?v=".rand(1,9999);
        $favicon = "/favicon.ico";
        $buximg = "/images/Robux.png";
        $buxcolo = "color: black;";
        $stylecss = "/CSS/AllCSS.css";
    }

} else {
    $sitename = "BLOXRL";
    $sitename2 = "Bloxrl";
    $sitename3 = "bloxrl";
    $motto = "A Bloxxy Building Toy.";
    $bux = "RLBUX";
    $plog = "We're epik";
    $tickets = "Tickets";
    $corporation = "Bloxxy Corporation";
$sitelink = "bloxrl.lol";
        $sitelink2 = "BLOXRL.LOL";
        $sitelink3 = "Bloxrl.lol";
        $sitelink4 = "BLOXRL.lol";
    $logo = "/images/blxrl.png?v=".rand(1,9999);
    $favicon = "/favicon.ico";
    $buximg = "/images/Robux.png";
    $buxcolo = "color: black;";
    $stylecss = "/CSS/AllCSS.css";
}


function TimeAgo($date) {
    $date2 = strtotime($date);
    $strTime = array("second", "minute", "hour", "day", "month", "year");
    $length = array("60","60","24","30","12","10");
    $currentTime = time();
    if($currentTime >= $date2) {
        $diff = time()- $date2;
        for ($i = 0; $diff >= $length[$i] && $i < count($length)-1; $i++) {
            $diff = $diff / $length[$i];
        }
        $diff = round($diff);
        return $diff . " " . $strTime[$i] . ($diff > 1 ? "s" : "") . " ago";
    }
}

function checkWebsite($url) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_NOBODY, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ($httpCode >= 500);
}

$RobloxColors = array(
    1,208,194,199,26,21,24,226,23,107,102,11,45,135,106,105,
    141,28,37,119,29,151,38,192,104,9,101,5,153,217,18,125
);

$RobloxColorsHtml = array(
    "#F2F3F2","#E5E4DE","#A3A2A4","#635F61","#1B2A34","#C4281B","#F5CD2F","#FDEA8C",
    "#0D69AB","#008F9B","#6E99C9","#80BBDB","#B4D2E3","#74869C","#DA8540","#E29B3F",
    "#27462C","#287F46","#4B974A","#A4BD46","#A1C48B","#789081","#A05F34","#694027",
    "#6B327B","#E8BAC7","#DA8679","#D7C599","#957976","#7C5C45","#CC8E68","#EAB891"
);

?>