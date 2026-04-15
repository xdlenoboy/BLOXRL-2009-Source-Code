<?php
require_once $_SERVER["DOCUMENT_ROOT"].'/maincore/config.php';

$allowed = ["renderThumb"];

$type = $_GET['script'] ?? '';

if (!in_array($type, $allowed)) {
    die("Invalid script");
}

if ($type === "renderThumb") {

    $output = "renders/test.png";

    $script = <<<LUA
print("Rendering thumbnail")

local tg = game:GetService("ThumbnailGenerator")
tg:Click("$output")
LUA;
}

$RCCServiceSoap->execScript($script, "THUMBJOB", 10);

echo "Render job sent.<br>";
echo "<img src='/$output'>";
