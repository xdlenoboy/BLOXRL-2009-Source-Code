<?php
header("Content-Type: application/json; charset=utf-8");

require_once $_SERVER['DOCUMENT_ROOT']."/maincore/config.php";
require_once $_SERVER['DOCUMENT_ROOT']."/maincore/servicercc.php";

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    echo json_encode(['success'=>false,'message'=>'Invalid id']);
    exit;
}

$stmt = $db->prepare("SELECT filename FROM catalog WHERE id = :id AND type='hat' LIMIT 1");
$stmt->execute([':id'=>$id]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    echo json_encode(['success'=>false,'message'=>'Hat not found']);
    exit;
}

$filename = $item['filename'];
$lua = <<<LUA
game.GuiRoot:Remove()
local hatModel = game:GetObjects("http://localhost{$filename}")[1]
hatModel.Parent = workspace

local png = game:GetService("ThumbnailGenerator"):Click("PNG", 420, 420, true)
return png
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

$savePath = "/renders/hat_{$id}.png";
file_put_contents($saveDir."/hat_{$id}.png", $imgData);

$stmt = $db->prepare("UPDATE catalog SET thumbnail=? WHERE id=?");
$stmt->execute([$savePath, $id]);

echo json_encode([
    'success' => true,
    'path'    => $savePath
]);
exit;
?>
