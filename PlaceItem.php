<?php
require $_SERVER['DOCUMENT_ROOT']."/maincore/header.php";
error_reporting(E_ALL);
ini_set("display_errors", 1);
$id = (int)($_GET['ID'] ?? 0);

$stmt = $db->prepare("SELECT * FROM games WHERE id=?");
$stmt->execute([$id]);
$game = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$game) {
    die("<script>alert('Game not found');location='/Games.aspx';</script>");
}

$creatorQ = $db->prepare("SELECT id, username FROM users WHERE id=?");
$creatorQ->execute([$game['creatorid']]);
$creator = $creatorQ->fetch();
$thumbPath = $_SERVER['DOCUMENT_ROOT']."/Thumbs/Places/".$game['id'].".png";
$thumbUrl  = file_exists($thumbPath)
    ? "/Thumbs/Places/".$game['id'].".png?rand=".rand()
    : "/images/unavail.png";

    $genreKey = strtolower($game['genres']);

$genreNames = [
    'classic'        => 'Classic',
    'adventure'      => 'Adventure',
    'city'           => 'Town and City',
    'pirate'         => 'Pirate',
    'lol'            => 'LOL',
    'castle'         => 'Medieval',
    'modernmilitary' => 'Modern Military',
    'cthulu'         => 'Horror'
];

$genreDisplay = $genreNames[$genreKey] ?? 'Unknown';
$genreImage   = "/images/gamegenre/" . ($genreNames[$genreKey] ? $genreKey : "default") . ".png";
?>



<div id="Body">


<style>
    #AdsPane { float: right; width: 160px; margin-left: 10px; }
  #ItemContainer #Thumbnail_Place {
  height: 230px;
  width: 420px;
  }
  .PlayGames {
  background-color: #ccc;
  border: dashed 1px Green;
  clear: left;
  color: Green;
  float: left;
  margin-top: 10px;
  padding: 10px 5px;
  text-align: center;
  width: 410px;
  }
  #ItemContainer #Actions, #ItemContainer #Actions_Place {
  background-color: #fff;
  border-bottom: dashed 1px #555;
  border-left: dashed 1px #555;
  border-right: dashed 1px #555;
  clear: left;
  float: left;
  padding: 5px;
  text-align: center;
  min-width: 0;
  position: relative;
  }
  #ItemContainer .CommentsContainer,
#ItemContainer .TabbedInfoContainer {
 margin:10px;
 margin-top:0;
 width:665px;
}
#ItemContainer .TabbedInfoContainer h3 {
 padding:5px;
}
#ItemContainer .CommentsContainer .HeaderPager,
#ItemContainer .CommentsContainer .FooterPager {
 padding:5px 0;
 text-align:right;
}
#ItemContainer .CommentsContainer .Comments {
 border:dashed 1px #555;
 overflow:hidden;
 width:663px;
}
#ItemContainer .CommentsContainer .Comment,
#ItemContainer .CommentsContainer .AlternateComment {
 padding:7px 10px;
}
#ItemContainer .CommentsContainer .Comment {
 background-color:#fff;
}
#ItemContainer .CommentsContainer .AlternateComment {
 background-color:#eee;
}
#ItemContainer .CommentsContainer .Commenter {
 float:left;
 width:110px;
}
#ItemContainer .CommentsContainer .Avatar {
 border:solid 1px #555;
 height:100px;
 width:100px;
}
#ItemContainer .CommentsContainer .Post {
 float:left;
}
#ItemContainer .CommentsContainer .Content {
 margin:10px 0;
 overflow:hidden;
}
#ItemContainer .CommentsContainer .PostAComment {
 margin:10px 0 0 0;
}
#ItemContainer .CommentsContainer .PostAComment .Buttons {
 margin:10px 0 0 0;
}
#ItemContainer .CommentsContainer .MultilineTextBox,
#ItemContainer .CommentsContainer textarea {
 min-height:0;
 width:400px;
}
 
  .ajax__tab_xp .ajax__tab_body,.ajax__tab_xp .ajax__tab_body_bottom,.ajax__tab_xp .ajax__tab_body_verticalleft,.ajax__tab_xp .ajax__tab_body_verticalright {
    background-color: #fff;
    font-family: verdana,tahoma,helvetica
}

