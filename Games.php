<?php
require_once("maincore/header.php");

error_reporting(E_ALL);
ini_set("display_errors", 1);

$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 15;
$offset = ($page - 1) * $perPage;

$totalStmt = $db->query("SELECT COUNT(*) FROM games");
$totalGames = (int)$totalStmt->fetchColumn();
$totalPages = max(1, ceil($totalGames / $perPage));

$sql = "
SELECT g.*, u.username, COUNT(sp.userid) AS players_online
FROM games g
JOIN users u ON u.id = g.creatorid
LEFT JOIN serverplayers sp ON sp.serverid = g.id
GROUP BY g.id
ORDER BY players_online DESC, g.created DESC
LIMIT :limit OFFSET :offset";

$stmt = $db->prepare($sql);
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$games = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<style>#GamesContainer {
  font-family:Verdana,Sans-Serif;
}
#GamesContainer h2 {
  font-family:Verdana,Sans-Serif;
  font-size:2.5em;
  font-weight:normal;
  line-height:1em;
  margin:0;
  padding:0;
}
#GamesContainer h4 {
  font-family:Verdana,Sans-Serif;
  font-size:1.3em;
  font-weight:normal;
  letter-spacing:.1em;
  line-height:1em;
  margin:15px 0;
  padding:0;
}
#GamesContainer ul {
  font-family:Verdana,Sans-Serif;
  list-style:none;
  margin:10px 0 30px 0;
  padding-left:0;
}
#GamesContainer ul li {
  font-family:Verdana,Sans-Serif;
  margin-bottom:.5em;
}
#GamesContainer ul a {
  font-size:1.1em;
}
#GamesContainer .DisplayFilters {
  width:175px;
}
#GamesContainer #Games {
  float:left;
  padding-bottom:10px;
  padding-left:0;
  padding-right:0;
  width:560px;
}
#GamesContainer .Ads_WideSkyscraper {
  border:solid 1px #000;
  float:right;
  text-align:right;
  width:160px;
}
#GamesContainer #Games .HeaderPager,
#GamesContainer #Games .FooterPager {
  margin:0 24px 0 0;
  padding:2px 0;
  text-align:right;
}
#GamesContainer #Games .HeaderPager {
  margin-bottom:10px;
}
#GamesContainer #Games .HeaderPager .Label,
#GamesContainer #Games .FooterPager .Label {
  font-size:1em;
  vertical-align:middle;
}
#GamesContainer .Game {
  margin:0 10px 15px 10px;
  vertical-align:top;
  width:162px;
}
#GamesContainer .Game .GameThumbnail {
  border:solid 1px #000;
  width:160px;
  height:100px;
  text-align:center;
}
#GamesContainer .Game .GameDetails {
  font-family:Verdana,Sans-Serif;
  overflow:hidden;
  padding:2px 0 6px 0;
  width:152px;
}
#GamesContainer .GameName a {
  font-size:.9em;
  font-weight:bold;
  line-height:1.5em;
  vertical-align:top;
}
.GamesBullet {
  padding-right:3px;
}
#GamesContainer .Label,
#GamesContainer .Detail,
#GamesContainer .DetailHighlighted {
  font-size:.8em;
}
#GamesContainer .DetailHighlighted {
  color:Red;
  font-weight:bold;
}
#GamesContainer .GamesDisplaySet {
  float:left;
  font-family:Comic Sans MS,Arial,Sans-Serif;
  font-size:1.5em;
}</style>
<?php require_once $_SERVER["DOCUMENT_ROOT"]."/maincore/thingy.php"; ?>
<title>Games - <?=$sitename?></title>
<div id="GamesContainer">
     
<div id="ctl00_cphRoblox_rbxGames_GamesContainerPanel">
	
    <div class="DisplayFilters">
	    <h2>Games&nbsp;<a id="ctl00_cphRoblox_rbxGames_hlNewsFeed" href=""><img src="/images/feed-icons/feed-icon-14x14.png" border="0"></a></h2>
	    <div id="BrowseMode">
		    <h4>Browse</h4>
		    <ul>
			    <li><img id="ctl00_cphRoblox_rbxGames_MostPopularBullet" class="GamesBullet" src="/images/games_bullet.png" border="0"><a id="ctl00_cphRoblox_rbxGames_hlMostPopular" href=""><b>Most Popular</b></a></li>
			    <li><a id="ctl00_cphRoblox_rbxGames_hlRecentlyUpdated" href="">Recently Updated</a></li>
			    <li><a id="ctl00_cphRoblox_rbxGames_hlFeatured" href="">Featured Games</a></li>
		    </ul>
	    </div>
	    <div id="ctl00_cphRoblox_rbxGames_pTimespan">
		
		    <div id="Timespan">
			    <h4>Time</h4>
			    <ul>
				    <li><img id="ctl00_cphRoblox_rbxGames_TimespanNowBullet" class="GamesBullet" src="/images/games_bullet.png" border="0"><a id="ctl00_cphRoblox_rbxGames_hlTimespanNow" href=""><b>Now</b></a></li>
				    <li><a id="ctl00_cphRoblox_rbxGames_hlTimespanPastDay" href="">Past Day</a></li>
				    <li><a id="ctl00_cphRoblox_rbxGames_hlTimespanPastWeek" href="">Past Week</a></li>
				    <li><a id="ctl00_cphRoblox_rbxGames_hlTimespanPastMonth" href="">Past Month</a></li>
				    <li><a id="ctl00_cphRoblox_rbxGames_hlTimespanAllTime" href="">All-time</a></li>
			    </ul>
		    </div>
	    
	</div>
    </div>
	 <div id="Games">
                <span id="ctl00_cphRoblox_rbxGames_lGamesDisplaySet" class="GamesDisplaySet">Most Popular (Now)</span>
			    <div id="ctl00_cphRoblox_rbxGames_HeaderPagerPanel" class="HeaderPager">
				    <span class="Label">
