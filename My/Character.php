<?php
include $_SERVER["DOCUMENT_ROOT"].'/maincore/header.php';
function is_pdo() { global $db; return isset($db) && $db instanceof PDO; }
function is_mysqli() { global $conn; return isset($conn) && $conn instanceof mysqli; }

function q_fetch_all($sql, $params = []) {
    global $db, $conn;
    if (is_pdo()) {
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } elseif (is_mysqli()) {
        foreach ($params as $p)
            $sql = preg_replace('/\?/', "'".$conn->real_escape_string($p)."'", $sql, 1);
        $res = $conn->query($sql);
        $out = [];
        while ($r = $res->fetch_assoc()) $out[] = $r;
        return $out;
    }
    return [];
}
function q_fetch($sql, $params = []) {
    $a = q_fetch_all($sql, $params);
    return $a[0] ?? null;
}

function q_exec($sql, $params = []) {
    global $db, $conn;
    if (is_pdo()) {
        $stmt = $db->prepare($sql);
        return $stmt->execute($params);
    } elseif (is_mysqli()) {
        foreach ($params as $p)
            $sql = preg_replace('/\?/', "'".$conn->real_escape_string($p)."'", $sql, 1);
        return $conn->query($sql);
    }
    return false;
}

// ROBLOX COLORZ!
$robloxcolorshtml = array(
    "#F2F3F2","#E5E4DE","#A3A2A4","#635F61","#1B2A34","#C4281B","#F5CD2F","#FDEA8C",
    "#0D69AB","#008F9B","#6E99C9","#80BBDB","#B4D2E3","#74869C","#DA8540","#E29B3F",
    "#27462C","#287F46","#4B974A","#A4BD46","#A1C48B","#789081","#A05F34","#694027",
    "#6B327B","#E8BAC7","#DA8679","#D7C599","#957976","#7C5C45","#CC8E68","#EAB891"
);
function get_hex($c) {
    if (!$c) return "#F5CD2F";
    if ($c[0] != "#" && preg_match('/^[0-9a-fA-F]{6}$/', $c)) $c = "#".$c;
    return strtoupper($c);
}
function hex_to_rgb_unit($hex) {
    $hex = ltrim($hex, '#');
    $r = hexdec(substr($hex,0,2));
    $g = hexdec(substr($hex,2,2));
    $b = hexdec(substr($hex,4,2));
    return [round($r/255,3), round($g/255,3), round($b/255,3)];
}

$action = $_REQUEST['action'] ?? null;
if ($action) 
    header('Content-Type: application/json; charset=utf-8');
    if (!isset($_USER['id']) && !in_array($action, ['wardrobe','wardrobe_get'])) {
        http_response_code(401);
        echo json_encode(['success'=>false,'message'=>'not_logged']);
        exit;
    }
    $me = $_USER['id'] ?? 0;
    if ($action === 'changecolor') {
        $part = $_REQUEST['part'] ?? null; // head, torso, leftarm...
        $color = $_REQUEST['color'] ?? null; // hex string
        $map = ['head'=>'headcolor','torso'=>'torsocolor','leftarm'=>'leftarmcolor','rightarm'=>'rightarmcolor','leftleg'=>'leftlegcolor','rightleg'=>'rightlegcolor'];
        if (!$part || !$color || !isset($map[$part])) { echo json_encode(['success'=>false,'message'=>'bad']); exit; }
        $col = $map[$part];
        q_exec("UPDATE users SET {$col} = ? WHERE id = ?", [$color, $me]);
        // regen render
        try {
            $url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS']==='on' ? 'https' : 'http').'://'.$_SERVER['HTTP_HOST'].$_SERVER['PHP_SELF'].'?action=render&uid='.$me;
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 6);
            curl_exec($ch);
            curl_close($ch);
        } catch(Exception $e) {}
        echo json_encode(['success'=>true]);
        exit;
    }
        if ($action === 'changepose') {
        $pose = $_POST['pose'] ?? 'sitting';
        q_exec("UPDATE users SET pose = ? WHERE id = ?", [$pose, $me]);
        echo json_encode(['success'=>true]);
        exit;
    }
      
