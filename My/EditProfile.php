<?php
require($_SERVER['DOCUMENT_ROOT'].'/maincore/header.php');

if (!isset($_USER['id'])) {
    echo "<div style='text-align:center;color:red;font-weight:bold;'>You must be logged in to edit your profile.</div>";
    require_once($_SERVER["DOCUMENT_ROOT"]."/main/footer.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $blurb = trim($_POST['ctl00$cphRoblox$tbBlurb'] ?? '');
    $theme = trim($_POST['theme'] ?? '');

    if (!empty($blurb)) {
        if (strlen($blurb) > 1000) {
            exit("Your blurb exceeds the maximum number of characters.");
        }
        $stmt = $db->prepare("UPDATE users SET description = ? WHERE id = ?");
        $stmt->execute([$blurb, $_USER['id']]);
    }

    if (!empty($theme)) {
        $stmt = $db->prepare("UPDATE users SET themes = ? WHERE id = ?");
        $stmt->execute([$theme, $_USER['id']]);
    }

      header("refresh:0");
    exit;
}
?>
<title>
  <?=$sitename?> - Edit Your Profile
</title>
<style>
#EditProfileContainer {
    background-color: #eeeeee;
    border: 1px solid #000;
    color: #555;
    margin: 0 auto;
    width: 620px;
}
fieldset {
    font-size: 1.2em;
    margin: 15px 0 0 0;
}
#EditProfileContainer #AgeGroup, 
#EditProfileContainer #ChatMode, 
#EditProfileContainer #PrivacyMode, 
#EditProfileContainer #EnterEmail, 
#EditProfileContainer #ResetPassword, 
#EditProfileContainer #Blurb, 
#Theme, 
#LogOut {
    margin: 0 auto;
    width: 60%;
}
.Suggestion {
    font-size: 0.9em;
    color: #333;
}
</style>

<div id="EditProfileContainer">
  <h2>Edit Profile</h2>
 <div id="EnterEmail">
            <fieldset title="Update Your Email Address">
                <legend>Update Your Email Address</legend>
                <div class="Suggestion">Click the button below to update your email address.</div>
                <div class="ResetPasswordRow">
                    &nbsp;<a>you cant do this rn</a>
                </div>
            </fieldset>
        </div>
        
  <div id="Blurb">
    <form action="" method="post">
      <fieldset title="Update your personal blurb">
        <legend>Update your personal blurb</legend>
        <div class="Suggestion">
          Describe yourself here (max. 1000 characters). Make sure not to provide any details that can be used to identify you outside <?=$sitename?>.
        </div>
        
        <div class="BlurbRow">
          <textarea name="ctl00$cphRoblox$tbBlurb" rows="3" cols="40" id="ctl00_cphRoblox_tbBlurb" tabindex="3" class="MultilineTextBox"><?=htmlspecialchars($_USER['description'])?></textarea>
        </div>
      </fieldset>

      <fieldset title="Choose a theme">
        <legend>Choose a theme</legend>
        <div class="Suggestion">
          This is used to customize your <?=$sitename?> experience. Can change images, logos, and your desired year!
        </div>
        <div class="AgeGroupRow">
          <table border="0">
          <tr>
    <td><input id="normal" type="radio" name="theme" value="Normal" <?php if($_USER['themes'] == "Normal" || empty($_USER['themes'])) { echo 'checked="checked"'; } ?> tabindex="1" /><label for="normal">Normal</label></td>
  </tr><tr>
    <td><input id="roblox2008" type="radio" name="theme" value="Roblox" <?php if($_USER['themes'] == "Roblox") { echo 'checked="checked"'; } ?> tabindex="1" /><label for="roblox2008">Roblox 2009</label></td>
  </tr><tr>
    <td><input id="nostro" type="radio" name="theme" value="nostro" <?php if($_USER['themes'] == "nostro") { echo 'checked="checked"'; } ?> tabindex="1" /><label for="nostro">Nostro</label></td>
  </tr><tr>
    <td><input id="hybridtheme" type="radio" name="theme" value="Hydra Theme" <?php if($_USER['themes'] == "Hydra Theme") { echo 'checked="checked"'; } ?> tabindex="1" /><label for="roblox2008">Hydra Theme</label></td>
    </tr><tr>
    <td><input id="roblox2008" type="radio" name="theme" value="Blockverse Theme" <?php if($_USER['themes'] == "Blockverse Theme") { echo 'checked="checked"'; } ?> tabindex="1" /><label for="roblox2008">BlockVerse</label></td>
     </tr><tr>
    <td><input id="goodblox" type="radio" name="theme" value="GoodBlox" <?php if($_USER['themes'] == "GoodBlox") { echo 'checked="checked"'; } ?> tabindex="1" /><label for="roblox2008">GoodBlox</label></td>
         </tr><tr>
    <td><input id="???" type="radio" name="theme" value="???" <?php if($_USER['themes'] == "???") { echo 'checked="checked"'; } ?> tabindex="1" /><label for="roblox2008">???</label></td>
         </tr><tr>
    <td><input id="lenoboy theme" type="radio" name="theme" value="Lenoboy Theme" <?php if($_USER['themes'] == "Lenoboy theme") { echo 'checked="checked"'; } ?> tabindex="1" /><label for="roblox2008">leno theme</label></td>
     </tr><tr>
    <td><input id="2009theme" type="radio" name="theme" value="2009theme" <?php if($_USER['themes'] == "2009theme") { echo 'checked="checked"'; } ?> tabindex="1" /><label for="roblox2008">2009 Real</label></td>
  </tr>
  </tr>
  </tr>
</table>
        </div>
      </fieldset>
        

      <div class="Buttons">
        <button type="submit" class="Button">Update</button>
        <a href="/User.php" class="Button">Cancel</a>
      </div>
    </form>
  </div>
</div>

<?php
require_once($_SERVER["DOCUMENT_ROOT"]."/maincore/foot.php");
?>
