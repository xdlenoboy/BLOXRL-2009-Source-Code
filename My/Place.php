<?php
require $_SERVER['DOCUMENT_ROOT'].'/maincore/header.php';

if (!$loggedin) {
    die("Not logged in");
}

$gameId = (int)($_GET['ID'] ?? 0);
$userId = $_USER['id'];

$stmt = $db->prepare("SELECT * FROM games WHERE id=? AND creatorid=?");
$stmt->execute([$gameId, $userId]);
$game = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$game) {
    die("Place not found or no permission.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

$maxplayers = (int)($_POST['maxplayers'] ?? 10);
$genre = $_POST['genre'] ?? 'classic';

if ($maxplayers < 1) $maxplayers = 1;
if ($maxplayers > 50) $maxplayers = 50;

    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($name === '') {
        die("Name is required");
    }

$stmt = $db->prepare("
UPDATE games
SET name=?, description=?, max_players=?, genres=?
WHERE id=?
");
$stmt->execute([$name, $description, $maxplayers, $genre, $gameId]);


    if (!empty($_FILES['placefile']['name'])) {

        $ext = strtolower(pathinfo($_FILES['placefile']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, ['rbxl', 'rbxlx'])) {
            die("Invalid place file type");
        }

        $placePath = "/places/games/{$gameId}.{$ext}";
        $fullPath  = $_SERVER['DOCUMENT_ROOT'].$placePath;

        if (!move_uploaded_file($_FILES['placefile']['tmp_name'], $fullPath)) {
            die("Upload failed");
        }

        $stmt = $db->prepare("UPDATE games SET placefile=? WHERE id=?");
        $stmt->execute([$placePath, $gameId]);
    }

    $lua = <<<LUA
game:Load("http://localhost{$placePath}")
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

    header("refresh:0");
    exit;
}

$thumb = file_exists($_SERVER['DOCUMENT_ROOT']."/Thumbs/Places/".$gameId.".png")
    ? "/Thumbs/Places/".$gameId.".png?r=".time()
    : "/images/NoImage.png";

    
?>
<title><?=$sitename2?> - Configure Place</title>
<style>
  #ConfigurePlaceContainer
{
  background-color: #eee;
  border: solid 1px #000;
  color: #555;
  margin: 0 auto;
  width: 620px;
}

#ConfigurePlaceContainer h2
{
  background-color: #ccc;
  border-bottom: solid 1px #000;
  color: #333;
  font-size: x-large;
  margin: 0;
  text-align: center;
}

#ConfigurePlaceContainer fieldset
{
  font-size: 1.2em;
  margin: 0;
}

#ConfigurePlaceContainer #PlaceName
{
  margin: 0 auto;
  margin-top: 10px;
  padding: 0;
  text-align: left;
  width: 420px;
}

#ConfigurePlaceContainer #PlaceThumbnail
{
  border: solid 1px #555;
  height: 230px;
  margin: 0 auto;
  margin-top: 10px;
  padding: 0;
  text-align: left;
  width: 420px;
}

#ConfigurePlaceContainer #PlaceDescription
{
  margin: 0 auto;
  margin-top: 10px;
  padding: 0;
  text-align: left;
  width: 420px;
}

#ConfigurePlaceContainer #PlaceAccess,
#ConfigurePlaceContainer #PlaceCopyProtection,
#ConfigurePlaceContainer #PlaceIsDefault,
#ConfigurePlaceContainer #PlaceReset
{
    margin: 0 auto;
    margin-top: 10px;
    width: 420px;
}

#ConfigurePlaceContainer .PlaceAccessRow,
#ConfigurePlaceContainer .CopyProtectionRow,
#ConfigurePlaceContainer .PlaceIsDefaultRow
{
  font-size: .9em;
  margin: 10px 0 10px 100px;
}

#ConfigurePlaceContainer .ResetPlaceRow
{
  font-size: .9em;
  margin: 10px 0;
  text-align: center;
}

#ConfigurePlaceContainer .ResetPlaceRow .Button
{
  margin: 0 auto;
}

#ConfigurePlaceContainer .Buttons
{
  margin: 0 auto;
  margin-top: 10px;
  margin-bottom: 10px;
  text-align: center;
}

#ConfigurePlaceContainer .Button
{
  border-color: #555;
  color: #555;
  cursor: pointer;
}

#ConfigurePlaceContainer .Button:hover
{
  background-color: #6e99c9;
  color: #fff;
}

#ConfigurePlaceContainer .Label
{
  font-size: 1.2em;
  margin: 0;
  padding: 0;
}

#ConfigurePlaceContainer .TextBox
{
  border: dashed 1px #555;
  margin: 0;
  padding: 5px 10px;
  width: 400px;
}

#ConfigurePlaceContainer .MultilineTextBox
{
  border: dashed 1px #555;
  margin: 0;
  padding: 5px 10px;
  width: 400px;
}
</style>  
<form method="post" enctype="multipart/form-data">
<title>Configure Place - <?=$sitename2?></title>
<div id="ConfigurePlaceContainer">
    <h2>Configure Place</h2>

    <div id="PlaceName">
        <span class="Label">Name:</span><br>
        <input class="TextBox" type="text" name="name" maxlength="50" value="<?=htmlspecialchars($game['name'])?>">> 
    </div>
<div id="PlaceThumbnail"><a disabled="disabled" SupportsAlphaChannel="False" title="<?= htmlspecialchars($item["name"]) ?>" onclick="return false" style="display:inline-block;height:230px;width:420px;"><img style="width:420px;height:230px;" src="<?= $thumb ?>" border="0" id="img" alt="<?= htmlspecialchars($item["name"]) ?>" /></a></div>
    <div id="PlaceDescription">
        <span class="Label">Description:</span><br>
        <textarea class="MultilineTextBox" name="description" style="height:150px;"><?=htmlspecialchars($game['description'])?></textarea>
    </div>
<div id="PlaceAccess">
			<fieldset title="Access">
				<legend>Access</legend>
				<div class="Suggestion">
					This determines who can access your place.
				</div>
				<div class="PlaceAccessRow">
					<img src="/images/public.png" alt="Public" style="border-width:0px;" /><input type="radio" name="ctl00$cphRoblox$PlaceAccess" value="rbPublicAccess" /><label for="ctl00_cphRoblox_rbPublicAccess">Public: Anybody can visit my place</label><br />
					<img src="/images/locked.png" alt="Friends-only" style="border-width:0px;" /><input type="radio" name="ctl00$cphRoblox$PlaceAccess" value="rbPrivateAccess" checked="checked" /><label for="ctl00_cphRoblox_rbPrivateAccess">Friends: Only my friends can visit my place</label>
				</div>
			</fieldset>
        </div>
    <div id="PlaceCopyProtection">
        <fieldset title="Copy Protection">
				<legend>Copy Protection</legend>
				<div class="Suggestion">
					Checking this will prevent your place from being copied but will also make it available to others only in online mode.
				</div>
				<div class="CopyProtectionRow">
					<input type="checkbox" name="ctl00$cphRoblox$cbIsCopyProtected" /><label for="ctl00_cphRoblox_cbIsCopyProtected">Copy-Lock my place</label>
				</div>
			</fieldset>
     <div id="Comments">
                    <fieldset title="Max Players">
                        <legend>Max Players</legend>
                        <div class="Suggestion">
                            Sets the maximum players value for gameservers. Editing this value will not edit the currently started gameservers.
                        </div>
                        <div class="PlaceAccessRow">
                            <input type="number" name="maxplayers" value="<?= $game['max_players'] ?>" min="1" max="50">
                        </div>
                    </fieldset>
                </div>
                <div id="Genre">
                    <fieldset title="Genre">
                        <legend>Genre</legend>
                        <div class="Suggestion">
                            Select your Place's genre. This is used for categorization and may affect how your place is discovered by players.
                        </div>
                        <div class="PlaceAccessRow">
                          

<?php
$currentGenre = $game['genres'] ?? 'classic';

$genres = [
"classic"=>"Classic",
"adventure"=>"Adventure",
"city"=>"City",
"pirate"=>"Pirate",
"castle"=>"Castle",
"modernmilitary"=>"Modern Military",
"cthulu"=>"Cthulu",
"lol"=>"LOL"
];

foreach($genres as $value=>$label){

$checked = $currentGenre == $value ? "checked" : "";
$icon = "/images/gamegenre/".$value.".png";

echo "<div style='margin:4px 0; display:flex; align-items:center; gap:6px;'>";

echo "<input type='radio' name='genre' value='$value' $checked>";

echo "<img src='$icon' width='16' height='16'>";

echo "<label>$label</label>";

echo "</div>";
}
?>
                        </div>
                    </fieldset>
                </div>
    <div id="PlaceReset">
        <fieldset>
            <legend>Set Place</legend>
            <div class="Suggestion">
                Upload your place file (.rbxl / .rbxlx)
            </div>
            <input class="Button" type="file" name="placefile" accept=".rbxl,.rbxlx">
        </fieldset>
         <center><br>
    <button class="Button">Update</button>
    <a class="Button" href="/User.aspx">Cancel</a>
<center>
    </div>

</div>
</form>