if ($action === 'render') {

    require_once $_SERVER['DOCUMENT_ROOT'].'/maincore/servicercc.php';

    $uid = (int)($_GET['uid'] ?? $_USER['id']);
    $user = q_fetch("SELECT * FROM users WHERE id = ?", [$uid]);
    if (!$user) exit;

    [$h,$t,$la,$ra,$ll,$rl] = [
        hex_to_rgb_unit($user['headcolor']),
        hex_to_rgb_unit($user['torsocolor']),
        hex_to_rgb_unit($user['leftarmcolor']),
        hex_to_rgb_unit($user['rightarmcolor']),
        hex_to_rgb_unit($user['leftlegcolor']),
        hex_to_rgb_unit($user['rightlegcolor'])
    ];

    $wearing = q_fetch_all("
        SELECT c.type, c.filename
        FROM wearing w
        JOIN catalog c ON c.id = w.itemid
        WHERE w.userid = ?
        ORDER BY w.id ASC
    ", [$uid]);

    $wearLua = "";
    $hatIndex = 1;

    foreach ($wearing as $item) {

        $url = "http://localhost".$item['filename'];

        if ($item['type'] === 'hat') {
            $wearLua .= <<<LUA
hat{$hatIndex} = game:GetObjects("{$url}")[1]
if hat{$hatIndex} then
    hat{$hatIndex}.Parent = char
end

LUA;
            $hatIndex++;
        }

        if ($item['type'] === 'face') {
            $wearLua .= <<<LUA
FakeFace = char:FindFirstChild("FakeFace")
if FakeFace then
    FakeFace.Mesh.TextureId = "{$url}"
end

LUA;
        }

                if ($item['type'] === 'tshirt') {
            $wearLua .= <<<LUA
local TShirt = Instance.new("Decal") TShirt.Parent = game.Players.LocalPlayer.Character.Torso TShirt.Texture = "{$url}"

LUA;
        }

        if ($item['type'] === 'shirt') {
            $wearLua .= <<<LUA
shirt = Instance.new("Shirt")
shirt.ShirtTemplate = "{$url}"
shirt.Parent = char

LUA;
        }

        if ($item['type'] === 'pants') {
            $wearLua .= <<<LUA
pants = Instance.new("Pants")
pants.PantsTemplate = "{$url}"
pants.Parent = char

LUA;

}
        }

   if ($action === 'changepose') {
        $pose = $_POST['pose'] ?? 'sitting';
        q_exec("UPDATE users SET pose = ? WHERE id = ?", [$pose, $me]);
        echo json_encode(['success'=>true]);
        exit;
    }
    $pose = $user['pose'] ?? 'sitting';
    
     $poseScript = "$pose";
     
 if ($pose === 'idle') {
$poseScript = <<<LUA
LUA;
} elseif ($pose === 'overlord') {
$poseScript = <<<LUA
char.Torso['Left Shoulder'].C1=CFrame.new(0.5,0.5,0,0.163,-0.229,-0.959,-0.332,0.902,-0.272,0.928,0.363,0.070)
char.Torso['Right Shoulder'].C1=CFrame.new(-0.5,0.5,0,0.163,0.229,0.959,0.332,0.902,-0.272,-0.928,0.363,0.070)
LUA;
} elseif ($pose === 'sitting') {  
$poseScript = <<<LUA
char.Torso["Right Shoulder"].CurrentAngle = math.rad(90)
char.Torso["Left Shoulder"].CurrentAngle = math.rad(-90)
char.Torso["Right Hip"].CurrentAngle = math.rad(90)
char.Torso["Left Hip"].CurrentAngle = math.rad(-90)
LUA;
} elseif ($pose === 'walking') {  
$poseScript = <<<LUA
char.Torso["Right Shoulder"].CurrentAngle = math.rad(-20)
char.Torso["Left Shoulder"].CurrentAngle = math.rad(-20)
char.Torso["Right Hip"].CurrentAngle = math.rad(17)
char.Torso["Left Hip"].CurrentAngle = math.rad(17)
LUA;
} elseif ($pose === 'zombie') {  
$poseScript = <<<LUA
char.Torso['Right Shoulder'].CurrentAngle = 1.57
char.Torso['Left Shoulder'].CurrentAngle = -1.57
LUA;
}

    $lua = <<<LUA
game.GuiRoot:Remove()

local p=game.Players:CreateLocalPlayer($uid)
p.CharacterAppearance = ""
p:LoadCharacter()
local char = p.Character

char.Head.Color = Color3.new({$h[0]},{$h[1]},{$h[2]})
char.Torso.Color = Color3.new({$t[0]},{$t[1]},{$t[2]})
char["Left Arm"].Color = Color3.new({$la[0]},{$la[1]},{$la[2]})
char["Right Arm"].Color = Color3.new({$ra[0]},{$ra[1]},{$ra[2]})
char["Left Leg"].Color = Color3.new({$ll[0]},{$ll[1]},{$ll[2]})
char["Right Leg"].Color = Color3.new({$rl[0]},{$rl[1]},{$rl[2]})

{$wearLua}
{$poseScript}

local png = game:GetService("ThumbnailGenerator"):Click("PNG",324,396,true)
return png
LUA;

    $rcc = new RCCServiceSoap08("127.0.0.1", 64989, "roblox.com", true);
    $job = "render_{$uid}_".time();
    $res = $rcc->execScript($lua, $job, 15);

    if (!preg_match('/[A-Za-z0-9+\/=]{300,}/', $res, $m)) exit;

    $png = base64_decode($m[0]);
    if (!$png) exit;

    $dir = $_SERVER['DOCUMENT_ROOT'].'/renders';
    if (!is_dir($dir)) mkdir($dir,0777,true);

    file_put_contents("$dir/render_user_{$uid}.png", $png);
    exit;
}

$uid = (int)($_GET['id'] ?? $_USER['id']);
$user = q_fetch("SELECT * FROM users WHERE id = ?", [$uid]);
if (!$user) die("user not found");


if ($action === 'render09') {

$renderer = "http://127.0.0.1:8000/";

    $uid = (int)($_GET['uid'] ?? $_USER['id']);
    $user = q_fetch("SELECT * FROM users WHERE id = ?", [$uid]);
    if (!$user) exit;

    [$h,$t,$la,$ra,$ll,$rl] = [
        hex_to_rgb_unit($user['headcolor']),
        hex_to_rgb_unit($user['torsocolor']),
        hex_to_rgb_unit($user['leftarmcolor']),
        hex_to_rgb_unit($user['rightarmcolor']),
        hex_to_rgb_unit($user['leftlegcolor']),
        hex_to_rgb_unit($user['rightlegcolor'])
    ];

    $wearing = q_fetch_all("
        SELECT c.type, c.filename
        FROM wearing w
        JOIN catalog c ON c.id = w.itemid
        WHERE w.userid = ?
        ORDER BY w.id ASC
    ", [$uid]);

    $wearLua = "";
    $hatIndex = 1;

    foreach ($wearing as $item) {

        $url = "http://bloxrl.lol".$item['filename'];

        if ($item['type'] === 'hat') {
            $wearLua .= <<<LUA
hat{$hatIndex} = game:GetObjects("{$url}")[1]
if hat{$hatIndex} then
    hat{$hatIndex}.Parent = char
end

LUA;
            $hatIndex++;
        }

                if ($item['type'] === 'head') {
            $wearLua .= <<<LUA
char.Head["Mesh"]:Remove()
local Head = game:GetObjects("{$url}")[1]
Head.Parent = char.Head

LUA;

}

if ($item['type'] === 'face') {
    $wearLua .= <<<LUA
local f = char.Head:FindFirstChild("face")
if f then
    f.Texture = "{$url}"
end

LUA;
}

                if ($item['type'] === 'tshirt') {
            $wearLua .= <<<LUA
local TShirt = Instance.new("Decal") TShirt.Parent = game.Players.LocalPlayer.Character.Torso TShirt.Texture = "{$url}"

LUA;
        }

        if ($item['type'] === 'shirt') {
            $wearLua .= <<<LUA
shirt = Instance.new("Shirt")
shirt.ShirtTemplate = "{$url}"
shirt.Parent = char

LUA;
        }

        if ($item['type'] === 'pants') {
            $wearLua .= <<<LUA
pants = Instance.new("Pants")
pants.PantsTemplate = "{$url}"
pants.Parent = char

LUA;

}
        }

   if ($action === 'changepose') {
        $pose = $_POST['pose'] ?? 'sitting';
        q_exec("UPDATE users SET pose = ? WHERE id = ?", [$pose, $me]);
        echo json_encode(['success'=>true]);
        exit;
    }
    $pose = $user['pose'] ?? 'sitting';
    
     $poseScript = "$pose";
     
 if ($pose === 'idle') {
$poseScript = <<<LUA
LUA;
 }
 elseif ($pose === 'overlord') {
$poseScript = <<<LUA
char.Torso['Left Shoulder'].C1=CFrame.new(0.5,0.5,0,0.163,-0.229,-0.959,-0.332,0.902,-0.272,0.928,0.363,0.070)
char.Torso['Right Shoulder'].C1=CFrame.new(-0.5,0.5,0,0.163,0.229,0.959,0.332,0.902,-0.272,-0.928,0.363,0.070)
LUA;
} elseif ($pose === 'sitting') {  
$poseScript = <<<LUA
char.Torso["Right Shoulder"].CurrentAngle = math.rad(90)
char.Torso["Left Shoulder"].CurrentAngle = math.rad(-90)
char.Torso["Right Hip"].CurrentAngle = math.rad(90)
char.Torso["Left Hip"].CurrentAngle = math.rad(-90)
LUA;
} elseif ($pose === 'walking') {  
$poseScript = <<<LUA
char.Torso["Right Shoulder"].CurrentAngle = math.rad(-20)
char.Torso["Left Shoulder"].CurrentAngle = math.rad(-20)
char.Torso["Right Hip"].CurrentAngle = math.rad(17)
char.Torso["Left Hip"].CurrentAngle = math.rad(17)
LUA;
} elseif ($pose === 'zombie') {  
$poseScript = <<<LUA
char.Torso['Right Shoulder'].CurrentAngle = 1.57
char.Torso['Left Shoulder'].CurrentAngle = -1.57
LUA;
}
    $lua = <<<LUA
game.GuiRoot:Remove()

local p=game.Players:CreateLocalPlayer($uid)
p.CharacterAppearance = ""
p:LoadCharacter()
local char = p.Character


char.Head.Color = Color3.new({$h[0]},{$h[1]},{$h[2]})
char.Torso.Color = Color3.new({$t[0]},{$t[1]},{$t[2]})
char["Left Arm"].Color = Color3.new({$la[0]},{$la[1]},{$la[2]})
char["Right Arm"].Color = Color3.new({$ra[0]},{$ra[1]},{$ra[2]})
char["Left Leg"].Color = Color3.new({$ll[0]},{$ll[1]},{$ll[2]})
char["Right Leg"].Color = Color3.new({$rl[0]},{$rl[1]},{$rl[2]})



{$wearLua}
{$poseScript}


LUA;

   
$data = [
    "type" => "character",
    "script" => $lua
];

$json = json_encode($data);

$ch = curl_init($renderer);

curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json"
]);

curl_setopt($ch, CURLOPT_POSTFIELDS, $json);

$response = curl_exec($ch);

if ($response === false) {
    echo "Curl error: " . curl_error($ch);
    exit;
}

curl_close($ch);

$image = base64_decode($response);

if (!$image) exit;

$dir = $_SERVER['DOCUMENT_ROOT'].'/renders';

if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
}

