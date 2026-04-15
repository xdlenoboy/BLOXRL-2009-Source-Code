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
        <a href="<?=$ad['adurl']?>" title="<?=htmlspecialchars($ad['adtitle'])?>">
            <img src="<?=$ad['adimg']?>" width="728" height="90">
        </a>
    </div>
</div>
<?php endif; ?>
