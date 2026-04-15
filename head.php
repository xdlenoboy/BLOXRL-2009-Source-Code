<?php
header("Content-Type: application/json; charset=utf-8");

require_once $_SERVER['DOCUMENT_ROOT']."/maincore/config.php";
require_once $_SERVER['DOCUMENT_ROOT']."/maincore/servicercc.php";


$lua = <<<LUA
game.GuiRoot:Remove()

local p = game.Players:CreateLocalPlayer(0)
p.CharacterAppearance = ""
p:LoadCharacter()

local char = p.Character

if char then
    -- Make all body parts red
    for _, part in ipairs(char:GetChildren()) do
        if part.className == "Part" then
            part.BrickColor = BrickColor.new("Bright brown")
        end
    end

    -- Torso black
    if char:FindFirstChild("Torso") then
        char.Torso.BrickColor = BrickColor.new("Black")
    end
end

LUA;

$rcc = new RCCServiceSoap08("127.0.0.1", 64989, "roblox.com", true);
$jobId = "hat_render_{$id}_" . time();
$response = $rcc->execScript($lua, $jobId, 10);

if (!preg_match('/[A-Za-z0-9+\/=]{300,}/', $response, $m)) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid response from RCC'
    ]);
    exit;
}

$imgData = base64_decode($m[0], true);
if (!$imgData) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid base64 from RCC'
    ]);
    exit;
}

$saveDir = $_SERVER['DOCUMENT_ROOT']."/renders";
if (!is_dir($saveDir)) mkdir($saveDir, 0777, true);

$savePath = "/renders/head.png";
file_put_contents($saveDir."/head.png", $imgData);

echo json_encode([
    'success' => true,
    'path'    => $savePath
]);
exit;
?>