.ajax__tab_plain .ajax__tab_body,.ajax__tab_plain .ajax__tab_header,.ajax__tab_plain .ajax__tab_inner,.ajax__tab_plain .ajax__tab_outer {
    text-align: center;
    vertical-align: middle
}

.ajax__tab_default .ajax__tab {
    display: block;
    float: left;
    height: 21px;
    margin-top: 1px
}

.ajax__tab_default .ajax__tab_header {
    white-space: normal!important
}

.ajax__tab_default .ajax__tab_inner,.ajax__tab_default .ajax__tab_outer {
    display: inline-block
}

.ajax__tab_default .ajax__tab_tab {
    display: inline-block;
    overflow: hidden;
    text-align: center;
    outline: 0
}

.ajax__tab_xp .ajax__tab_disabled {
    color: #a0a0a0;
    cursor: default
}

.ajax__tab_xp .ajax__tab_header {
    background-position: bottom;
    background-repeat: repeat-x;
    font-family: verdana,tahoma,helvetica;
    font-size: 11px
}

.ajax__tab_xp .ajax__tab_header:after,.ajax__tab_xp .ajax__tab_header:before {
    content: "";
    display: table
}

.ajax__tab_xp .ajax__tab_header:after {
    clear: both
}

.ajax__tab_xp .ajax__tab_header .ajax__tab_outer {
    background-position: right;
    background-repeat: no-repeat;
    height: 21px;
    padding-right: 4px
}

.ajax__tab_xp .ajax__tab_header .ajax__tab_inner {
    background-repeat: no-repeat;
    padding-left: 3px
}

.ajax__tab_xp .ajax__tab_header .ajax__tab_tab {
    background-repeat: repeat-x;
    margin: 0;
    padding: 4px
}

.ajax__tab_xp .ajax__tab_header .ajax__tab_hover .ajax__tab_outer {
    background-position: right;
    background-repeat: no-repeat;
    cursor: pointer
}

.ajax__tab_xp .ajax__tab_header .ajax__tab_hover .ajax__tab_inner {
    background-repeat: no-repeat;
    cursor: pointer
}

.ajax__tab_xp .ajax__tab_header .ajax__tab_hover .ajax__tab_tab {
    /*! background-repeat: repeat-x; */
    /*! cursor: pointer */
}

.ajax__tab_xp .ajax__tab_header .ajax__tab_active .ajax__tab_outer {
    background-position: right;
    background-repeat: no-repeat
}

.ajax__tab_xp .ajax__tab_header .ajax__tab_active .ajax__tab_inner {
    background-repeat: no-repeat
}

.ajax__tab_xp .ajax__tab_header .ajax__tab_active .ajax__tab_tab {
    background-repeat: repeat-x
}

.ajax__tab_xp .ajax__tab_body {
    border: 1px solid #999;
    border-top: 0;
    font-size: 10pt;
    padding: 8px
}

.ajax__tab_xp .ajax__tab_header_verticalleft .ajax__tab {
    float: none
}

.ajax__tab_xp .ajax__tab_header_verticalleft {
    background-position: right;
    background-repeat: repeat-y;
    font-family: verdana,tahoma,helvetica;
    font-size: 11px
}

.ajax__tab_xp .ajax__tab_header_verticalleft .ajax__tab_outer {
    background-position: right;
    background-repeat: no-repeat;
    height: 21px;
    padding-right: 4px
}

.ajax__tab_xp .ajax__tab_header_verticalleft .ajax__tab_inner {
    background-repeat: no-repeat;
    padding-left: 3px
}

.ajax__tab_xp .ajax__tab_header_verticalleft .ajax__tab_tab {
    background-repeat: repeat-x;
    margin: 0;
    padding: 4px
}

.ajax__tab_xp .ajax__tab_header_verticalleft .ajax__tab_hover .ajax__tab_outer {
    background-position: right;
    background-repeat: no-repeat;
    cursor: pointer
}

.ajax__tab_xp .ajax__tab_header_verticalleft .ajax__tab_hover .ajax__tab_inner {
    background-repeat: no-repeat;
    cursor: pointer
}

