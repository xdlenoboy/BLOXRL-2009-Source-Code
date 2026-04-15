<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/maincore/header.php';
error_reporting(E_ALL);
ini_set("display_errors", 1);

if (!$loggedin) {
    header("Location: /");
    exit;
}

$userId = $_USER['id'];

$maxPlaces = 3;
if ((int)$_USER['buildersclub'] === 1) {
    $maxPlaces += 5;
}

$stmt = $db->prepare("SELECT COUNT(*) FROM games WHERE creatorid=?");
$stmt->execute([$userId]);

if ($stmt->fetchColumn() >= $maxPlaces) {
    die("You already have $maxPlaces.");
}



function createPlace($db, $userId, $templateFile) {

    global $_USER;

    $stmt = $db->prepare("SELECT COUNT(*) FROM games WHERE creatorid=?");
    $stmt->execute([$userId]);
    $num = $stmt->fetchColumn() + 1;

    $name = $_USER['username']."'s Place #".$num;

    $stmt = $db->prepare("
        INSERT INTO games (creatorid, name, placefile)
        VALUES (?, ?, '')
    ");
    $stmt->execute([$userId, $name]);
    $gameId = $db->lastInsertId();

    $src = $_SERVER['DOCUMENT_ROOT']."/places/templates/".$templateFile;
    $dstRel = "/places/games/".$gameId.".rbxl";
    $dst = $_SERVER['DOCUMENT_ROOT'].$dstRel;

    if (!copy($src, $dst)) {
        die("Failed to copy place file.");
    }

    $stmt = $db->prepare("UPDATE games SET placefile=? WHERE id=?");
    $stmt->execute([$dstRel, $gameId]);

    $lua = <<<LUA
game:Load("http://bloxrl.lol{$dstRel}")
   game.StarterPack:Remove()
--dofile("http://26.73.111.246/Game/FixAssetLinks.lua")

local png = game:GetService("ThumbnailGenerator"):Click("PNG",913,455,false)
return png
LUA;

    $rcc = new RCCServiceSoap08("127.0.0.1", 64989, "roblox.com", true);
    $job = "place_thumb_{$gameId}_" . time();
    $res = $rcc->execScript($lua, $job, 20);

    if (preg_match('/[A-Za-z0-9+\/=]{300,}/', $res, $m)) {
        $png = base64_decode($m[0]);
        $thumbDir = $_SERVER['DOCUMENT_ROOT']."/Thumbs/Places";
        if (!is_dir($thumbDir)) mkdir($thumbDir, 0777, true);
        file_put_contents("$thumbDir/{$gameId}.png", $png);
    }

    echo "<p font-size:16px; text-align:center;'>
Your place was created successfully
</p>";

}

if (isset($_POST['happyhome'])) {
    createPlace($db, $userId, "happyhome.rbxl");
}
if (isset($_POST['brickbattle'])) {
    createPlace($db, $userId, "startingbrickbattle.rbxl");
}
if (isset($_POST['baseplate'])) {
    createPlace($db, $userId, "baseplate.rbxl");
}
?>
<div id="Body">
<span style="font-size:24px; margin: 270px; text-align: center;">Select Your Starter Template</span>
<br><br>
<span style="font-size:16px; text-align: center; margin: 280px;">This will be used to create your new Place.<br><br></span>

<form action="" method="post">
    <table id="PlaceSelections" cellspacing="0" cellpadding="10" align="Center" border="0" style="border-collapse:collapse;">
        <tbody>
            <tr>
                <td align="center" valign="middle">
                    <a supportsalphachannel="false" title="Happy Home in Robloxia" style="display:inline-block;height:140px;width:240px;cursor:pointer;">
                        <button type="submit" name="happyhome" value="0" style="all: unset;"><img src="/images/HappyHomeBig.png" width="240" height="140" border="0" id="img" alt="Happy Home in Robloxia"></button>
                    </a>
                    <br>
                    <span style="font-size: 14px;">Happy Home in Robloxia</span>
                </td>
                <td align="center" valign="middle" >
                    <a supportsalphachannel="false" title="Starting BrickBattle Map" style="display:inline-block;height:140px;width:240px;cursor:pointer;">
                        <button type="submit" name="brickbattle" value="1" style="all: unset;"><img src="/images/BrickBattleBigNew.png" width="240" height="140" border="0" id="img" alt="Starting BrickBattle Map"></button>
                    </a>
                    <br>
                    <span style="font-size: 14px;">Starting BrickBattle Map</span>
                </td>
            </tr>
            <tr>
<center>
                <td align="center" valign="middle" >
                    <a supportsalphachannel="false" title="Empty Baseplate" style="display:inline-block;height:140px;width:240px;cursor:pointer;">
                        <button type="submit" name="baseplate" value="2" style="all: unset;"><img src="/images/EmptyBaseBig.png" width="240" height="140" border="0" id="img" alt="Empty Baseplate"></button>
                    </a>
                    <br>
                    <span style="font-size: 14px;">Empty Baseplate</span>
                </td>
                <td></td>
            </tr>
</center>
        </tbody>
    </table>
</form>
</div>