file_put_contents("$dir/render_user_{$uid}.png", $image);

exit;
} 
if ($action === 'render15') {

    require_once $_SERVER['DOCUMENT_ROOT'].'/maincore/servicercc.php';

    $uid = (int)($_GET['uid'] ?? $_USER['id']);
    $user = q_fetch("SELECT * FROM users WHERE id = ?", [$uid]);
    if (!$user) exit;

    [$h,$t,$la,$ra,$ll,$rl] = [
        hex_to_rgb_unit($user['headcolor']),
        hex_to_rgb_unit($user['torsocolor']),
        hex_to_rgb_unit($user['leftarmcolor']),
        hex_to_rgb_unit($user['rightarmcolor']),
        hex_to_rgb_unit($user['leftlegcolor']),
        hex_to_rgb_unit($user['rightlegcolor'])
    ];


    $wearing = q_fetch_all("
        SELECT c.type, c.filename
        FROM wearing w
        JOIN catalog c ON c.id = w.itemid
        WHERE w.userid = ?
        ORDER BY w.id ASC
    ", [$uid]);

    $wearLua = "";
   $hatIndex = 1;
$hasShirt = false;

foreach ($wearing as $item) {

    if (!$hasShirt) {
        $wearLua .= <<<LUA
local defaultShirt = Instance.new("Shirt")
defaultShirt.ShirtTemplate = "rbxasset://studs.png"
defaultShirt.Parent = char

LUA;
        $hasShirt = true;
    }

        $url = "http://localhost:8080".$item['filename'];

        if ($item['type'] === 'hat') {
            $wearLua .= <<<LUA
hat{$hatIndex} = game:GetObjects("{$url}")[1]
if hat{$hatIndex} then
    hat{$hatIndex}.Parent = char
end

LUA;
            $hatIndex++;
        }

                if ($item['type'] === 'head') {
            $wearLua .= <<<LUA
char.Head["Mesh"]:Remove()
local Head = game:GetObjects("{$url}")[1]
Head.Parent = char.Head

LUA;

}

if ($item['type'] === 'face') {
    $wearLua .= <<<LUA
local f = char.Head:FindFirstChild("face")
if f then
    f.Texture = "{$url}"
end

LUA;
}

                if ($item['type'] === 'tshirt') {
            $wearLua .= <<<LUA
local TShirt = Instance.new("Decal") TShirt.Parent = game.Players.LocalPlayer.Character.Torso TShirt.Texture = "{$url}"

LUA;
        }

       if ($item['type'] === 'shirt') {
    $hasShirt = true;

    $wearLua .= <<<LUA
shirt = Instance.new("Shirt")
shirt.ShirtTemplate = "{$url}"
shirt.Parent = char

LUA;
}

        if ($item['type'] === 'pants') {
            $wearLua .= <<<LUA
pants = Instance.new("Pants")
pants.PantsTemplate = "{$url}"
pants.Parent = char

LUA;

}
        }

   if ($action === 'changepose') {
        $pose = $_POST['pose'] ?? 'sitting';
        q_exec("UPDATE users SET pose = ? WHERE id = ?", [$pose, $me]);
        echo json_encode(['success'=>true]);
        exit;
    }
    $pose = $user['pose'] ?? 'sitting';
    
     $poseScript = "$pose";
     
 if ($pose === 'idle') {
$poseScript = <<<LUA
LUA;
} elseif ($pose === 'overlord') {
$poseScript = <<<LUA
char.Torso['Left Shoulder'].C1=CFrame.new(0.5,0.5,0,0.163,-0.229,-0.959,-0.332,0.902,-0.272,0.928,0.363,0.070)
char.Torso['Right Shoulder'].C1=CFrame.new(-0.5,0.5,0,0.163,0.229,0.959,0.332,0.902,-0.272,-0.928,0.363,0.070)
LUA;
} elseif ($pose === 'sitting') {  
$poseScript = <<<LUA
char.Torso["Right Shoulder"].CurrentAngle = math.rad(90)
char.Torso["Left Shoulder"].CurrentAngle = math.rad(-90)
char.Torso["Right Hip"].CurrentAngle = math.rad(90)
char.Torso["Left Hip"].CurrentAngle = math.rad(-90)
LUA;
} elseif ($pose === 'walking') {  
$poseScript = <<<LUA
char.Torso["Right Shoulder"].CurrentAngle = math.rad(-20)
char.Torso["Left Shoulder"].CurrentAngle = math.rad(-20)
char.Torso["Right Hip"].CurrentAngle = math.rad(17)
char.Torso["Left Hip"].CurrentAngle = math.rad(17)
LUA;
} elseif ($pose === 'zombie') {  
$poseScript = <<<LUA
char.Torso['Right Shoulder'].CurrentAngle = 1.57
char.Torso['Left Shoulder'].CurrentAngle = -1.57
LUA;
}

    $lua = <<<LUA
game:GetService("ContentProvider"):SetBaseUrl("http://bloxrl.lol")
game:GetService("ScriptContext").ScriptsDisabled = 
game.Players:CreateLocalPlayer(0)
game.Players.Player1:LoadCharacter()
local char = game.Players:CreateLocalPlayer(1)

char.Head.Color = Color3.new({$h[0]},{$h[1]},{$h[2]})
char.Torso.Color = Color3.new({$t[0]},{$t[1]},{$t[2]})
char["Left Arm"].Color = Color3.new({$la[0]},{$la[1]},{$la[2]})
char["Right Arm"].Color = Color3.new({$ra[0]},{$ra[1]},{$ra[2]})
char["Left Leg"].Color = Color3.new({$ll[0]},{$ll[1]},{$ll[2]})
char["Right Leg"].Color = Color3.new({$rl[0]},{$rl[1]},{$rl[2]})

{$wearLua}
{$poseScript}

local png = game:GetService("ThumbnailGenerator"):Click("PNG",324,396,true)
return png
LUA;

    $rcc = new RCCServiceSoap08("127.0.0.1", 64989, "roblox.com", true);
    $job = "render_{$uid}_".time();
    $res = $rcc->execScript($lua, $job, 15);

    if (!preg_match('/[A-Za-z0-9+\/=]{300,}/', $res, $m)) exit;

    $png = base64_decode($m[0]);
    if (!$png) exit;

    $dir = $_SERVER['DOCUMENT_ROOT'].'/renders';
    if (!is_dir($dir)) mkdir($dir,0777,true);

    file_put_contents("$dir/render_user_{$uid}.png", $png);
    exit;
}

$uid = (int)($_GET['id'] ?? $_USER['id']);
$user = q_fetch("SELECT * FROM users WHERE id = ?", [$uid]);
if (!$user) die("user not found");
?>

<?php
$loading = [
    "download.gif",
    "download.gif",
    "download.gif",
    "render4.gif"
];

$loading = $loading[array_rand($loading)];
?>
<title>Character | <?=$sitename?></title>

<style>
  
  .clothe
  {
    width:100px;
    height: 200px;
    margin: 10px;
    text-align: left;
    
    vertical-align: top;
    display: inline-block;
    display: -moz-inline-stack;
    display: inline;
  }
  .clothe .name {
    font-weight: bold;
  }
  .nocl
  {
    font-family: Verdana;
    font-weight: bold;
    text-align: center;
  }
  .img{
    border:none;
    height: 100%;
  }
  .imgc
  {
    border:1px solid black;
    width: 108px;
    height: 105px;
    text-align: center;
    position: relative;
  }
  .fixed
  {
    position:absolute;
    right:0;
    top:0;
    background-color: #EEEEEE;
    border: 1px solid #555555;
    color: blue;
    font-family: Verdana;
    font-size: 10px;
    font-weight: lighter;
  }
  #left{
    width: 60%;
    float: left;
  }
  #right{
    width: 39%;
    float: right;
  }
  #Body table
  {
    border: 1px black solid;
  }
  .tablehead
  {
    /*font-size:16px; font-weight: bold;*/ border-bottom:black 1px solid; width: 100%; background-color: #CCCCCC; color: #222222;
  }
  .tablebody
  {
    font-weight: lighter; background-color: transparent;font-family: Verdana;width: 534px;
  }
  .margin{
    margin:10px;
  }
  .clickable, .clickable3, .clickable2
  {
    border: none;
    margin:1px;
  }
  .clickable{
    width:40px;
    height: 40px;
  }
  .clickablesm{
    width:30px;
    height:30px;
    margin:5px;
  }
  .clickable2{
    width:36px;
    height: 80px;
  }
  .clickable3{
    width:80px;
    height: 80px;
  }
  .nonsbtn
  {
    font-weight:normal;
  }
  #col{
    position: fixed;
    top: 50%;
    left: 50%;
    margin-top: -105px;
    margin-left: -205px;
    width: 410px;
    height: 210px;
    z-index: 498;
    background-color: white;
    text-align: center;
    vertical-align: center;
  }
  .tablebody a {
      color:blue;
  }
  .tablebody a:hover {
      cursor:pointer;
  }