.ajax__tab_xp .ajax__tab_header_verticalleft .ajax__tab_hover .ajax__tab_tab {
    background-repeat: repeat-x;
    cursor: pointer
}

.ajax__tab_xp .ajax__tab_header_verticalleft .ajax__tab_active:not(:first-child) {
    margin-top: 1px
}

.ajax__tab_xp .ajax__tab_header_verticalleft .ajax__tab_active .ajax__tab_outer {
    background-position: right;
    background-repeat: no-repeat
}

.ajax__tab_xp .ajax__tab_header_verticalleft .ajax__tab_active .ajax__tab_inner {
    background-repeat: no-repeat
}

.ajax__tab_xp .ajax__tab_header_verticalleft .ajax__tab_active .ajax__tab_tab {
    background-repeat: repeat-x
}

.ajax__tab_xp .ajax__tab_body_verticalleft {
    border: 1px solid #999;
    border-left: 0;
    font-size: 10pt;
    padding: 8px
}

.ajax__tab_xp .ajax__tab_header_verticalright {
    background-position: left;
    background-repeat: repeat-y;
    font-family: verdana,tahoma,helvetica;
    font-size: 11px
}

.ajax__tab_xp .ajax__tab_header_verticalright .ajax__tab_outer {
    background-position: right;
    background-repeat: no-repeat;
    height: 21px;
    padding-right: 4px
}

.ajax__tab_xp .ajax__tab_header_verticalright .ajax__tab_inner {
    background-repeat: no-repeat;
    padding-left: 3px
}

.ajax__tab_xp .ajax__tab_header_verticalright .ajax__tab_tab {
    background-repeat: repeat-x;
    margin: 0;
    padding: 4px
}

.ajax__tab_xp .ajax__tab_header_verticalright .ajax__tab_hover .ajax__tab_outer {
    background-position: right;
    background-repeat: no-repeat;
    cursor: pointer
}

.ajax__tab_xp .ajax__tab_header_verticalright .ajax__tab_hover .ajax__tab_inner {
    background-repeat: no-repeat;
    cursor: pointer
}

.ajax__tab_xp .ajax__tab_header_verticalright .ajax__tab_hover .ajax__tab_tab {
    background-repeat: repeat-x;
    cursor: pointer
}

.ajax__tab_xp .ajax__tab_header_verticalright .ajax__tab_active {
    margin-top: 1px
}

.ajax__tab_xp .ajax__tab_header_verticalright .ajax__tab_active .ajax__tab_outer {
    background-position: right;
    background-repeat: no-repeat
}

.ajax__tab_xp .ajax__tab_header_verticalright .ajax__tab_active .ajax__tab_inner {
    background-repeat: no-repeat
}

.ajax__tab_xp .ajax__tab_header_verticalright .ajax__tab_active .ajax__tab_tab {
    background-repeat: repeat-x
}

.ajax__tab_xp .ajax__tab_body_verticalright {
    border: 1px solid #999;
    border-right: 0;
    font-size: 10pt;
    padding: 8px
}

.ajax__tab_xp .ajax__tab_header_bottom {
    background-position: top;
    background-repeat: repeat-x;
    font-family: verdana,tahoma,helvetica;
    font-size: 11px
}

.ajax__tab_xp .ajax__tab_header_bottom .ajax__tab_outer {
    background-position: right;
    background-repeat: no-repeat;
    height: 21px;
    padding-right: 4px
}

.ajax__tab_xp .ajax__tab_header_bottom .ajax__tab_inner {
    background-repeat: no-repeat;
    padding-left: 3px
}

.ajax__tab_xp .ajax__tab_header_bottom .ajax__tab_tab {
    background-repeat: repeat-x;
    height: 17px;
    margin: 0;
    padding: 0 4px 4px
}

.ajax__tab_xp .ajax__tab_header_bottom .ajax__tab_hover .ajax__tab_outer {
    background-position: right;
    background-repeat: no-repeat;
    cursor: pointer
}

.ajax__tab_xp .ajax__tab_header_bottom .ajax__tab_hover .ajax__tab_inner {
    background-repeat: no-repeat;
    cursor: pointer
}

