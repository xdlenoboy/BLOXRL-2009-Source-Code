<?php
header("Content-Type: application/json; charset=utf-8");

require_once $_SERVER['DOCUMENT_ROOT']."/maincore/config.php";
require_once $_SERVER['DOCUMENT_ROOT']."/maincore/servicercc.php";

$type = strtolower($_GET['type'] ?? '');
$id   = intval($_GET['id'] ?? 0);

if ($id <= 0 || !in_array($type, ['shirt','pants'])) {
    echo json_encode(['success'=>false,'message'=>'Invalid type or id']);
    exit;
}

$stmt = $db->prepare("SELECT filename FROM catalog WHERE id = :id LIMIT 1");
$stmt->execute([':id'=>$id]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    echo json_encode(['success'=>false,'message'=>'Item not found']);
    exit;
}

$texture = $item['filename'];
$texture_url = "http://bloxrl.lol" . $texture;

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

if "$type" == "shirt" then
    local s = Instance.new("Shirt")
    s.ShirtTemplate = "$texture_url"
    s.Parent = char
elseif "$type" == "pants" then
    local p = Instance.new("Pants")
    p.PantsTemplate = "$texture_url"
    p.Parent = char
end

local png = game:GetService("ThumbnailGenerator"):Click("PNG",420,420,true)
return png
LUA;

$rcc = new RCCServiceSoap08("127.0.0.1", 64989, "roblox.com", true);
$jobId = "item_{$type}_{$id}_" . time();
$response = $rcc->execScript($lua, $jobId, 10);

if (!preg_match('/[A-Za-z0-9+\/=]{300,}/', $response, $m)) {
    echo json_encode(['success'=>false,'message'=>'Invalid RCC response']);
    exit;
}

$imgData = base64_decode($m[0], true);
if (!$imgData) {
    echo json_encode(['success'=>false,'message'=>'Invalid base64']);
    exit;
}

$saveDir = $_SERVER['DOCUMENT_ROOT']."/renders";
if (!is_dir($saveDir)) {
    mkdir($saveDir, 0777, true);
}

$savePath = "/renders/item_{$type}_{$id}.png";
file_put_contents($saveDir."/item_{$type}_{$id}.png", $imgData);

$update = $db->prepare("UPDATE catalog SET thumbnail = :thumb WHERE id = :id LIMIT 1");
$update->execute([
    ':thumb' => $savePath,
    ':id'    => $id
]);

echo json_encode([
    'success' => true,
    'path'    => $savePath,
    'texture' => $texture_url
]);
exit;
?>