.tablebody {
    font-weight: lighter;
    background-color: transparent;
    font-family: Verdana;
}
#Body table {
    border: 1px black solid;
}
.tablehead {
    font-size: 16px;
    font-weight: bold;
    border-bottom: black 1px solid;
    width: 100%;
    background-color: #CCCCCC;
    color: #222222;
  }
  .hidden { display: none !important; }

  #modalBackdrop {
    position: fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background: rgba(0,0,0,0.5);
    z-index: 500;
  }

  #modalContent {
    background: white;
    padding: 15px;
    width: 430px;
    border:1px solid black;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    position: fixed;
    z-index: 501;
  }

  .ColorPickerItem {
    display:inline-block;
    width:30px;
    height:30px;
    margin:3px;
    border:0px solid #000;
    cursor:pointer;
  }
  #Head { width:44px; height:44px; left:72px; top:0; }
#Torso { width:88px; height:88px; left:48px; top:52px; }
#RightArm { width:40px; height:88px; left:0; top:52px; }
#LeftArm { width:40px; height:88px; left:144px; top:52px; }
#RightLeg { width:40px; height:78px; left:48px; top:146px; }
#LeftLeg { width:40px; height:78px; left:96px; top:146px; }
.ColorChooserRegion {
    width: 40px;
    height: 40px;
    border: 1px solid #ffffffff;
    display: inline-block;
    margin: 4px;
    cursor: pointer;
}
#characterBody { position:relative; width:200px; height:240px; margin: 0 auto; }
#characterBody div { position:absolute; cursor:pointer; border:0px solid #000000ff; }
</style>