.ajax__tab_xp .ajax__tab_header_bottom .ajax__tab_hover .ajax__tab_tab {
    background-repeat: repeat-x;
    cursor: pointer
}

.ajax__tab_xp .ajax__tab_header_bottom .ajax__tab_active .ajax__tab_outer {
    background-position: right;
    background-repeat: no-repeat
}

.ajax__tab_xp .ajax__tab_header_bottom .ajax__tab_active .ajax__tab_inner {
    background-repeat: no-repeat
}

.ajax__tab_xp .ajax__tab_header_bottom .ajax__tab_active .ajax__tab_tab {
    background-repeat: repeat-x
}

.ajax__tab_xp .ajax__tab_body_bottom {
    border: 1px solid #999;
    border-bottom: 0;
    font-size: 10pt;
    padding: 8px
}

.ajax__tab_plain .ajax__tab_outer {
    border: 2px solid #999
}

.ajax__tab_plain .ajax__tab_active .ajax__tab_outer {
    background: #ffffe1
}

.ajax__tab_xp .ajax__tab_header {
    background-image: url(/images/AjaxTabsNew/Tabs.Line.gif)
}

.ajax__tab_xp .ajax__tab_header .ajax__tab_outer {
    background-image: url(/images/AjaxTabsNew/Tabs.Right.gif)
}

.ajax__tab_xp .ajax__tab_header .ajax__tab_inner {
    background-image: url(/images/AjaxTabsNew/Tabs.Left.gif);
}

.ajax__tab_xp .ajax__tab_header .ajax__tab_tab {
    background-image: url(/images/AjaxTabsNew/Tabs.Background.gif);
}

.ajax__tab_xp .ajax__tab_header .ajax__tab_hover .ajax__tab_outer {
    /*! background-image: url(/images/AjaxTabsNew/Tabs.HoverRight.gif); */
}

.ajax__tab_xp .ajax__tab_header .ajax__tab_hover .ajax__tab_inner {
    /*! background-image: url(/images/AjaxTabsNew/Tabs.HoverLeft.gif) */
}

.ajax__tab_xp .ajax__tab_header .ajax__tab_hover .ajax__tab_tab {
    /*! background-image: url(/images/AjaxTabsNew/Tabs.Hover.gif); */
}

.ajax__tab_xp .ajax__tab_header .ajax__tab_active .ajax__tab_outer {
    background-image: url(/images/AjaxTabsNew/Tabs.ActiveRight.gif);
}

.ajax__tab_xp .ajax__tab_header .ajax__tab_active .ajax__tab_inner {
    background-image: url(/images/AjaxTabsNew/Tabs.ActiveLeft.gif);
}

.ajax__tab_xp .ajax__tab_header .ajax__tab_active .ajax__tab_tab {
    background-image: url(/images/AjaxTabsNew/Tabs.Active.gif);
}

.ajax__tab_xp .ajax__tab_header_verticalleft {
    background-image: url(/images/AjaxTabsNew/Tabs.Line.gif)
}

.ajax__tab_xp .ajax__tab_header_verticalleft .ajax__tab_outer {
    background-image: url(/images/AjaxTabsNew/Tabs.Right-VerticalLeft.gif)
}

.ajax__tab_xp .ajax__tab_header_verticalleft .ajax__tab_inner {
    background-image: url(/images/AjaxTabsNew/Tabs.Left-VerticalLeft.gif)
}

.ajax__tab_xp .ajax__tab_header_verticalleft .ajax__tab_tab {
    background-image: url(/images/AjaxTabsNew/Tabs.VerticalLeft.gif)
}

.ajax__tab_xp .ajax__tab_header_verticalleft .ajax__tab_hover .ajax__tab_outer {
    background-image: url(/images/AjaxTabsNew/Tabs.HoverRight-VerticalLeft.gif)
}

.ajax__tab_xp .ajax__tab_header_verticalleft .ajax__tab_hover .ajax__tab_inner {
    background-image: url(/images/AjaxTabsNew/Tabs.HoverLeft-VerticalLeft.gif)
}

