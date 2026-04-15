<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/config.php');

if (!isset($loggedin) || $loggedin === 'no') {
    header('Location: /Login/Default.aspx');
    exit;
}

if (isset($_USER['bantype']) && $_USER['bantype'] === 'None') {
    header('Location: /Default.aspx');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title><?=$sitename?>: u banned</title>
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
          <img style="width:257px;height:67px;" src="<?=$logo?>" border="0">
        </a>
      </div>
    </div>
  </div>

  <div id="Body">
    <div style="margin:150px auto;width:500px;border:black thin solid;padding:22px;">
      <h2>
        <?php
        switch($_USER['bantype']) {
            case '1dayban': echo 'Banned for 1 Day'; break;
            case '3dayban': echo 'Banned for 3 Days'; break;
            case '7dayban': echo 'Banned for 7 Days'; break;
            case '14dayban': echo 'Banned for 14 Days'; break;
            case 'Ban': echo 'Account Deleted'; break;
            case 'Reminder': echo 'Reminder'; break;
            case 'Warning': echo 'Warning'; break;
        }
        ?>
      </h2>

      <p>Our content monitors have determined that your behavior on <?=$sitename?> has violated our Terms of Service.</p>
      <p>Reported: <strong><?=htmlspecialchars($_USER['bandate'])?></strong></p>
      <p>Moderator Note: <strong><?=htmlspecialchars($_USER['bannote'])?></strong></p>
      <p>Please follow the <a href="http://wiki.roblox.com/index.php?title=Community_Guidelines"><?=$sitename?> Community Guidelines</a>.</p>

      <?php if (in_array($_USER['bantype'], ['1dayban','3dayban','7dayban','14dayban'])): ?>
        <p>
          Your account has been disabled for 
          <?php
            echo str_replace(
              ['1dayban','3dayban','7dayban','14dayban'],
              ['1 day','3 days','7 days','14 days'],
              $_USER['bantype']
            );
          ?>.
          You may re-activate it after:
          <strong><?=date('d/m/Y H:i:s A', $_USER['unbantime'])?></strong>
        </p>
      <?php endif; ?>

      <?php
      if (
        ($_USER['unbantime'] <= time() || 
        $_USER['bantype'] == 'Warning' || 
        $_USER['bantype'] == 'Reminder')
        && $_USER['bantype'] !== 'Ban'
      ) {
          echo "<a href='/api/reactivate_account.ashx'>Reactivate account</a>";
      }
      ?>
    </div>
  </div>

<?php require_once($_SERVER["DOCUMENT_ROOT"]."/maincore/foot.php"); ?>
</div>
</body>
</html>