<script>
function qs(id){ return document.getElementById(id); }

let currentPart = null;

function openColor(part){
    currentPart = part;
    document.getElementById('colorModal').classList.remove('hidden');
}
function closeColorModal(){
    document.getElementById('colorModal').classList.add('hidden');
}

function pickColor(hex){
    closeColorModal();
    const fd = new FormData();
    fd.append('part', currentPart);
    fd.append('color', hex);
    fetch('?action=changecolor', { method:'POST', body: fd })
      .then(r=>r.json()).then(j=>{
        if (j.success) {
            const el = qs({
                head:'Head', torso:'Torso', leftarm:'LeftArm',
                rightarm:'RightArm', leftleg:'LeftLeg', rightleg:'RightLeg'
            }[currentPart]);
            if (el) el.style.background = hex;
            renderAvatar();
        }
      }).catch(()=>{});
}

function changePose(pose){
  const fd=new FormData(); fd.append('pose',pose);
  fetch('?action=changepose',{method:'POST',body:fd})
  .then(r=>r.json()).then(j=>{
    if(j.success) renderAvatar();
  }).catch(()=>{});
}



function renderAvatar(){
    const img = qs('limg') || qs('avatarImg');
    if (!img) return;
    img.src = '/images/<?=$loading?>';
    fetch('?action=render&uid=<?=$uid?>')
        .then(r=>r.json()).then(j=>{
            if (j && j.success) {
                img.src = j.path + '?v=' + Date.now();
                setTimeout(function(){ /* optional reload removed to avoid losing state */ }, 800);
            } else {
                img.src = '/renders/render_user_<?=$uid?>.png?v=' + Date.now();
            }
        }).catch(()=>{
            img.src = '/renders/render_user_<?=$uid?>.png?v=' + Date.now();
        });
}

