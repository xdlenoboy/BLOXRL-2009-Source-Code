<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/config.php');

$client_id = '1427076386006241334';
$redirect_uri = "https://bloxrl.lol/discord/discord_callback.php";
$scopes = 'identify';

$discord_oauth_url = "https://discord.com/api/oauth2/authorize?response_type=code&client_id={$client_id}&scope={$scopes}&redirect_uri=" . urlencode($redirect_uri);

header("Location: $discord_oauth_url");
exit;
?>