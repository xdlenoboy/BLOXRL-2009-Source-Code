<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/config.php');

require_once("RCCServiceSoap08.php");

$RCCServiceSoap = new RCCServiceSoap08("127.0.0.1", 64989, "roblox.com", true);

$script = '
local plr = game.Players:CreateLocalPlayer(0)
plr:LoadCharacter()

repeat wait() until plr.Character and plr.Character:FindFirstChild("Head")
local char = plr.Character

char.Torso.BrickColor = BrickColor.new("Bright blue")
char["Left Arm"].BrickColor = BrickColor.new("Light orange")
char["Right Arm"].BrickColor = BrickColor.new("Light orange")
char["Left Leg"].BrickColor = BrickColor.new("Bright blue")
char["Right Leg"].BrickColor = BrickColor.new("Bright blue")
char.Head.BrickColor = BrickColor.new("Pastel brown")


b64 = game:GetService("ThumbnailGenerator"):Click("PNG", 512, 512, true)
return b64
';

try {
    $execute = $RCCServiceSoap->execScript($script, "leno", 0.1);

    echo $execute;
} catch (Exeption $e) {
    exit("failed to render: " . $e);
}
?>