function render09(){
    const img = qs('limg') || qs('avatarImg');
    if (!img) return;
    img.src = '/images/<?=$loading?>';
    fetch('?action=render09&uid=<?=$uid?>')
        .then(r=>r.json()).then(j=>{
            if (j && j.success) {
                img.src = j.path + '?v=' + Date.now();
                setTimeout(function(){  }, 800);
            } else {
                img.src = '/renders/render_user_<?=$uid?>.png?v=' + Date.now();
            }
        }).catch(()=>{
            img.src = '/renders/render_user_<?=$uid?>.png?v=' + Date.now();
        });
}

function render15(){
    const img = qs('limg') || qs('avatarImg');
    if (!img) return;
    img.src = '/images/<?=$loading?>';
    fetch('?action=render&uid=<?=$uid?>')
        .then(r=>r.json()).then(j=>{
            if (j && j.success) {
                img.src = j.path + '?v=' + Date.now();
                setTimeout(function(){  }, 800);
            } else {
                img.src = '/renders/render_user_<?=$uid?>.png?v=' + Date.now();
            }
        }).catch(()=>{
            img.src = '/renders/render_user_<?=$uid?>.png?v=' + Date.now();
        });
}

document.addEventListener('click', function(e){
    if (!colorModalOpen) return;
    const modalContent = qs('modalContent');
    if (!modalContent) return;
    if (!modalContent.contains(e.target)) {
        closeColorModal();
    }
});