.ajax__tab_xp .ajax__tab_header_verticalleft .ajax__tab_hover .ajax__tab_tab {
    background-image: url(/images/AjaxTabsNew/Tabs.Hover-VerticalLeft.gif)
}

.ajax__tab_xp .ajax__tab_header_verticalleft .ajax__tab_active .ajax__tab_outer {
    background-image: url(/images/AjaxTabsNew/Tabs.ActiveRight-VerticalLeft.gif)
}

.ajax__tab_xp .ajax__tab_header_verticalleft .ajax__tab_active .ajax__tab_inner {
    background-image: url(/images/AjaxTabsNew/Tabs.ActiveLeft-VerticalLeft.gif)
}

.ajax__tab_xp .ajax__tab_header_verticalleft .ajax__tab_active .ajax__tab_tab {
    background-image: url(/images/AjaxTabsNew/Tabs.Active-VerticalLeft.gif)
}

.ajax__tab_xp .ajax__tab_header_verticalright {
    background-image: url(/images/AjaxTabsNew/Tabs.Line.gif)
}

.ajax__tab_xp .ajax__tab_header_verticalright .ajax__tab_outer {
    background-image: url(/images/AjaxTabsNew/Tabs.Right-VerticalRight.gif)
}

.ajax__tab_xp .ajax__tab_header_verticalright .ajax__tab_inner {
    background-image: url(/images/AjaxTabsNew/Tabs.Left-VerticalRight.gif)
}

.ajax__tab_xp .ajax__tab_header_verticalright .ajax__tab_tab {
    background-image: url(/images/AjaxTabsNew/Tabs.VerticalRight.gif)
}

.ajax__tab_xp .ajax__tab_header_verticalright .ajax__tab_hover .ajax__tab_outer {
    background-image: url(/images/AjaxTabsNew/Tabs.HoverRight-VerticalRight.gif)
}

.ajax__tab_xp .ajax__tab_header_verticalright .ajax__tab_hover .ajax__tab_inner {
    background-image: url(/images/AjaxTabsNew/Tabs.HoverLeft-VerticalRight.gif)
}

.ajax__tab_xp .ajax__tab_header_verticalright .ajax__tab_hover .ajax__tab_tab {
    background-image: url(/images/AjaxTabsNew/Tabs.Hover-VerticalRight.gif)
}

.ajax__tab_xp .ajax__tab_header_verticalright .ajax__tab_active .ajax__tab_outer {
    background-image: url(/images/AjaxTabsNew/Tabs.ActiveRight-VerticalRight.gif)
}

.ajax__tab_xp .ajax__tab_header_verticalright .ajax__tab_active .ajax__tab_inner {
    background-image: url(/images/AjaxTabsNew/Tabs.ActiveLeft-VerticalRight.gif)
}

.ajax__tab_xp .ajax__tab_header_verticalright .ajax__tab_active .ajax__tab_tab {
    background-image: url(/images/AjaxTabsNew/Tabs.Active-VerticalRight.gif)
}

.ajax__tab_xp .ajax__tab_header_bottom {
    background-image: url(/images/AjaxTabsNew/Tabs.Line.gif)
}

.ajax__tab_xp .ajax__tab_header_bottom .ajax__tab_outer {
    background-image: url(/images/AjaxTabsNew/Tabs.Bottom-Right.gif)
}

.ajax__tab_xp .ajax__tab_header_bottom .ajax__tab_inner {
    background-image: url(/images/AjaxTabsNew/Tabs.Bottom-Left.gif)
}

.ajax__tab_xp .ajax__tab_header_bottom .ajax__tab_tab {
    background-image: url(/images/AjaxTabsNew/Tabs.Bottom.gif)
}

.ajax__tab_xp .ajax__tab_header_bottom .ajax__tab_hover .ajax__tab_outer {
    background-image: url(/images/AjaxTabsNew/Tabs.Bottom-HoverRight.gif)
}

.ajax__tab_xp .ajax__tab_header_bottom .ajax__tab_hover .ajax__tab_inner {
    background-image: url(/images/AjaxTabsNew/Tabs.Bottom-HoverLeft.gif)
}

