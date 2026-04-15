<?php
$adq = $db->query("
    SELECT * FROM ads
     WHERE status='running' AND moderation='accepted' AND type='normal'
    ORDER BY RAND()
    LIMIT 1
");

if ($adq->rowCount() > 0):
$ad = $adq->fetch(PDO::FETCH_ASSOC);
?>
<div style="text-align:center;margin:10px 0;">
    <div style="display:inline-block;position:relative;">
        <a href="<?=$ad['adurl']?>" title="<?=htmlspecialchars($ad['adtitle'])?>">
            <img src="<?=$ad['adimg']?>" width="728" height="90" style="border:1px solid #000;">
        </a>
        <a href="javascript:alert('Not implemented');"
           style="position:absolute;bottom:0;right:0;
           font-family:Verdana;font-size:10px;color:blue;">
           [ feedback ]
        </a>
    </div>
</div>
<?php endif; ?>