document.addEventListener('keydown', function(e){
    if (e.key === 'Escape' && colorModalOpen) closeColorModal();
});

window.addEventListener('load', function(){
    loadWardrobe('hat');
    loadWearing();
});
</script>
<script>
 $(document).ready(function () {
    function loadContent(wtype, page) {
      history.pushState(null, null, '/My/Character.aspx?wtype=' + wtype);

      $.ajax({
        url: '/Api/userthing/getwardrobe.php',
        type: 'GET',
        data: { wtype: wtype, p: page },
        success: function (responseData) {
          $('#wardrobe').html(responseData);
        },
        error: function (xhr, status, error) {
          console.error('Error:', error);
        }
      });
    }

    function handleLinkClick(link, wtype) {
      $('.tablebody a').removeClass('bold');
      link.addClass('bold');
      loadContent(wtype);
    }

    $(document).ready(function () {
      handleLinkClick($('#btn7'), 'hat');
    });

    $(document.body).on('click', '#btn2', function (e) {
      e.preventDefault();
      handleLinkClick($('#btn2'), 'tshirt');
    });

    $(document.body).on('click', '#btn5', function (e) {
      e.preventDefault();
      handleLinkClick($('#btn5'), 'shirt');
    });

    $(document.body).on('click', '#btn6', function (e) {
      e.preventDefault();
      handleLinkClick($('#btn6'), 'pants');
    });

    $(document.body).on('click', '#btn7', function (e) {
      e.preventDefault();
      handleLinkClick($('#btn7'), 'hat');
    });

    $(document.body).on('click', '#btn8', function (e) {
      e.preventDefault();
      handleLinkClick($('#btn8'), 'face');
    });

    $(document.body).on('click', '#btn9', function (e) {
      e.preventDefault();
      handleLinkClick($('#btn9'), 'head');
    });
  });

  function getwearing() {
  
  $.post("/Api/userthing/getwearing.php", {
      })
      .done(function(data) {
          $("#wearing").html(data);
      })
      .fail(function() {
          $("#wearing").html("Failed to get wearing!");
      });
  }

  </script>
</head>
<body>
<div id="Body">
  <div id="CustomizeCharacterContainer">
  <div id="left">
    <table cellspacing="0px" width="100%" style="margin-bottom:10px;">
      <tr><th class="tablehead">My Wardrobe</th>
    </tr>
   <tr>
    <td class="tablebody" style="font-size:12px; text-align: center; border-bottom: 1px solid black;">
        <a id="btn2" href="/My/Character.aspx?wtype=tshirt" onclick="makeBold('btn2')">T-Shirts</a>
        |
        <a id="btn5" href="/My/Character.aspx?wtype=shirt" onclick="makeBold('btn5')">Shirts</a>
        |
        <a id="btn6" href="/My/Character.aspx?wtype=pants" onclick="makeBold('btn6')">Pants</a>
        |
        <a id="btn7" href="/My/Character.aspx?wtype=hat" onclick="makeBold('btn7')">Hats</a>
        |
        <a id="btn8" href="?wtype=face" onclick="makeBold('btn8')">Faces</a>
        |
        <a id="btn9" href="?wtype=head" onclick="makeBold('btn9')">Heads</a>
        <br>
        <a href="/Catalog.aspx">Shop</a> |
        <a href="/My/Upload.aspx?type=<?php echo $typela; ?>">Create</a>
    </td>

<script>
    $(document).ready(function () {
        function setHatBold() {
            $('a[id^="btn"]').css('font-weight', 'normal');
            $('#btn7').css('font-weight', 'bold');
        }

        setHatBold();

        $('.tablebody a').click(function () {
            $('a[id^="btn"]').css('font-weight', 'normal');
            $(this).css('font-weight', 'bold');
        });
    });