.ajax__tab_xp .ajax__tab_header_bottom .ajax__tab_hover .ajax__tab_tab {
    background-image: url(/images/AjaxTabsNew/Tabs.Bottom-Hover.gif)
}

.ajax__tab_xp .ajax__tab_header_bottom .ajax__tab_active .ajax__tab_outer {
    background-image: url(/images/AjaxTabsNew/Tabs.Bottom-ActiveRight.gif)
}

.ajax__tab_xp .ajax__tab_header_bottom .ajax__tab_active .ajax__tab_inner {
    background-image: url('/images/AjaxTabsNew/Tabs.Bottom-ActiveLeft.gif"')
}

.ajax__tab_xp .ajax__tab_header_bottom .ajax__tab_active .ajax__tab_tab {
    background-image: url('/images/AjaxTabsNew/Tabs.Bottom-Active.gif"')
}
.ajax__tab_tab {
    color: #555!important
}
/*
     FILE ARCHIVED ON 13:35:00 Jun 04, 2009 AND RETRIEVED FROM THE
     INTERNET ARCHIVE ON 11:23:44 Jun 26, 2024.
     JAVASCRIPT APPENDED BY WAYBACK MACHINE, COPYRIGHT INTERNET ARCHIVE.

     ALL OTHER CONTENT MAY ALSO BE PROTECTED BY COPYRIGHT (17 U.S.C.
     SECTION 108(a)(3)).
*/
/*
playback timings (ms):
  captures_list: 0.692
  exclusion.robots: 0.075
  exclusion.robots.policy: 0.063
  esindex: 0.011
  cdx.remote: 22.425
  LoadShardBlock: 239.924 (3)
  PetaboxLoader3.resolve: 292.741 (3)
  PetaboxLoader3.datanode: 66.492 (4)
  load_resource: 145.629
*/

</style>
<style>
#ItemContainer {
    background-color: #eee;
    border: solid 1px #555;
    color: #555;
    margin: 0 auto;
    width: 620px;
}
#Item {
    font-family: Verdana, Sans-Serif;
    padding: 10px;
}
</style>
<script type="text/javascript">
$(function () {
    const tabs = $('[id^="__tab_"]');
    tabs.css('cursor', 'pointer');

    tabs.on('click', function () {
        tabs.removeClass('ajax__tab_active');
        $(this).addClass('ajax__tab_active');
        $('#ctl00_cphRoblox_TabbedInfo_body > div').hide();

        const tabId = $(this).attr('id').replace('__tab_', '');
        $('#' + tabId).show();
    });
});

let joinTimeout = null;

function join() {
    const placeId = <?= (int)$game["id"] ?>;

    $("#joiningGameDiag").show();
    $("#Spinner").show();
    $("#Requesting").text("Requesting a server...");

    setTimeout(function() {
        $("#Requesting").text("Joining game...");
    }, 2000);

    $.ajax({
        url: "/Api/game.php",
        method: "GET",
        data: { gameid: placeId },
        dataType: "json",
        success: function (data) {
            if (data.launch) {

                joinTimeout = setTimeout(function() {
                    window.location.href = data.launch;
                    closeModal();
                }, 3000);

            } else {
                $("#Spinner").hide();
                $("#Requesting").text("Failed to start game.");
                autoClose();
            }
        },
        error: function () {
            $("#Spinner").hide();
            $("#Requesting").text("What happened? Try again later.");
            autoClose();
        }
    });

    autoClose();
}
function autoClose() {
    setTimeout(function() {
        closeModal();
    }, 5000);
}
function closeModal() {
    $("#joiningGameDiag").hide();
    $("#Spinner").show();
    $("#Requesting").text("Requesting a server...");

    if (joinTimeout) {
        clearTimeout(joinTimeout);
        joinTimeout = null;
    }
}


