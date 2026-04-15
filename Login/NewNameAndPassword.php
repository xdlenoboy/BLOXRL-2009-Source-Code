<?php
require_once $_SERVER["DOCUMENT_ROOT"]."/maincore/config.php";
require_once $_SERVER["DOCUMENT_ROOT"]."/ReCaptcha.php";
if (isset($_USER['id'])) {
    die("<center>Logged in as <b>" . htmlspecialchars($_USER['username']) . "</b></center>");
}


if (!registrationsOpen($db)) {
    die(<<<HTML
<!DOCTYPE html>
<html>
<head>
    <title>Registrations Closed - $sitename</title>
    <link rel="stylesheet" type="text/css" href="/CSS/AllCSS.css">
</head>
<body>
    <div id="Container">
  <div id="Header">
    <div id="Banner">
      <div id="Options"><div id="Settings"></div></div>
      <div id="Logo">
        <a href="/Default.aspx">
          <img  style="width:257px;height:67px;" src="/images/bloxrllogo1.png" border="0">
        </a>
      </div>
    </div>
  </div>
    <div style="margin: 150px auto; width: 500px; border: black thin solid; padding: 22px;">
        <strong>
            <p>Registration is currently closed. Check back soon!</p>
            <p>Join the discord server to see when the register is open!</p>
            <p>The discord server is
                <a href="">
                    here
                </a> 
            ,thank you for your patience!
            </p>
        </strong>
    </div>
</body>
</html>
<center>
<div id="Footer">
    <hr>
    <div class="FooterNav">
        <a id="ctl00_rbxFooter_PrivacyHyperLink" href="/info/Privacy.aspx"><b>Privacy Policy</b></a>
     
        &nbsp;|&nbsp; 
        <a id="ctl00_rbxFooter_ContactHyperLink" href="mailto:support@blxrl.xyz">Contact Us</a>
        &nbsp;|&nbsp;
        <a id="ctl00_rbxFooter_AboutHyperLink" href="/info/About.aspx">About Us</a>
        &nbsp;|&nbsp;
        <a id="ctl00_rbxFooter_FreeGamesHyperLink" href="/Games.aspx">Free Games</a>
        &nbsp;|&nbsp;
        <a id="ctl00_rbxFooter_DMCAHyperLink" href="/info/DMCA.aspx">DMCA</a>
        &nbsp;|&nbsp;
        <a id="ctl00_rbxFooter_DMCAHyperLink" href="/info/status.aspx">Status</a>
    </div>

    <hr>
    <p class="Legalese">
     
       
	 $sitename, "$motto", characters, logos, names, and all related indicia are trademarks of <a id="ctl00_rbxFooter_hlRobloxCorporation" href="/info/About.aspx">$corporation</a>, ©2009. Patents pending.
        <br>
		$sitename is not sponsored, authorized or endorsed by any producer of plastic building bricks, including The LEGO Group, MEGA Brands, and K'Nex,<br> and no resemblance to the products of these companies is intended.<br>Use of this site signifies your acceptance of the <a id="ctl00_rbxFooter_hlTermsOfService" href="/info/TermsOfService.aspx">Terms and Conditions</a>.
        <br>
         Based of January 2009 :D Owned By lenop
     <br>
    </p>
</div>
</center>
HTML
    );
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

$turnstile_secret = "0x4AAAAAACbTHyOp2E6GNtFip9jUrbVw00A";

if (!isset($_POST['cf-turnstile-response'])) {
    $error = "Captcha verification failed.";
} else {
    $turnstile_response = $_POST['cf-turnstile-response'];

    $verify = file_get_contents("https://challenges.cloudflare.com/turnstile/v0/siteverify", false, stream_context_create([
        'http' => [
            'method'  => 'POST',
            'header'  => "Content-type: application/x-www-form-urlencoded",
            'content' => http_build_query([
                'secret' => $turnstile_secret,
                'response' => $turnstile_response,
                'remoteip' => $_SERVER['REMOTE_ADDR']
            ])
        ]
    ]));

    $captcha_result = json_decode($verify);

    if (!$captcha_result->success) {
        $error = "Captcha verification failed. Please try again.";
    }
}
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $invite_key = isset($_POST['invitekey']) ? strtoupper(trim($_POST['invitekey'])) : '';

    if (!$username || !$email || !$password || !$confirm_password || !$invite_key) {
        $error = "Please fill out all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strlen($username) < 3 || strlen($username) > 20) {
        $error = "Username must be 3-20 characters.";
    } elseif (preg_match('/[^a-zA-Z0-9]/', $username)) {
        $error = "Username contains invalid characters.";
    }

    

    if (!$error) {
        $stmt = $db->prepare("SELECT * FROM invite_keys WHERE invite_key = :key LIMIT 1");
        $stmt->execute([':key' => $invite_key]);
        $key_data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$key_data) {
            $error = "Invalid invite key.";
        } elseif ($key_data['used'] == 1) {
            $error = "That invite key has already been used.";
        } else {
            $stmt = $db->prepare("SELECT id FROM users WHERE username = :username OR email = :email");
            $stmt->execute([':username' => $username, ':email' => $email]);

            if ($stmt->fetch()) {
                $error = "Username or email already registered.";
            } else {

                $stmt = $db->prepare("INSERT INTO users (username, email, password) VALUES (:u, :e, :p)");
                $stmt->execute([
                    ':u' => $username,
                    ':e' => $email,
                    ':p' => password_hash($password, PASSWORD_BCRYPT)
                ]);

                $user_id = $db->lastInsertId();
                 copy(
    $_SERVER['DOCUMENT_ROOT'] . '/renders/render_user_0.png',
    $_SERVER['DOCUMENT_ROOT'] . '/renders/render_user_' . $user_id . '.png'
);

                $stmt = $db->prepare("UPDATE invite_keys SET used = 1 WHERE id = :id");
                $stmt->execute([':id' => $key_data['id']]);

                $welcome_title = "Dear Bloxrl User!";
                $welcome_body = "Hello {$username}! Welcome to BLOXRL — a private classic Roblox revival in development. We’re glad to have you here! Feel free to explore the site and customize your avatar.Have fun! The BLOXRL Team.";

                $stmt = $db->prepare("INSERT INTO messages (user_from, user_to, subject, content, readto, datesent) VALUES (:from, :to, :subj, :body, 0, NOW())");
                $stmt->execute([
                    ':from' => 1,
                    ':to' => $user_id,
                    ':subj' => $welcome_title,
                    ':body' => $welcome_body
                ]);

                header('Location: Default.aspx');
                exit;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title><?=$sitename?>: Register</title>
<link rel="stylesheet" type="text/css" href="/CSS/AllCSS.css?ver=4">
<link rel="Shortcut Icon" type="image/ico" href="<?=$favicon?>">
<meta charset="utf-8">
<meta name="author" content="Lenop">
<meta name="description" content="<?=$sitename?> is SAFE for kids! <?=$sitename?> is a FREE casual virtual world with fully constructible/desctructible environments and immersive physics. Build, battle, chat, or just hang out.">
<meta name="keywords" content="game, building, online, MMO, LEGO, Roblox clone">
<meta name="robots" content="all">
</head>

<body>
<div id="Container">
  <div id="Header">
    <div id="Banner">
      <div id="Options"><div id="Settings"></div></div>
      <div id="Logo">
        <a href="/Default.aspx">
          <img  style="width:257px;height:67px;" src="<?=$logo?>" border="0">
        </a>
      </div>
    </div>
  </div>
  
<div id="Registration">
    <div id="ctl00_cphRoblox_upAccountRegistration">
        <h2>Create a Free <?=$sitename?> Account</h2>
        <h3>Welcome to our really quick signup</h3>
        <form method="POST" action="">
            <center>
                <?php if ($error): ?>
                    <div style="color: red; font-weight: bold;"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
            </center>

            <div id="EnterUsername">
                <fieldset title="Choose a name for your <?=$sitename ?> character">
                    <legend>Choose a name for your <?=$sitename ?> character</legend>
                    <div class="Suggestion">
                        Use 3-20 alphanumeric characters: A-Z, a-z, 0-9, no spaces
                    </div>
                    <div class="UsernameRow">
                        <label for="ctl00_cphRoblox_UserName" class="Label">Character Name:</label>
                        <input name="username" type="text" id="ctl00_cphRoblox_UserName" tabindex="1" class="TextBox" required/>
                    </div>
                </fieldset>
            </div>

            <div id="EnterPassword">
                <fieldset title="Choose your <?=$sitename ?> password">
                    <legend>Choose your <?=$sitename ?> password</legend>
                    <div class="Suggestion">
                        Passwords must be at least 8 characters
                    </div>
                    <div class="PasswordRow">
                        <label for="ctl00_cphRoblox_Password" class="Label">Password:</label>
                        <input name="password" type="password" id="ctl00_cphRoblox_Password" tabindex="2" class="TextBox" required/>
                    </div>
                    <div class="ConfirmPasswordRow">
                        <label for="ctl00_cphRoblox_TextBoxPasswordConfirm" class="Label">Confirm Password:</label>
                        <input name="confirm_password" type="password" id="ctl00_cphRoblox_TextBoxPasswordConfirm" tabindex="3" class="TextBox" required/>
                    </div>
                </fieldset>
            </div>

            <div id="EnterEmail">
                <fieldset title="Provide your email address">
                    <legend>Provide your email address</legend>
                    <div class="Suggestion">
                        This will allow you to recover a lost password
                    </div>
                    <div class="EmailRow">
                        <label for="ctl00_cphRoblox_TextBoxEMail" class="Label">Your Email:</label>
                        <input name="email" type="email" id="ctl00_cphRoblox_TextBoxEMail" tabindex="4" class="TextBox" required/>
                    </div>
                </fieldset>
            </div>

            <div id="EnterEmail">
                <fieldset title="Provide a BLOXRL invite key">
                    <legend>Provide a <?=$sitename?> invite key</legend>
                    <div class="Suggestion">
                        <?=$sitename2?> is a private revival in development!
                    </div>
                    <div class="EmailRow">
                        <label for="ctl00_cphRoblox_TextBoxInviteKey" class="Label">Invite Key:</label>
                        <input name="invitekey" type="text" id="ctl00_cphRoblox_TextBoxInviteKey" placeholder="BLOXRL-XXXX-XXXX-XXXX" tabindex="5" class="TextBox" required/>
                    </div>
                </fieldset>
            </div>

             <div id="EnterPassword">
  <fieldset title="Verification">
    <legend>Verification</legend>
    <div class="Suggestion">
      Robots cant play on <?=$sitename?>! Please complete the captcha to prove you are human.
    </div>
    <div class="Validators">
      <div></div>
      <div></div>
      <div></div>
      <div></div>
    </div>
     <div>
    <div class="cf-turnstile" data-sitekey="0x4AAAAAACbTH3AGTUJ6qPkk"></div>
    </div>
  </fieldset>
</div>

            <div class="Confirm">
                <input type="submit" value="Register" id="ctl00_cphRoblox_ButtonCreateAccount" tabindex="6" class="BigButton"/>
            </div>
        </form>
    </div>
</div>

<div id="Sidebars">
    <div id="AlreadyRegistered">
        <h3>Already Registered?</h3>
        <p>If you just need to login, go to the <a href="/Login/Default.aspx">Login</a> page.</p>
        <p>If you already registered but still need to download the game installer, go to <a href="/Install/Default.aspx">Download</a>.</p>
    </div>
    <div id="TermsAndConditions">
        <h3>Terms &amp; Conditions</h3>
        <p>Registration does not provide any guarantees of service.</p>
        <p><?=$sitename ?> will not share your email address with 3rd parties. See our <a id="ctl00_cphROBLOX_HyperLinkPrivacy" href="/info/Privacy.aspx" target="_blank">Privacy Policy</a> for details.</p></p>
        <a id="ctl00_cphROBLOX_hlTruste" href="" style="display:inline-block;width:140px;"><img src="/images/truste_seal_kids.gif" alt="" style="border-width:0px;"></a>
    </div>
</div>

<div id="ctl00_cphRoblox_ie6_peekaboo" style="clear: both"></div>

<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/footer.php');
?>
<script
  src="https://challenges.cloudflare.com/turnstile/v0/api.js"
  async
  defer
></script>
<title>
  <?=$sitename?>: Register
</title>
