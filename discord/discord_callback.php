<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/header.php'); // para $_USER y $db

// 1️⃣ Configuración de tu Discord App
$client_id = '1427076386006241334';
$client_secret = '9NpJ88g5-3Szy2cjf6smOetGgOHPaIIU';
$redirect_uri = "https://{$sitedomain2}/discord/discord_callback.php";

// 2️⃣ Verificamos que llegue el 'code'
if (!isset($_GET['code'])) {
    die("Error: No code provided by Discord.");
}
$code = $_GET['code'];

// 3️⃣ Intercambiar código por access token
$token_url = "https://discord.com/api/oauth2/token";
$data = [
    'client_id' => $client_id,
    'client_secret' => $client_secret,
    'grant_type' => 'authorization_code',
    'code' => $code,
    'redirect_uri' => $redirect_uri,
    'scope' => 'identify'
];

$ch = curl_init($token_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/x-www-form-urlencoded"]);

$response = curl_exec($ch);
if(curl_errno($ch)){
    die("cURL Error: " . curl_error($ch));
}
curl_close($ch);

$token = json_decode($response, true);

// 4️⃣ Verificamos que recibimos el access_token
if (!isset($token['access_token'])) {
    die("Error fetching access token: " . htmlspecialchars(json_encode($token)));
}
$access_token = $token['access_token'];

// 5️⃣ Obtener info del usuario desde Discord
$ch = curl_init("https://discord.com/api/users/@me");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Authorization: Bearer $access_token"]);
$user_info = curl_exec($ch);
if(curl_errno($ch)){
    die("cURL Error: " . curl_error($ch));
}
curl_close($ch);

$discord_user = json_decode($user_info, true);

// 6️⃣ Verificamos que obtuvimos datos
if (!isset($discord_user['id'])) {
    die("Error fetching Discord user info: " . htmlspecialchars(json_encode($discord_user)));
}

// 7️⃣ Guardar en la tabla users
$stmt = $db->prepare("
    UPDATE users 
    SET discord_id = :did, 
        discord_username = :dname, 
        discord_verified = 'YES'
    WHERE id = :uid
");
$stmt->execute([
    ':uid' => $_USER['id'],
    ':did' => $discord_user['id'],
    ':dname' => $discord_user['username'] . '#' . $discord_user['discriminator']
]);

// 8️⃣ Redirigir a User.aspx
header("Location: /User.aspx");
exit;
?>
done