</script>
<script>
function getServers(page, placeId){

    const tab = document.getElementById("TabbedInfo_GamesTab");

    if(!tab) return;

    tab.innerHTML = "<div style='text-align:center'>Loading servers...</div>";

    fetch("/Api/getserver.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "page=" + page + "&gameid=" + placeId
    })
    .then(r => r.text())
    .then(html => {
        tab.innerHTML = html;
    })
    .catch(() => {
        tab.innerHTML = "<div style='text-align:center'>Failed to load servers.</div>";
    });

}
</script>
<script>
window.addEventListener("load", function(){
    getServers(1, <?=$id?>);
});
</script>
<div id="joiningGameDiag" style="display: none; position: fixed; z-index: 1; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(100,100,100,0.25);">
  <div class="modalPopup" style="width: 27em; position: absolute; top: 50%; left: 50%; transform: translateX(-50%) translateY(-50%);">
    <div style="margin: 1.5em">
<div id="Spinner" style="float:left;margin:0 1em 1em 0">
        <img src="/images/ProgressIndicator2.gif" style="border-width:0px;">
      </div>
      <div id="Requesting" style="display: inline">
        Requesting a server
      </div>
      <div style="text-align: center; margin-top: 1em">
        <input id="Cancel" onclick="closeModal()" type="button" class="Button" value="Cancel">
      </div>
    </div>
  </div>
</div>
<?php require $_SERVER['DOCUMENT_ROOT']."/maincore/thingy.php"; ?>
<br>
<div id="AdsPane">
    <div class="Ads_WideSkyscraper">
        <?php include $_SERVER['DOCUMENT_ROOT']."/maincore/ads2.php"; ?>
    </div>
</div>
<title><?php echo htmlspecialchars($game['name']); ?> - <?php echo $sitename; ?> Places</title>
<div id="ItemContainer" style="width:725px; margin:unset;float:left;">
  <h2><?php echo htmlspecialchars($game['name']); ?></h2>
<div id="Item">
  <div id="Summary" style="width:251px;">
    <h3><?php echo $sitename; ?> Place</h3>
    <div id="Creator" class="Creator">
      <div class="Avatar">
                        <img src="/renders/render_user_<?=$creator['id']?>.png?rand=<?php echo (int)random_int(1,getrandmax()); ?>" frameborder="0" scrolling="no" width="100" height="130"></img>

        <a title="<?php echo htmlspecialchars($creator['username']); ?>" href="/User.aspx?ID=<?php echo htmlspecialchars($creator['id']); ?>" style="display:inline-block;cursor:pointer;"></a>
      </div>
      Creator: <a href="/User.aspx?ID=<?php echo htmlspecialchars($creator['id']); ?>"><?php echo htmlspecialchars($creator['username']); ?></a>
    </div>
  <div id="LastUpdate">
          Updated: <?=date("M d, Y", strtotime($game['created']))?>
        </div>

    <div class="Visited">Visited: 0 times</div>
    <div class="Genre">
     Genres:
    <img src="<?=$genreImage?>" width="16" height="16" style="vertical-align:middle;">
    <?=htmlspecialchars($genreDisplay)?>
</div>
    <div>
 
    
       <?php if (!empty($game['description'])) { ?>
          <div id="DescriptionLabel">Description:</div>
          <div id="Description">
            <?=nl2br(htmlspecialchars($game['description']))?>
          </div>
        <?php } ?>
        </div>
      <div id="ReportAbuse">
        <div class="ReportAbusePanel">
        <center>
              <br>
			  <a href="/AbuseReport/AbuseSite.aspx">
              <span class="AbuseIcon"><img src="images/abuse.gif" border="0" alt="Report Abuse" border="0"></span>
              <span class="AbuseButton">Report Abuse</span>
			  </a>
                      </center>
        </div>
      </div>
    </div>
    
    <div id="Details">
<div id="Thumbnail_Place">
        <img src="<?=$thumbUrl?>"
             width="420" height="230"
             style="border:1px solid #000"
             alt="<?=htmlspecialchars($game['name'])?>">
      </div>
      <div id="Actions_Place" style="width: 408px;">
<a href="#">Favorite</a>
              </div>
            <div class="PlayGames">
        <div style="text-align: center; margin: 1em 5px;">
                    <span style="display:inline;"><img src="images/public.png" style="border-width:0px;">&nbsp;Public</span>
                    <img src="images/CopyLocked.png" style="border-width:0px;"> Copy Protection: CopyLocked
                    <img src="images/gamegenre/GenreSuitcase16x16.png" style="border-width:0px;"> Genre Specific Gear Only
                  </div>
        <div>
          <div style="display: inline; width: 10px; ">

				<input type="image" class="ImageButton" src="images/Play.png" alt="Visit Online" onclick="join()">
                    <div id="ctl00_cphRoblox_VisitButtons_VisitButton" style="display: inline; width: 10px;">

