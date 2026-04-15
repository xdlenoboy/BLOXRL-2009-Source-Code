<?php
$adq = $db->query("
    SELECT * FROM ads
    WHERE status='running' AND moderation='accepted' AND type='300x250'
    ORDER BY RAND()
    LIMIT 1
");

if ($adq->rowCount() > 0):
$ad = $adq->fetch(PDO::FETCH_ASSOC);
?>

<div style="position:relative;width:300px;height:250px;">

<iframe
title="<?=htmlspecialchars($ad['adtitle'])?>"
id="ctl00_cph<?=$sitename?>_LargeRectAd_AsyncAdIFrame"
scrolling="no"
frameborder="0"
allowtransparency="true"
src="<?=htmlspecialchars($ad['adimg'])?>"
width="300"
height="250">
</iframe>

<a href="<?=htmlspecialchars($ad['adurl'])?>"
target="_blank"
style="position:absolute;top:0;left:0;width:300px;height:250px;z-index:5;">
</a>

</div>

<a id="ctl00_cph<?=$sitename?>_LargeRectAd_ReportAdButton"
title="click to give feedback on an ad"
class="BadAdButton"
href="javascript:alert('Not implemented');">[ feedback ]</a>

<?php endif; ?>