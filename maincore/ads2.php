<?php
$adq = $db->query("
    SELECT * FROM ads
    WHERE status='running' AND moderation='accepted' AND type='160x600'
    ORDER BY RAND()
    LIMIT 1

");

if ($adq->rowCount() > 0):
$ad = $adq->fetch(PDO::FETCH_ASSOC);
?>
<div style="text-align:center;margin:10px 0;">
        <a href="<?=$ad['adurl']?>" title="<?=htmlspecialchars($ad['adtitle'])?>">
            <img src="<?=$ad['adimg']?>" width="160" height="600" style="border:1px solid #000;">
        </a>
    </div>
</div>
<?php endif; ?>
