<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/maincore/header.php';

$ads = $db->prepare("
    SELECT * FROM ads
    WHERE creator_id = ?
    ORDER BY created_at DESC
");
$ads->execute([$_USER['id']]);
?>

<div id="Body" style="padding:20px;">
<h2>My Advertisements</h2>
<?php if ($ads->rowCount() == 0): ?>
    <center>No ads created.</center>
<?php else: ?>
<?php foreach ($ads as $ad): ?>
    <div style="border:1px solid #000;padding:10px;margin-bottom:10px;">
        <img src="<?=$ad['adimg']?>" width="728" height="90"><br>
        <b><?=$ad['adtitle']?></b><br>
        Status: <?=$ad['status']?> |
        Moderation: <?=$ad['moderation']?>
    </div>
<?php endforeach; ?>
<?php endif; ?>
</div>
