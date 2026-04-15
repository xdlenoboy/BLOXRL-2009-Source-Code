<?php
require($_SERVER['DOCUMENT_ROOT'].'/maincore/config.php');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) exit("return function() end");

$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) exit("return function() end");

function hex_to_rgb_unit($hex) {
    if (!$hex) return [0.8,0.8,0.8];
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
$stmt->execute([$id]);
$wearing = $stmt->fetchAll(PDO::FETCH_ASSOC);

header("Content-Type: text/plain");
$hatIndex = 1;

echo <<<LUA
return function(Character)

    local function waitFor(part)
        while not Character:FindFirstChild(part) do wait() end
        return Character:FindFirstChild(part)
    end

    local Head = waitFor("Head")
    local Torso = waitFor("Torso")

    Head.Color = Color3.new({$h[0]},{$h[1]},{$h[2]})
    Torso.Color = Color3.new({$t[0]},{$t[1]},{$t[2]})
    waitFor("Left Arm").Color  = Color3.new({$la[0]},{$la[1]},{$la[2]})
    waitFor("Right Arm").Color = Color3.new({$ra[0]},{$ra[1]},{$ra[2]})
    waitFor("Left Leg").Color  = Color3.new({$ll[0]},{$ll[1]},{$ll[2]})
    waitFor("Right Leg").Color = Color3.new({$rl[0]},{$rl[1]},{$rl[2]})

LUA;

foreach ($wearing as $w) {
    $url = "http://26.73.111.246".$w['filename'];

    if ($w['type'] === 'hat') {
        echo <<<LUA
    local Hat$hatIndex = game:GetObjects("$url")[1]
    if Hat$hatIndex and Hat$hatIndex:FindFirstChild("Handle") then
        Hat$hatIndex.Parent = Character

        local weld = Instance.new("Weld")
        weld.Part0 = Head
        weld.Part1 = Hat$hatIndex.Handle
        weld.C0 = CFrame.new()
        weld.C1 = Hat$hatIndex.AttachmentPoint or CFrame.new()
        weld.Parent = Head
    end

LUA;
        $hatIndex++;
    }

    if ($w['type'] === 'shirt') {
        echo <<<LUA
    local s = Instance.new("Shirt", Character)
    s.ShirtTemplate = "$url"

LUA;
    }

    if ($w['type'] === 'pants') {
        echo <<<LUA
    local p = Instance.new("Pants", Character)
    p.PantsTemplate = "$url"

LUA;
    }

    if ($w['type'] === 'tshirt') {
        echo <<<LUA
    local d = Instance.new("Decal", Torso)
    d.Texture = "$url"
    d.Face = Enum.NormalId.Front

LUA;
    }

    if ($w['type'] === 'face') {
        echo <<<LUA
    local f = Head:FindFirstChild("face")
    if f then f.Texture = "$url" end

LUA;
    }
}

echo <<<LUA
end
LUA;
