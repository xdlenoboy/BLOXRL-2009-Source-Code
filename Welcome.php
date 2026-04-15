<?php
session_start();
require_once(__DIR__ . "/maincore/config.php");

$_SESSION['errors'] = $_SESSION['errors'] ?? [];

if ($loggedin === true) {
    header("Location: /Default.aspx");
    exit;
}

if (
    isset($_POST['ctl00$cphRoblox$lRobloxLogin$UserName']) &&
    isset($_POST['ctl00$cphRoblox$lRobloxLogin$Password'])
) {
    $query_username = trim($_POST['ctl00$cphRoblox$lRobloxLogin$UserName']);
    $query_password = trim($_POST['ctl00$cphRoblox$lRobloxLogin$Password']);

    if ($query_username === '' || $query_password === '') {
        $_SESSION['errors'][] = "Both fields are required!";
    } else {
        // search user frfr
        $stmt = $con->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->execute([':username' => $query_username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || !password_verify($query_password, $user['password'])) {
            $_SESSION['errors'][] = "Incorrect username or password!";
        } else {
            $sessKey = bin2hex(random_bytes(32));
            $stmt = $con->prepare("INSERT INTO sessions (sessKey, userId, created) VALUES (:s, :u, NOW())");
            $stmt->execute([':s' => $sessKey, ':u' => $user['id']]);
            setcookie("session_token", $sessKey, time() + (86400 * 7), "/");
            header("Location: /Default.aspx");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml" id="bloxrl-lol">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Language" content="en-us">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" type="image/png" href="<?=$favicon?>">
<link rel="shortcut icon" href="<?=$favicon?>">

    <link rel="stylesheet" type="text/css" href="<?=$stylecss?>?v=<?=rand(1,999999999)?>">
    <link rel="stylesheet" type="text/css" href="/CSS/tabs.css?v=<?=rand(1,999999999)?>">

    <meta name="author" content="Lenop">
    <meta name="description" content="<?=$sitename?> is a FREE casual virtual world with fully constructible/destructible 3D environments and immersive physics. Build, battle, chat, or just hang out.">
    <meta name="keywords" content="game, video game, building game, construction game, online game, LEGO game, MMO, bloxrl, old roblox">
    <meta name="robots" content="all">
   <meta property="og:image" content="https://bloxrl.lol/embed.png">
    <title>Welcome to <?=$sitename?>! - Login</title>
<style>
    body {
        font-family: "Segoe UI", Tahoma, sans-serif;
        background: url('/images/login.png?rand=<?php echo random_int(1,999999999999999999); ?>') no-repeat center center fixed;
        background-size: cover;
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        color: #ffffff;
    }

    #FrameLogin {
        width: 340px;
        padding: 30px;
        background: rgba(0, 0, 0, 0.55);
        backdrop-filter: blur(7px);
        border-radius: 14px;
        box-shadow: 0 0 25px rgba(0, 0, 0, 0.4);
        text-align: center;
    }

    #FrameLogin img {
        width: 160px;
        margin-bottom: 10px;
    }

    h3 {
        margin-top: 5px;
        font-size: 22px;
        font-weight: 600;
    }

    input[type="text"],
    input[type="password"] {
        width: 90%;
        padding: 10px;
        margin-top: 6px;
        margin-bottom: 15px;
        border: none;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.85);
        font-size: 15px;
        outline: none;
        transition: 0.2s ease-in-out;
    }

    input[type="text"]:focus,
    input[type="password"]:focus {
        background: white;
        box-shadow: 0 0 6px #55aaff;
    }

    input[type="submit"] {
        width: 90%;
        padding: 12px;
        margin-top: 10px;
        font-size: 15px;
        font-weight: bold;
        background: #2c2c2cff;
        border: none;
        border-radius: 8px;
        color: white;
        cursor: pointer;
        transition: 0.2s;
    }

    input[type="submit"]:hover {
        background: #000000ff;
    }

    .error-box {
        color: #ff6b6b;
        margin-bottom: 15px;
        font-size: 14px;
        font-weight: 500;
    }

    label {
        font-size: 14px;
        display: block;
        text-align: left;
        width: 90%;
        margin: 0 auto;
    }
</style>

<body>
    <form method="post" action="">
        <div id="FrameLogin">
            <img src="/images/bloxrllogo.png?rand=<?php echo random_int(1,999999999999999999); ?>" alt="Logo">

            <h3>Sign In</h3>

            <div class="error-box">
                <?php 
                    foreach($_SESSION['errors'] as $err) echo $err . "<br>";
                    $_SESSION['errors'] = [];
                ?>
            </div>

            <label>Username</label>
            <input type="text" name="ctl00$cphRoblox$lRobloxLogin$UserName">

            <label>Password</label>
            <input type="password" name="ctl00$cphRoblox$lRobloxLogin$Password">

            <input type="submit" value="Log In" name="ctl00$cphRoblox$lRobloxLogin$LoginButton">
        </div>
    </form>
</body>