<?php if ($page > 1): ?>
    <a href="?page=<?=$page-1?>">« Previous</a>
<?php endif; ?>

&nbsp; Page <?=$page?> of <?=$totalPages?> &nbsp;

<?php if ($page < $totalPages): ?>
    <a href="?page=<?=$page+1?>">Next »</a>
<?php endif; ?>
</span>

				</div>
			    <table id="ctl00_cphRoblox_rbxGames_dlGames" width="550" cellspacing="0" border="0" align="Center">
                    
<table width="550" cellspacing="0" align="center">
<tbody>
<?php
$i = 0;
foreach ($games as $g):

    if ($i % 3 == 0) echo "<tr>";

?>
<?php
    $thumb = "/Thumbs/Places/".$g['id'].".png";
    if (!file_exists($_SERVER['DOCUMENT_ROOT'].$thumb)) {
        $thumb = "/images/unavail.png";
    }
?>
<?php
$genre = strtolower($g['genres']);

$allowedGenres = [
    'classic',
    'adventure',
    'city',
    'pirate',
    'lol',
    'castle',
    'modernmilitary',
    'cthulu'
];

if (!in_array($genre, $allowedGenres)) {
    $genre = 'default';
}

$genreImage = "/images/gamegenre/" . $genre . ".png";
?>
<td class="Game" valign="top">
    <div class="GameThumbnail">
        <a href="/PlaceItem.aspx?ID=<?=$g['id']?>">
            <img src="<?=$thumb?>?r=<?=rand()?>" width="160" height="100">
        </a>
    </div>

    <div class="GameDetails">
        <div class="GameName">
            <a href="/PlaceItem.aspx?ID=<?=$g['id']?>" ><img src="<?=$genreImage?>" width="14" height="14"> <?=htmlentities($g['name'])?></a>
        </div>

<div class="GameLastUpdate"><span class="Label">Updated:</span> <span class="Detail">idkxd</span></div>
                                            <div class="GameCreator"><span class="Label">Creator:</span> <span class="Detail"><a id="ctl00_cphRoblox_rbxGames_dlGames_ctl00_hlCreator" href="/User.aspx?ID=<?=$g['creatorid']?>"><?=htmlentities($g['username'])?></a></span></div>
                                            <div class="GameFavorites"><span class="Label">Favorited:</span> <span class="Detail">0 times</span></div>
                                            <div class="GamePlays"><span class="Label">Played:</span> <span class="Detail">1 times</span></div>
                                            
                                                <?php
$playerStmt = $db->prepare("
SELECT COUNT(*) 
FROM serverplayers 
WHERE serverid = ?
");
$playerStmt->execute([$g['id']]);
$playersOnline = (int)$playerStmt->fetchColumn();
?>

<?php if($playersOnline > 0){ 
    $text = $playersOnline == 1 ? "player" : "players";
?>
<div class="GameCurrentPlayers">
    <span class="DetailHighlighted"><?=$playersOnline?> <?=$text?> online</span>
</div>
<?php } ?>
    </div>
</td>
<?php
    $i++;
    if ($i % 3 == 0) echo "</tr>";
endforeach;

if ($i % 3 != 0) echo "</tr>";
?>
</tbody>
</table>
          <div class="FooterPager">
    <span class="Label">
        <?php if ($page > 1): ?>
            <a href="?page=<?=$page-1?>">« Previous</a>
        <?php endif; ?>

        &nbsp; Page <?=$page?> of <?=$totalPages?> &nbsp;

        <?php if ($page < $totalPages): ?>
            <a href="?page=<?=$page+1?>">Next »</a>
        <?php endif; ?>
    </span>
</div>

    <div style="clear: both;"></div>
</div>

<?php require_once $_SERVER["DOCUMENT_ROOT"]."/maincore/foot.php"; ?>