</script>




</tr>

    <tr>
        <td class="tablebody">
            <div id="wardrobe" style="padding-left:13px;">
                  
               
                                  
                                            </div>
        <div style="clear:both;"></div>
      </td>
    </tr>
  </tbody></table><div class="seperator"></div>
  <table cellspacing="0px" width="100%" style="margin-bottom: 10px;">
    <tbody><tr>
    <script>
    $(document).ready(function () {
        getwearing(0);
    });
</script>
        <th class="tablehead">Currently Wearing</th>
    </tr>
  </tbody><tbody><tr>
  <th class="tablebody">
  <div id="wearing" style="padding-left:13px;">
                  
               
                                  
                  </div>
</th>
                                  </tr>
    
    
    </table>
</div>
  <div id="right">
    <table cellspacing="0px" width="100%">
        <tr><th class="tablehead">My Character</th></tr>
        <tr>
            <th class="tablebody" style="text-align:center;">
                <img height="320" class="margin" id="limg" src="/renders/render_user_<?=$uid?>.png?v=<?=time()?>"><br>

                <div style="margin-top:10px;">
                    <b>Pose:</b>
                    <select id="poseSel" onchange="changePose(this.value)">
                        <option value="idle" <?=$pose=='idle'?'selected':''?>>Default</option>
                        <option value="overlord" <?=$pose=='overlord'?'selected':''?>>Overlord</option>
                        <option value="sitting" <?=$pose=='sitting'?'selected':''?>>Sitting</option>
                        <option value="walking" <?=$pose=='walking'?'selected':''?>>Walking</option>
                        <option value="zombie" <?=$pose=='zombie'?'selected':''?>>Zombie</option>
                    </select>

                    <br>Something wrong with your avatar? 
                    Click <a href="#" onclick="renderAvatar();return false;">here</a> to fix the problem!
                </div>
            </th>
        </tr>
    </table>

    <table cellspacing="0px" width="100%" style="margin-top:15px;">
        <tr><th class="tablehead">Body Colors</th></tr>

        <tr>
            <th class="tablebody">
                <div id="characterBody">

                    <div id="bodyParts" style="margin-top: 10px;">
                        <div id="Head" class="ColorChooserRegion" 
                             style="background:<?=get_hex($user['headcolor'] ?? null)?>" 
                             onclick="openColor('head')"></div>

                        <div id="Torso" class="ColorChooserRegion" 
                             style="background:<?=get_hex($user['torsocolor'] ?? null)?>" 
                             onclick="openColor('torso')"></div>

                        <div id="RightArm" class="ColorChooserRegion"
                             style="background:<?=get_hex($user['rightarmcolor'] ?? null)?>" 
                             onclick="openColor('rightarm')"></div>

                        <div id="LeftArm" class="ColorChooserRegion" 
                             style="background:<?=get_hex($user['leftarmcolor'] ?? null)?>" 
                             onclick="openColor('leftarm')"></div>

                        <div id="RightLeg" class="ColorChooserRegion"
                             style="background:<?=get_hex($user['rightlegcolor'] ?? null)?>" 
                             onclick="openColor('rightleg')"></div>

                        <div id="LeftLeg" class="ColorChooserRegion"
                             style="background:<?=get_hex($user['leftlegcolor'] ?? null)?>" 
                             onclick="openColor('leftleg')"></div>
                    </div>
                </div>
            </th>
        </tr>
    </table>
</div>

  </div>

  <div style="clear:both;"></div>
</div>
		<?php
require_once($_SERVER["DOCUMENT_ROOT"]."/maincore/foot.php");
?>
<div id="colorModal" class="hidden">
  <div id="modalBackdrop" style="position: fixed; top:0; left:0; width:100vw; height:100vh; background: rgba(0,0,0,0.5); display:flex; align-items:center; justify-content:center; z-index:1000;">
    <div id="modalContent" style="background:#fff; padding:12px; border:1px solid #444; max-width:720px; position:relative;">
      <a onclick="closeColorModal()" style="position:absolute; right:14px; top:6px; text-decoration:none; font-size:20px; cursor:pointer;">&times;</a>
      <div style="font-weight:bold; margin-bottom:8px;">Choose color</div>
      <div id="colorChoices">
        <?php foreach ($robloxcolorshtml as $c) {
            echo '<div class="ColorPickerItem" style="display:inline-block;background:'.$c.';height:32px;width:32px;margin:4px;cursor:pointer;border:1px solid #000;" onclick="pickColor(\''.$c.'\')"></div>';
        } ?>
      </div>
      <div style="margin-top:8px;"><button onclick="closeColorModal()">Close</button></div>
    </div>
  </div>
</div>

</body>
