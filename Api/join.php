<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/maincore/config.php';

if (!isset($_GET['ticket'])) {
    http_response_code(400);
    exit("Missing ticket");
}

$ticket = $_GET['ticket'];

$stmt = $db->prepare("
    SELECT jt.user_id, u.username, gs.port
    FROM join_tickets jt
    JOIN users u ON u.id = jt.user_id
    JOIN game_servers gs ON gs.id = jt.server_id
    WHERE jt.ticket = ?
      AND jt.expires_at > NOW()
    LIMIT 1
");
$stmt->execute([$ticket]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
    http_response_code(403);
    exit("Invalid or expired ticket");
}

$userId   = (int)$row['user_id'];
$username = addslashes($row['username']);
$port     = (int)$row['port'];
$SERVER_IP = "26.114.37.166";

$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

function hex_to_rgb_unit($hex) {
    $hex = ltrim($hex, '#');
    return [
        round(hexdec(substr($hex,0,2))/255,3),
        round(hexdec(substr($hex,2,2))/255,3),
        round(hexdec(substr($hex,4,2))/255,3)
    ];
}

$h  = hex_to_rgb_unit($user['headcolor']);
$t  = hex_to_rgb_unit($user['torsocolor']);
$la = hex_to_rgb_unit($user['leftarmcolor']);
$ra = hex_to_rgb_unit($user['rightarmcolor']);
$ll = hex_to_rgb_unit($user['leftlegcolor']);
$rl = hex_to_rgb_unit($user['rightlegcolor']);

$stmt = $db->prepare("
    SELECT c.type, c.filename
    FROM wearing w
    JOIN catalog c ON c.id = w.itemid
    WHERE w.userid = ?
    ORDER BY w.id ASC
");
$stmt->execute([$userId]);
$wearing = $stmt->fetchAll(PDO::FETCH_ASSOC);

header("Content-Type: text/plain");
$hatIndex = 1;

echo <<<LUA
local playername = "$username"

local Visit = game:service("Visit")
local Players = game:service("Players")
local NetworkClient = game:service("NetworkClient")

local function waitForCharacter(Character)
    local parts = {"Head","Torso","Left Arm","Right Arm","Left Leg","Right Leg"}
    for _,p in pairs(parts) do
        while not Character:FindFirstChild(p) do
            wait()
        end
    end
end

local function die(err)
    game:SetMessage(err)
    wait(math.huge)
end

local function onConnectionRejected()
    game:SetMessage("This game is not available. Please try another")
end

local function onConnectionFailed(_, id, reason)
    game:SetMessage("Failed to connect (ID=" .. id .. ", " .. reason .. ")")
end

local function onConnectionAccepted(peer, replicator)
    local worldReceiver = replicator:SendMarker()
    local received = false
    worldReceiver.Received:connect(function() received = true end)
    game:SetMessageBrickCount()
    while not received do
        workspace:ZoomToExtents()
        wait(0.5)
    end
    game:SetMessage("Requesting character")
    replicator:RequestCharacter()
    wait(2)
    game:ClearMessage()
end

NetworkClient.ConnectionAccepted:connect(onConnectionAccepted)
NetworkClient.ConnectionRejected:connect(onConnectionRejected)
NetworkClient.ConnectionFailed:connect(onConnectionFailed)

game:SetMessage("Connecting to Server")

local success, err = pcall(function()
    local player = Players.LocalPlayer
    if not player then
        player = Players:CreateLocalPlayer($userId)
        player.Name = playername
        player.userId = $userId
    end

    player.CharacterAdded:connect(function(Character)
        waitForCharacter(Character)

        -- Colores del body
        Character.Head.Color = Color3.new({$h[0]},{$h[1]},{$h[2]})
        Character.Torso.Color = Color3.new({$t[0]},{$t[1]},{$t[2]})
        Character["Left Arm"].Color = Color3.new({$la[0]},{$la[1]},{$la[2]})
        Character["Right Arm"].Color = Color3.new({$ra[0]},{$ra[1]},{$ra[2]})
        Character["Left Leg"].Color = Color3.new({$ll[0]},{$ll[1]},{$ll[2]})
        Character["Right Leg"].Color = Color3.new({$rl[0]},{$rl[1]},{$rl[2]})

LUA;

foreach ($wearing as $w) {
    $url = "http://bloxrl.lol".$w['filename'];

    if ($w['type']==='shirt') {
        echo <<<LUA
        local s = Instance.new("Shirt", Character)
        s.ShirtTemplate = "$url"

LUA;
    }
    
    if ($w['type']==='pants') {
        echo <<<LUA
        local p = Instance.new("Pants", Character)
        p.PantsTemplate = "$url"

LUA;
    }
    if ($w['type']==='tshirt') {
        echo <<<LUA
        local TShirt = Instance.new("Decal")
        TShirt.Parent = Character.Torso
        TShirt.Texture = "$url"

LUA;
    }
    if ($w['type']==='face') {
        echo <<<LUA
        local f = Character.Head:FindFirstChild("face")
        if f then f.Texture = "$url" end

LUA;
    }
}

echo <<<LUA
    end)

    dofile("http://bloxrl.lol/Game/FixAssetLinks.lua")
    NetworkClient:connect("$SERVER_IP", $port, 0)
end)

if not success then
    die(err)
end
LUA;
