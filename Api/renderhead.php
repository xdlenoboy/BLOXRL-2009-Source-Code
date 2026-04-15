<?php
header("Content-Type: application/json; charset=utf-8");

$renderer = "http://127.0.0.1:8000/";
require_once $_SERVER['DOCUMENT_ROOT']."/maincore/config.php";

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['success'=>false,'message'=>'Invalid id']);
    exit;
}

$stmt = $db->prepare("SELECT filename FROM catalog WHERE id = :id AND type='head' LIMIT 1");
$stmt->execute([':id'=>$id]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    echo json_encode(['success'=>false,'message'=>'Head not found']);
    exit;
}

$filename = $item['filename'];

$lua = <<<LUA
game.Players:CreateLocalPlayer(1)
game.Players.LocalPlayer:LoadCharacter()
plr = game.Players.LocalPlayer.Character
plr.Head['Mesh']:Remove()
plr.Torso:Remove()
plr['Left Leg']:Remove()
plr['Left Arm']:Remove()
plr['Right Leg']:Remove()
plr['Right Arm']:Remove()
bab = game:GetObjects("http://bloxrl.lol{$filename}")[1]
bab.Parent = plr.Head
plr.Head.BrickColor = BrickColor.New("Medium stone grey")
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
    echo json_encode([
        'success'=>false,
        'message'=>"Curl error: ".curl_error($ch)
    ]);
    exit;
}

curl_close($ch);

$image = base64_decode($response);

if (!$image) {
    echo json_encode(['success'=>false,'message'=>'Renderer returned invalid image']);
    exit;
}

$dir = $_SERVER['DOCUMENT_ROOT'].'/renders';

if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
}

$savePath = "/renders/head_render_{$id}.png";
$fullPath = $_SERVER['DOCUMENT_ROOT'].$savePath;

file_put_contents($fullPath, $image);

$stmt = $db->prepare("UPDATE catalog SET thumbnail=? WHERE id=?");
$stmt->execute([$savePath, $id]);

echo json_encode([
    'success' => true,
    'path' => $savePath
]);
?>