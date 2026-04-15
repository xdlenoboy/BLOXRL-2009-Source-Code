<?php
require_once($_SERVER['DOCUMENT_ROOT']."/maincore/header.php");
require_once $_SERVER['DOCUMENT_ROOT']."/maincore/servicercc.php";

if (!isset($_USER['id'])) {
    die("<center>You must be logged in to upload assets.</center>");
}

$types = ["tshirts", "shirts", "pants"];
$typenames = ["tshirt", "shirt", "pants"];
$type = isset($_GET['type']) ? (int)$_GET['type'] : 0;

if (!isset($types[$type])) die("Invalid upload type.");

$folder = $types[$type];
$type_name = $typenames[$type];
$what = ucfirst($type_name);
$whattemplate = ucfirst($type_name);
$explanation = "
<p class='instruction-text'>
On $sitename, a $what is a textured character adornment that is applied to all surfaces of the character's arms and torso.
To create a $what:
</p>

<ol class='instruction-list'>
    <li>Open the <a href='$whattemplate.png'>$what Template</a> in an image editor.</li>
    <li>Modify the template.</li>
    <li>Save the customized texture.</li>
    <li>Click the Browse button.</li>
    <li>Select your texture.</li>
    <li>Click Create $what.</li>
</ol>

<p class='instruction-text'>
The texture will be uploaded to $sitename and added to your inventory.<br>
To wear it, go to <a href='/My/Character'>Change Character</a>.
</p>
";

if (isset($_POST['submit'])) {
    $targetDir = $_SERVER['DOCUMENT_ROOT']."/images/items/".$folder."/";
    if (!file_exists($targetDir)) mkdir($targetDir, 0777, true);

    $fileName = basename($_FILES["file"]["name"]);
    $targetFilePath = $targetDir . $fileName;

    if (!empty($_FILES["file"]["tmp_name"])) {
        $isImage = getimagesize($_FILES["file"]["tmp_name"]);
        if ($isImage === false) die("Only PNG or JPG files are allowed.");
        if ($_FILES["file"]["size"] > 5 * 1024 * 1024) die("File too large (max 5MB).");
        if (file_exists($targetFilePath)) die("File already exists, rename it.");
        if (strpos($fileName, ' ') !== false) die("Filename cannot contain spaces.");

        if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath)) {
            $filename = "/images/items/".$folder."/".$fileName;
            $thumbnail = $filename;
            $name = pathinfo($fileName, PATHINFO_FILENAME);
            $description = "Uploaded by ".$_USER['username'];

          
            $sql = "INSERT INTO catalog
                (name, description, type, creator_id, creator_name, filename, thumbnail, price_bux, price_tix, currency, created_at)
                VALUES
                (:name, :description, :type, :creator_id, :creator_name, :filename, :thumbnail, 0, 0, 'free', NOW())";

            $stmt = $db->prepare($sql);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':type', $type_name);
            $stmt->bindParam(':creator_id', $_USER['id']);
            $stmt->bindParam(':creator_name', $_USER['username']);
            $stmt->bindParam(':filename', $filename);
            $stmt->bindParam(':thumbnail', $thumbnail);

            if ($stmt->execute()) {
                $item_id = $db->lastInsertId();
                echo "<center>Your $type_name has been uploaded.<br>
               Item.aspx?ID=$item_id</center>";
            } else {
                $error = $stmt->errorInfo();
                echo "<b>SQL Error:</b> ".$error[2];
            }
        } else {
            echo "Upload failed.";
        }
    }
}

if ($type == 1 || $type == 2) {

    $texture_url = "http://bloxrl.lol" . $filename;

    $r = 0.898;
    $g = 0.894;
    $b = 0.871;

    $lua = <<<LUA
game.GuiRoot:Remove()

local plr = game.Players:CreateLocalPlayer(0)
plr.CharacterAppearance = ""
plr:LoadCharacter()

local char = plr.Character or plr.CharacterAdded:Wait()

local colors = {
    Head = Color3.new($r,$g,$b),
    Torso = Color3.new($r,$g,$b),
    ["Left Arm"] = Color3.new($r,$g,$b),
    ["Right Arm"] = Color3.new($r,$g,$b),
    ["Left Leg"] = Color3.new($r,$g,$b),
    ["Right Leg"] = Color3.new($r,$g,$b)
}

for name,col in pairs(colors) do
    if char:FindFirstChild(name) then
        char[name].Color = col
    end
end

if "$type_name" == "shirt" then
    local s = Instance.new("Shirt")
    s.ShirtTemplate = "$texture_url"
    s.Parent = char
elseif "$type_name" == "pants" then
    local p = Instance.new("Pants")
    p.PantsTemplate = "$texture_url"
    p.Parent = char
end

local png = game:GetService("ThumbnailGenerator"):Click("PNG",420,420,true)
return png
LUA;

    $rcc = new RCCServiceSoap08("127.0.0.1", 64989, "roblox.com", true);

    $jobId = "item_{$type}_{$item_id}_" . time();
    $response = $rcc->execScript($lua, $jobId, 10);

    if (preg_match('/[A-Za-z0-9+\/=]{300,}/', $response, $m)) {

        $imgData = base64_decode($m[0], true);

        if ($imgData) {

            $saveDir = $_SERVER['DOCUMENT_ROOT']."/renders";
            if (!is_dir($saveDir)) mkdir($saveDir, 0777, true);

            $savePath = "/renders/item_{$type}_{$item_id}.png";
            file_put_contents($saveDir."/item_{$type}_{$item_id}.png", $imgData);

            $update = $db->prepare("UPDATE catalog SET thumbnail = :thumb WHERE id = :id LIMIT 1");
            $update->execute([
                ':thumb' => $savePath,
                ':id'    => $item_id
            ]);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title><?=$what;?> Builder - <?=$sitename;?></title>
<style>
#Body table { border: 1px black solid; }
.tablehead { font-size:16px; font-weight: bold; border-bottom:black 1px solid; width: 100%; background-color: #CCCCCC; color: #222222; }
.tablebody { font-weight: lighter; background-color: transparent;font-family: Verdana; }
.tablebody a { color:blue; }
.tablebody a:hover { cursor:pointer; }
th.tablebody { text-align: left; padding-left: 10px; }
</style>
</head>
<body>
<h1><?=$what;?> Builder</h1>

<big>
   <table cellspacing="0" width="100%">
      <tbody>
         <tr>
            <th class="tablehead">Instructions</th>
         </tr>
         <tr>
            <th class="tablebody">
                <?=$explanation;?>
            </th>
         </tr>
      </tbody>
   </table>

   <br>

   <table cellspacing="0" width="100%">
      <tbody>
         <tr>
            <th class="tablehead">Upload Texture</th>
         </tr>
         <tr>
            <th class="tablebody">
               <center>
                  <form method="post" enctype="multipart/form-data" style="padding:25px;">
                    <input type="file" name="file" id="fileToUpload">
                    <br><br>
                    <input type="submit" name="submit" value="Create <?=$what;?>">
                  </form>
               </center>
            </th>
         </tr>
      </tbody>
   </table>
</big>
</body>
</html>
