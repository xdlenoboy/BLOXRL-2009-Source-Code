<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/maincore/config.php';

header("Content-Type: application/json");

if (!isset($_USER)) {
    http_response_code(403);
    exit;
}

$placeId = (int)($_GET['gameid'] ?? 0);
if ($placeId <= 0) {
    http_response_code(400);
    exit;
}

$stmt = $db->prepare("
    SELECT id
    FROM game_servers
    WHERE game_id = ?
      AND status = 'running'
    ORDER BY started_at DESC
    LIMIT 1
");
$stmt->execute([$placeId]);
$server = $stmt->fetch(PDO::FETCH_ASSOC);

if ($server) {
    $serverId = (int)$server['id'];
} else {
    $port = random_int(53000, 53999);

    $db->prepare("
        INSERT INTO game_servers (game_id, port, status, started_at)
        VALUES (?, ?, 'starting', NOW())
    ")->execute([$placeId, $port]);

    $serverId = (int)$db->lastInsertId();

    $payload = json_encode([
        "gameId"   => $placeId,
        "serverId"=> $serverId,
        "port"    => $port
    ]);

    $ch = curl_init("http://127.0.0.1:9000/start");
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_TIMEOUT => 3,
        CURLOPT_RETURNTRANSFER => true
    ]);
    curl_exec($ch);
    curl_close($ch);

    $db->prepare("
        UPDATE game_servers
        SET status='running'
        WHERE id=?
    ")->execute([$serverId]);
}

$ticket = bin2hex(random_bytes(32));

$db->prepare("
    INSERT INTO join_tickets
        (ticket, user_id, place_id, server_id, created_at, expires_at)
    VALUES
        (?, ?, ?, ?, NOW(), DATE_ADD(NOW(), INTERVAL 60 SECOND))
")->execute([
    $ticket,
    $_USER['id'],
    $placeId,
    $serverId
]);

$uri = "bloxrl://join?ticket=" . $ticket;

header('Content-Type: application/json');
echo json_encode([
    "launch" => $uri
]);