</div>

                     </div>
        </div>
      </div>
      
      <div style="clear: both;"></div></div>
<br>
<?php $recQ = $db->prepare("
    SELECT g.*, u.username 
    FROM games g
    JOIN users u ON g.creatorid = u.id
    WHERE g.id != ?
    ORDER BY RAND()
    LIMIT 3
");
$recQ->execute([$game['id']]);
$recommendations = $recQ->fetchAll();
?>
 <div style="margin: 10px; width: 703px; border: solid 1px black; background-color: White;">
                                    <div style="padding: 5px;">
                                        <div id="AssetRecommender" style="border: solid 1px grey; background-color: White;">
                                            <h3>Recommendations</h3>
                                            <div style="font-size: x-small;">Here are some other free games that we think you might like.</div>
                                            <table id="ctl00_cphRoblox_AssetRec_dlAssets" cellspacing="0" align="Center" border="0" height="200" width="600">
                                               <tr>
<?php foreach($recommendations as $rec): 
    $recThumb = "/Thumbs/Places/".$rec['id'].".png";
    if(!file_exists($_SERVER['DOCUMENT_ROOT'].$recThumb)){
        $recThumb = "/images/unavail.png";
    }
?>
<td>
    <div style="width: 162px; height: 170px; overflow:hidden;">
        <div class="AssetThumbnail">
            <a href="/Games.aspx?ID=<?=$rec['id']?>">
                <img src="<?=$recThumb?>?rand=<?=rand()?>"
                     width="180" height="100">
            </a>
        </div>
        <div class="AssetDetails">
            <div class="AssetName">
                <a href="/Games.aspx?ID=<?=$rec['id']?>">
                    <?=htmlspecialchars($rec['name'])?>
                </a>
            </div>
            <div class="AssetCreator">
                Creator:
                <a href="/User.aspx?ID=<?=$rec['creatorid']?>">
                    <?=htmlspecialchars($rec['username'])?>
                </a>
            </div>
        </div>
    </div>
</td>
<?php endforeach; ?>
</tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
      <div style=" width: 703px;">
 <div class="ajax__tab_xp ajax__tab_container ajax__tab_default" id="TabbedInfo">

<div id="TabbedInfo_header" class="ajax__tab_header" style="height:21px;">

<span id="tab11" class="ajax__tab ajax__tab_active">
<span class="ajax__tab_outer">
<span class="ajax__tab_inner">
<a class="ajax__tab_tab ajax__tab"
id="__tab_TabbedInfo_GamesTab"
href="javascript:void(0)"
onclick="activateTab('tab11','tab22'); getServers(1, <?=$id?>);">
<h3>Games</h3>
</a>
</span>
</span>
</span>

<span id="tab22" class="ajax__tab">
<span class="ajax__tab_outer">
<span class="ajax__tab_inner">
<a class="ajax__tab_tab ajax__tab"
id="__tab_TabbedInfo_CommentaryTab"
href="javascript:void(0)"
onclick="activateTab('tab22','tab11'); getComments(1, <?=$id?>);">
<h3>Commentary</h3>
</a>
</span>
</span>
</span>

</div>

<div id="TabbedInfo_body" class="ajax__tab_body">

<div id="TabbedInfo_GamesTab">

<div style="text-align:center;padding:20px;">
Loading servers...
</div>
</div>
<center><input type="button" class="Button" value="Refresh" onclick="getServers(1, <?=$id?>);"></center>
<div id="TabbedInfo_CommentaryTab" style="display:none;">

<div class="CommentsContainer" id="CommentsContainer"></div>

</div>

</div>

</div>
  </div>
</div>
  </div>

      </div></div></div></div>


</div>
</div></div></div></div></div></div></div></div></div>
<div style="clear: both;"></div>

<?php require_once($_SERVER['DOCUMENT_ROOT']."/maincore/footer.php");  ?>
