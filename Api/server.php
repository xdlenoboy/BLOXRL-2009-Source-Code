<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/maincore/config.php';
header("Content-Type: text/plain");

$gameId = isset($_GET['gameid']) ? (int)$_GET['gameid'] : 0;
$port   = isset($_GET['port']) ? (int)$_GET['port'] : 0;

if ($gameId <= 0 || $port <= 0) {
    exit("-- invalid parameters");
}

$placeUrl = "http://bloxrl.lol/places/games/$gameId.rbxl";
$stmt = $db->prepare("SELECT max_players FROM games WHERE id=?");
$stmt->execute([$gameId]);
$maxPlayers = (int)$stmt->fetchColumn();

if ($maxPlayers <= 0) {
    $maxPlayers = 20;
}
?>

print("Starting server")

game:Load("<?= $placeUrl ?>")

Port = <?= $port ?>

local Players = game:GetService("Players")
local NetworkServer = game:GetService("NetworkServer")
local RunService = game:GetService("RunService")

local serverId = "<?= $gameId ?>_"..Port

game.Players.MaxPlayers = <?= $maxPlayers ?>

NetworkServer:Start(Port, 20)
RunService:Run()

print("Server started on port "..Port)

function onJoined(NewPlayer)

    print("Player joined: "..NewPlayer.userId)

    pcall(function()
        dofile("http://bloxrl.lol/Api/playerjoin.php?serverid="..serverId.."&userid="..NewPlayer.userId.."&r="..math.random(1,999999))
    end)

    NewPlayer:LoadCharacter(true)

    NewPlayer.CharacterAdded:connect(function(Character)

        repeat wait() until Character:FindFirstChild("Humanoid")

        print("Applying hats from server.php...")

<?php

$stmt = $db->query("
    SELECT w.userid, c.filename
    FROM wearing w
    JOIN catalog c ON c.id = w.itemid
    WHERE c.type = 'hat'
");

$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$grouped = [];
foreach ($rows as $row) {
    $grouped[$row['userid']][] = $row['filename'];
}

foreach ($grouped as $uid => $hats) {

    echo "        if NewPlayer.userId == $uid then\n";

    $index = 1;
    foreach ($hats as $file) {

        $url = "http://bloxrl.lol".$file;

        echo "
            local hat$index = game:GetObjects(\"$url\")[1]
            if hat$index then
                hat$index.Parent = Character
            end
        ";

        $index++;
    }

    echo "        end\n";
}
?>
<?php
$stmt = $db->query("
    SELECT w.userid, c.filename
    FROM wearing w
    JOIN catalog c ON c.id = w.itemid
    WHERE c.type = 'head'
");

$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$grouped = [];
foreach ($rows as $row) {
    $grouped[$row['userid']][] = $row['filename'];
}

foreach ($grouped as $uid => $heads) {

    echo "        if NewPlayer.userId == $uid then\n";

    foreach ($heads as $file) {

        $url = "http://bloxrl.lol".$file;

        echo "
            if Character and Character:FindFirstChild('Head') then

                local mesh = Character.Head:FindFirstChild('Mesh')
                if mesh then
                    mesh:Remove()
                end

                local head = game:GetObjects(\"$url\")[1]
                if head then
                    head.Parent = Character.Head
                end

            end
        ";
    }

    echo "        end\n";
}
?>

        local humanoid = Character:FindFirstChild("Humanoid")
        if humanoid then
            humanoid.Died:connect(function()
                wait(5)
                if NewPlayer then
                    NewPlayer:LoadCharacter(true)
                end
            end)
        end

    end)

end

Players.PlayerAdded:connect(onJoined)

Players.PlayerRemoving:connect(function(player)

    pcall(function()
        dofile("http://bloxrl.lol/Api/playerleave.php?serverid="..serverId.."&userid="..player.userId.."&r="..math.random(1,999999))
    end)

end)

print("Ready for players")

local commands = {";ec"}

function onChatted(msg, speaker)
    msg = string.lower(msg)

    for i = 1, #commands do
        if msg == commands[i] then
            if speaker.Character and speaker.Character:FindFirstChild("Humanoid") then
                local hum = speaker.Character.Humanoid
                if hum.Health > 0 then
                    hum.Health = 0
                end
            end
        end
    end
end

Players.PlayerAdded:connect(function(player)
    player.Chatted:connect(function(msg)
        onChatted(msg, player)
    end)
end)