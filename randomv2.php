<?php
$mensajes = [
    "now with more brickz!",
    "did you know BlockVerse was the first version of bloxrl?!",
    "100 nostalgia i guess!",
    "bricks are cool!",
    "this message is random!",
    "made with PHP and dreams!",
    "old roblocko",
    "classic things",
    "leno was here!",
    "feeling bloxxed today?",
    "hay algo de texto en tu spanish",
    "peace guys, peace",
    "did you know roblox go boing boing yes?",
    "teh epik duck is comming!1",
    "Hey lois i am a random message",
    "this is a random message, it could be anything!",
            "lol wut"
];

$mensaje_random = $mensajes[array_rand($mensajes)];
?>
<li><a href="/Default.aspx"><?php echo htmlspecialchars($mensaje_random); ?></a><br><br>
