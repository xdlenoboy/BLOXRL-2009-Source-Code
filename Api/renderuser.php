<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once $_SERVER['DOCUMENT_ROOT']."/maincore/config.php";

header("Content-Type: application/json; charset=utf-8");

$renderer = "http://127.0.0.1:8000/";

function hex_to_rgb_unit($hex) {
    $hex = ltrim($hex, '#');
    return [
        round(hexdec(substr($hex,0,2))/255,3),
        round(hexdec(substr($hex,2,2))/255,3),
        round(hexdec(substr($hex,4,2))/255,3)
    ];
}

$uid = isset($_GET['uid']) ? (int)$_GET['uid'] : 0;

if ($uid <= 0) {
    echo json_encode(['success'=>false,'error'=>'invalid uid']);
    exit;
}

$stmt = $db->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$uid]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo json_encode(['success'=>false,'error'=>'user not found']);
    exit;
}

[$h,$t,$la,$ra,$ll,$rl] = [
    hex_to_rgb_unit($user['headcolor']),
    hex_to_rgb_unit($user['torsocolor']),
    hex_to_rgb_unit($user['leftarmcolor']),
    hex_to_rgb_unit($user['rightarmcolor']),
    hex_to_rgb_unit($user['leftlegcolor']),
    hex_to_rgb_unit($user['rightlegcolor'])
];

$stmt = $db->prepare("
    SELECT c.type, c.filename
    FROM wearing w
    JOIN catalog c ON c.id = w.itemid
    WHERE w.userid = ?
");
$stmt->execute([$uid]);
$wearing = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

    $pose = $user['pose'] ?? 'sitting';
    
     $poseScript = "$pose";

if ($pose === 'overlord') {
    $poseScript = "
    char.Torso['Left Shoulder'].C1 = CFrame.new(0.5,0.5,0,0.163,-0.229,-0.959,-0.332,0.902,-0.272,0.928,0.363,0.070)
    char.Torso['Right Shoulder'].C1 = CFrame.new(-0.5,0.5,0,0.163,0.229,0.959,0.332,0.902,-0.272,-0.928,0.363,0.070)
    ";
}

elseif ($pose === 'sitting') {
    $poseScript = "
    char.Torso['Right Shoulder'].CurrentAngle = math.rad(90)
    char.Torso['Left Shoulder'].CurrentAngle = math.rad(-90)
    char.Torso['Right Hip'].CurrentAngle = math.rad(90)
    char.Torso['Left Hip'].CurrentAngle = math.rad(-90)
    ";
}

elseif ($pose === 'walking') {
    $poseScript = "
    char.Torso['Right Shoulder'].CurrentAngle = math.rad(-20)
    char.Torso['Left Shoulder'].CurrentAngle = math.rad(-20)
    char.Torso['Right Hip'].CurrentAngle = math.rad(17)
    char.Torso['Left Hip'].CurrentAngle = math.rad(17)
    ";
}

elseif ($pose === 'zombie') {
    $poseScript = "
    char.Torso['Right Shoulder'].CurrentAngle = 1.57
    char.Torso['Left Shoulder'].CurrentAngle = -1.57
    ";
}


$lua = "
game.GuiRoot:Remove()

local p = game.Players:CreateLocalPlayer($uid)
p.CharacterAppearance = ''
p:LoadCharacter()

local char = p.Character

char.Head.Color = Color3.new({$h[0]},{$h[1]},{$h[2]})
char.Torso.Color = Color3.new({$t[0]},{$t[1]},{$t[2]})
char['Left Arm'].Color = Color3.new({$la[0]},{$la[1]},{$la[2]})
char['Right Arm'].Color = Color3.new({$ra[0]},{$ra[1]},{$ra[2]})
char['Left Leg'].Color = Color3.new({$ll[0]},{$ll[1]},{$ll[2]})
char['Right Leg'].Color = Color3.new({$rl[0]},{$rl[1]},{$rl[2]})

$wearLua
$poseScript

";


$data = [
    "type" => "character",
    "script" => $lua
];

$ch = curl_init($renderer);

curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$response = curl_exec($ch);

if ($response === false) {
    echo json_encode(['success'=>false,'error'=>curl_error($ch)]);
    exit;
}

curl_close($ch);


$image = base64_decode($response);

if (!$image) {
    echo json_encode(['success'=>false,'error'=>'invalid image']);
    exit;
}

$dir = $_SERVER['DOCUMENT_ROOT']."/renders";
if (!is_dir($dir)) mkdir($dir, 0777, true);

$file = "$dir/render_user_{$uid}.png";
file_put_contents($file, $image);

echo json_encode([
    'success' => true,
    'path' => "/renders/render_user_{$uid}.png"
]);