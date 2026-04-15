<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/header.php');
$theme = 'Normal';
if (isset($_USER) && isset($_USER['themes'])) {
    $theme = $_USER['themes'];
}
?>

<?php if ($theme === 'Normal'): ?>
<?php if($loggedin == "no"){ ?>
<style>
.FrontPagePanel {
 float:left;
 border:solid 1px black;
 margin:5px;
 background-color:White;
}
#SignInPane {
 border:none;
 margin-left:0;
 width:152px;
 height:250px;
}
#Movie {
 width:424px;
 height:250px;
}
#FrontPageRectangleAd {
 margin:5px 0 5px 5px;
 width:300px;
 height:250px;
 background-color:Transparent;
}
#SalesPitch {
 margin-left:0;
 width:586px;
 height:90px;
}
#WhatsNew {
 margin-left:0;
 width:586px;
 height:280px;
}
#RandomFacts {
 float:right;
 margin-right:0;
 width:300px;
 height:150px;
}
.RandomFactoid {
 text-align:center;
 height:32px;
 width:290px;
 padding:2px;
 overflow:hidden;
}
#marqueecontainer {
 position:relative;
 width:300px;
 height:100px;
 background-color:white;
 overflow:hidden;
}
.RandomFactoid img {
 float:left;
}
#ParentsCorner {
 margin-right:0;
 width:300px;
 height:220px;
 _height:240px;
}
#ParentsCorner #Inside {
 padding:10px;
}
.ShieldImage {
 float:left;
 padding:5px;
}
.TrusteeSeal {
 float:left;
 width:140px;
 padding:5px;
}
#NewsFeeder {
 margin-right:0;
 width:158px;
 height:90px;
}
#FrontPageBannerAd {
 margin-left:0;
 width:728px;
 height:90px;
 background-color:Transparent;
}
.BadAdButton {
 background-color:Transparent;
 border:0;
 font-size:.8em;
 font-family:Verdana;
 padding:0;
 position:relative;
 text-align:center;
 height:8px;
 top:-2px;
 right:0;
}
.BadAdButton:hover {
 background-color:#fff;
 border:solid 1px #000;
 text-decoration:none;
}
#InviteAFriendContainer {
 padding:10px 10px 10px 10px;
}
#InviteAFriendContainer h3 {
 margin:0 auto;
 padding:0 0 10px 0;
 text-align:left;
 width:700px;
}
#InviteAFriendContainer #Exposition {
 margin:0 auto;
 padding:0 0 10px 0;
 width:700px;
}
#InviteAFriendContainer .Buttons {
 margin:0 auto;
 padding:10px 0 0 0;
 width:700px;
}
#InviteAFriendContainer .Button {
 border:solid 1px #000;
 color:#000;
 float:right;
 font-family:Verdana,Sans-Serif;
 margin:0 0 0 10px;
 padding:3px 10px 3px 10px;
 text-decoration:none;
}
#InviteAFriendContainer .MultilineTextBox {
 border-color:Gray;
 border-style:dashed;
 font-family:Arial,Sans-Serif;
 line-height:1.5em;
 padding:5px 5px 5px 5px;
 width:92%;
}
#InviteAFriendContainer .TextBox {
 border-color:Gray;
 border-style:dashed;
 font-family:Arial,Sans-Serif;
 padding:5px 5px 5px 5px;
 width:92%;
}
#InviteAFriendContainer .Label {
 font-weight:bold;
}
#InviteAFriendContainer #InvitationElements {
 border:solid 1px #000;
 margin:0 auto;
 padding:5px 5px 5px 5px;
 width:688px;
}
#InviteAFriendContainer #Name,
#InviteAFriendContainer #Recipients,
#InviteAFriendContainer #Message {
 margin:15px 0 0 0;
}
#InviteAFriendContainer .FormLabel {
 float:left;
 width:94px;
}
#InviteAFriendContainer .FormField {
 float:left;
 width:317px;
}
#InviteAFriendContainer .FormNotes {
 float:right;
 font-family:Verdana;
 font-size:xx-small;
 width:277px;
}
#InviteAFriendContainer #Confirmation h3 {
 margin:0 auto;
 text-align:left;
 width:400px;
}
#InviteAFriendContainer #Confirmation #Message {
 border:solid 1px #000;
 margin:0 auto;
 padding:10px 10px 10px 10px;
 width:380px;
}
#InviteAFriendContainer #Confirmation .Buttons {
 margin:0 auto;
 width:400px;
}
#SplashContainer h2 {
 color:#333;
 font-size:x-large;
 margin:0 0 5px 0;
}
#SplashContainer h3 {
 color:#333;
 letter-spacing:normal;
 margin:0 0 15px 0;
}
#SplashContainer #SignInPane {
 float:left;
 width:150px;
}
#RobloxNews {
 float:left;
 width:158px;
 height:90px;
 background-color:#eee;
 overflow:hidden;
}
#SplashContainer #Figure {
 margin-top:60px;
}
#SplashContainer #RobloxAtAGlance {
 background-color:#eee;
 border:solid 1px #000;
 float:right;
 margin:0 0 10px 0;
 padding:10px;
 position:relative;
 text-align:left;
 width:715px;
}
#SplashContainer #RobloxAtAGlance #ThingsToDo {
 color:#666;
 float:left;
 list-style:none;
 margin:0;
 padding:0;
 width:292px;
}
#SplashContainer #RobloxAtAGlance #ThingsToDo li {
 background-position:0 0;
 background-repeat:no-repeat;
 margin:0 0 25px 0;
 padding:0 0 0 56px;
}
#SplashContainer #RobloxAtAGlance #ThingsToDo h3 {
 line-height:1em;
 margin:0 0 5px 0;
 padding:0;
}
#SplashContainer #RobloxAtAGlance #ThingsToDo #Point1 {
 background-image:url(/web/20090604133500im_/http://www.roblox.com/images/BuildIcon.png);
}
#SplashContainer #RobloxAtAGlance #ThingsToDo #Point2 {
 background-image:url(/web/20090604133500im_/http://www.roblox.com/images/FriendsIcon.png);
}
#SplashContainer #RobloxAtAGlance #ThingsToDo #Point3 {
 background-image:url(/web/20090604133500im_/http://www.roblox.com/images/BattleIcon.png);
}
#SplashContainer #RobloxAtAGlance #Showcase {
 float:right;
 margin:0;
 width:400px;
}
#SplashContainer #RobloxAtAGlance #Install {
 clear:both;
 margin:5px 0 0 0;
 width:715px;
}
#SplashContainer #RobloxAtAGlance #ForParents {
 border:solid 1px #000;
 bottom:10px;
 height:125px;
 left:10px;
 position:absolute;
 width:125px;
}
#SplashContainer #RobloxAtAGlance #PrivPolicy {
 bottom:10px;
 height:125px;
 left:140px;
 position:absolute;
 width:140px;
}
#SplashContainer #ForParents_SignedIn {
 height:125px;
 padding-top:20px;
 width:125px;
}
#SplashContainer #RobloxAtAGlance #Install #CompatibilityNote {
 color:#666;
 float:left;
 font:normal 9px/normal Verdana,Arial,Helvetica,sans-serif;
 text-align:right;
 width:310px;
}
#SplashContainer #RobloxAtAGlance #Install #DownloadAndPlay {
 float:right;
 width:400px;
}
#SplashContainer #UserPlacesPane {
 border:solid 1px #000;
 clear:both;
 margin:0;
}
#SplashContainer #UserPlacesPane #UserPlaces_Header {
 background-color:#bbb;
 border-right:solid 1px #000;
 padding:10px;
 width:142px;
}
.AspNet-Login .AspNet-Login-UserPanel,.AspNet-Login .AspNet-Login-PasswordPanel,.AspNet-Login .AspNet-Login-RememberMePanel,.AspNet-Login .AspNet-Login-SubmitPanel {
    padding: .25em .1em 0 0;
}

.AspNet-Login .AspNet-Login-UserPanel,.AspNet-Login .AspNet-Login-PasswordPanel,.AspNet-Login .AspNet-Login-SubmitPanel {
    text-align: right;
}

.AspNet-Login .AspNet-Login-UserPanel label,.AspNet-Login .AspNet-Login-PasswordPanel label,#PaneLogin .TextboxLabel {
    white-space: nowrap;
}

.AspNet-Login .AspNet-Login-UserPanel input,.AspNet-Login .AspNet-Login-PasswordPanel input {
    width: 9em;
}

.AspNet-Login .AspNet-Login-SubmitPanel input {
    height: 1.7em;
}

#PaneNewUser {
    float: right;
    width: 170px;
    background-color: #dcdcdc;
    padding: 0 22px 22px;
}

#PaneLogin {
    width: 18em;
    padding: 0;
}

#PaneLogin .AspNet-Login div {
    margin: 10px;
}
#LoginView {
    border: solid 1px Black;
    width: 150px;
    height: 250px;
}

#LoginView h5 {
    background-color: #ccc;
    border-bottom: solid 1px #000;
    margin: 0;
}

#LoginView #AlreadySignedIn {
    background-color: #eee;
}

#LoginView .Label {
    font-weight: bold;
}

#LoginView .Text {
    width: 133px;
}

#LoginView .AspNet-Login {
    height: 225px;
    background-color: #eee;
}

#LoginView .AspNet-Login .AspNet-Login-InstructionPanel,#LoginView .AspNet-Login .AspNet-Login-HelpPanel,#LoginView .AspNet-Login .AspNet-Login-UserPanel,#LoginView .AspNet-Login .AspNet-Login-PasswordPanel,#LoginView .AspNet-Login .AspNet-Login-RememberMePanel {
    padding: 3px 5px 3px 5px;
    text-align: left;
}

#LoginView .AspNet-Login .AspNet-Login-SubmitPanel,#LoginView .AspNet-Login .AspNet-Create-Account {
    padding: 10px 5px 5px 10px;
    text-align: center;
}

#LoginView .AspNet-Login .AspNet-Login-PasswordRecoveryPanel {
    padding: 5px 5px 5px 5px;
    text-align: center;
}

#LoginView .AspNet-Login .AspNet-Login-PasswordRecoveryPanel a {
    color: #999;
    font: normal 9px/normal Verdana,sans-serif;
    padding: 5px 5px 5px 5px;
    text-align: center;
}

#LoginView .AspNet-Login .AspNet-Login-PasswordRecoveryPanel a:hover {
    color: Blue;
}

#Footer {
    font: normal 8px/normal Verdana,sans-serif;
    margin-top: 10px;
    width: 900px;
    text-align: center;
}

#Footer .FooterNav {
    font-size: 10px;
}

#Footer .Legalese {
    margin: 0;
}
#SplashContainer #SignInPane {
 float:left;
 width:157px !important;
}
</style>
<?php } else { ?>
<style>
.FrontPagePanel {
 float:left;
 border:solid 1px black;
 margin:5px;
 background-color:White;
}
#SignInPane {
 border:none;
 margin-left:0;
 width:152px;
 height:250px;
}
#Movie {
 width:424px;
 height:250px;
}
#FrontPageRectangleAd {
 margin:5px 0 5px 5px;
 width:300px;
 height:250px;
 background-color:Transparent;
}
#SalesPitch {
 margin-left:0;
 width:586px;
 height:90px;
}
#WhatsNew {
 margin-left:0;
 width:586px;
 height:280px;
}
#RandomFacts {
 float:right;
 margin-right:0;
 width:300px;
 height:150px;
}
.RandomFactoid {
 text-align:center;
 height:32px;
 width:290px;
 padding:2px;
 overflow:hidden;
}
#marqueecontainer {
 position:relative;
 width:300px;
 height:100px;
 background-color:white;
 overflow:hidden;
}
.RandomFactoid img {
 float:left;
}
#ParentsCorner {
 margin-right:0;
 width:300px;
 height:220px;
 _height:240px;
}
#ParentsCorner #Inside {
 padding:10px;
}
.ShieldImage {
 float:left;
 padding:5px;
}
.TrusteeSeal {
 float:left;
 width:140px;
 padding:5px;
}
#NewsFeeder {
 margin-right:0;
 width:158px;
 height:90px;
}
#FrontPageBannerAd {
 margin-left:0;
 width:728px;
 height:90px;
 background-color:Transparent;
}
.BadAdButton {
 background-color:Transparent;
 border:0;
 font-size:.8em;
 font-family:Verdana;
 padding:0;
 position:relative;
 text-align:center;
 height:8px;
 top:-2px;
 right:0;
}
.BadAdButton:hover {
 background-color:#fff;
 border:solid 1px #000;
 text-decoration:none;
}
#InviteAFriendContainer {
 padding:10px 10px 10px 10px;
}
#InviteAFriendContainer h3 {
 margin:0 auto;
 padding:0 0 10px 0;
 text-align:left;
 width:700px;
}
#InviteAFriendContainer #Exposition {
 margin:0 auto;
 padding:0 0 10px 0;
 width:700px;
}
#InviteAFriendContainer .Buttons {
 margin:0 auto;
 padding:10px 0 0 0;
 width:700px;
}
#InviteAFriendContainer .Button {
 border:solid 1px #000;
 color:#000;
 float:right;
 font-family:Verdana,Sans-Serif;
 margin:0 0 0 10px;
 padding:3px 10px 3px 10px;
 text-decoration:none;
}
#InviteAFriendContainer .MultilineTextBox {
 border-color:Gray;
 border-style:dashed;
 font-family:Arial,Sans-Serif;
 line-height:1.5em;
 padding:5px 5px 5px 5px;
 width:92%;
}
#InviteAFriendContainer .TextBox {
 border-color:Gray;
 border-style:dashed;
 font-family:Arial,Sans-Serif;
 padding:5px 5px 5px 5px;
 width:92%;
}
#InviteAFriendContainer .Label {
 font-weight:bold;
}
#InviteAFriendContainer #InvitationElements {
 border:solid 1px #000;
 margin:0 auto;
 padding:5px 5px 5px 5px;
 width:688px;
}
#InviteAFriendContainer #Name,
#InviteAFriendContainer #Recipients,
#InviteAFriendContainer #Message {
 margin:15px 0 0 0;
}
#InviteAFriendContainer .FormLabel {
 float:left;
 width:94px;
}
#InviteAFriendContainer .FormField {
 float:left;
 width:317px;
}
#InviteAFriendContainer .FormNotes {
 float:right;
 font-family:Verdana;
 font-size:xx-small;
 width:277px;
}
#InviteAFriendContainer #Confirmation h3 {
 margin:0 auto;
 text-align:left;
 width:400px;
}
#InviteAFriendContainer #Confirmation #Message {
 border:solid 1px #000;
 margin:0 auto;
 padding:10px 10px 10px 10px;
 width:380px;
}
#InviteAFriendContainer #Confirmation .Buttons {
 margin:0 auto;
 width:400px;
}
#SplashContainer h2 {
 color:#333;
 font-size:x-large;
 margin:0 0 5px 0;
}
#SplashContainer h3 {
 color:#333;
 letter-spacing:normal;
 margin:0 0 15px 0;
}
#SplashContainer #SignInPane {
 float:left;
 width:150px;
}
#RobloxNews {
 float:left;
 width:158px;
 height:90px;
 background-color:#eee;
 overflow:hidden;
}
#SplashContainer #Figure {
 margin-top:60px;
}
#SplashContainer #RobloxAtAGlance {
 background-color:#eee;
 border:solid 1px #000;
 float:right;
 margin:0 0 10px 0;
 padding:10px;
 position:relative;
 text-align:left;
 width:715px;
}
#SplashContainer #RobloxAtAGlance #ThingsToDo {
 color:#666;
 float:left;
 list-style:none;
 margin:0;
 padding:0;
 width:292px;
}
#SplashContainer #RobloxAtAGlance #ThingsToDo li {
 background-position:0 0;
 background-repeat:no-repeat;
 margin:0 0 25px 0;
 padding:0 0 0 56px;
}
#SplashContainer #RobloxAtAGlance #ThingsToDo h3 {
 line-height:1em;
 margin:0 0 5px 0;
 padding:0;
}
#SplashContainer #RobloxAtAGlance #ThingsToDo #Point1 {
 background-image:url(http://bloxrl.lol/images/BuildIcon.png);
}
#SplashContainer #RobloxAtAGlance #ThingsToDo #Point2 {
 background-image:url(http://bloxrl.lol/images/FriendsIcon.png);
}
#SplashContainer #RobloxAtAGlance #ThingsToDo #Point3 {
 background-image:url(http://bloxrl.lol/images/BattleIcon.png);
}
#SplashContainer #RobloxAtAGlance #Showcase {
 float:right;
 margin:0;
 width:400px;
}
#SplashContainer #RobloxAtAGlance #Install {
 clear:both;
 margin:5px 0 0 0;
 width:715px;
}
#SplashContainer #RobloxAtAGlance #ForParents {
 border:solid 1px #000;
 bottom:10px;
 height:125px;
 left:10px;
 position:absolute;
 width:125px;
}
#SplashContainer #RobloxAtAGlance #PrivPolicy {
 bottom:10px;
 height:125px;
 left:140px;
 position:absolute;
 width:140px;
}
#SplashContainer #ForParents_SignedIn {
 height:125px;
 padding-top:20px;
 width:125px;
}
#SplashContainer #RobloxAtAGlance #Install #CompatibilityNote {
 color:#666;
 float:left;
 font:normal 9px/normal Verdana,Arial,Helvetica,sans-serif;
 text-align:right;
 width:310px;
}
#SplashContainer #RobloxAtAGlance #Install #DownloadAndPlay {
 float:right;
 width:400px;
}
#SplashContainer #UserPlacesPane {
 border:solid 1px #000;
 clear:both;
 margin:0;
}
#SplashContainer #UserPlacesPane #UserPlaces_Header {
 background-color:#bbb;
 border-right:solid 1px #000;
 padding:10px;
 width:142px;
}
.AspNet-Login .AspNet-Login-UserPanel,.AspNet-Login .AspNet-Login-PasswordPanel,.AspNet-Login .AspNet-Login-RememberMePanel,.AspNet-Login .AspNet-Login-SubmitPanel {
    padding: .25em .1em 0 0;
}

.AspNet-Login .AspNet-Login-UserPanel,.AspNet-Login .AspNet-Login-PasswordPanel,.AspNet-Login .AspNet-Login-SubmitPanel {
    text-align: right;
}

.AspNet-Login .AspNet-Login-UserPanel label,.AspNet-Login .AspNet-Login-PasswordPanel label,#PaneLogin .TextboxLabel {
    white-space: nowrap;
}

.AspNet-Login .AspNet-Login-UserPanel input,.AspNet-Login .AspNet-Login-PasswordPanel input {
    width: 9em;
}

.AspNet-Login .AspNet-Login-SubmitPanel input {
    height: 1.7em;
}

#PaneNewUser {
    float: right;
    width: 170px;
    background-color: #dcdcdc;
    padding: 0 22px 22px;
}

#PaneLogin {
    width: 18em;
    padding: 0;
}

#PaneLogin .AspNet-Login div {
    margin: 10px;
}
#LoginView {
    border: solid 1px Black;
    width: 150px;
    height: 250px;
}

#LoginView h5 {
    background-color: #ccc;
    border-bottom: solid 1px #000;
    margin: 0;
}

#LoginView #AlreadySignedIn {
    background-color: #eee;
}

#LoginView .Label {
    font-weight: bold;
}

#LoginView .Text {
    width: 133px;
}

#LoginView .AspNet-Login {
    height: 225px;
    background-color: #eee;
}

#LoginView .AspNet-Login .AspNet-Login-InstructionPanel,#LoginView .AspNet-Login .AspNet-Login-HelpPanel,#LoginView .AspNet-Login .AspNet-Login-UserPanel,#LoginView .AspNet-Login .AspNet-Login-PasswordPanel,#LoginView .AspNet-Login .AspNet-Login-RememberMePanel {
    padding: 3px 5px 3px 5px;
    text-align: left;
}

#LoginView .AspNet-Login .AspNet-Login-SubmitPanel,#LoginView .AspNet-Login .AspNet-Create-Account {
    padding: 10px 5px 5px 10px;
    text-align: center;
}

#LoginView .AspNet-Login .AspNet-Login-PasswordRecoveryPanel {
    padding: 5px 5px 5px 5px;
    text-align: center;
}

#LoginView .AspNet-Login .AspNet-Login-PasswordRecoveryPanel a {
    color: #999;
    font: normal 9px/normal Verdana,sans-serif;
    padding: 5px 5px 5px 5px;
    text-align: center;
}

#LoginView .AspNet-Login .AspNet-Login-PasswordRecoveryPanel a:hover {
    color: Blue;
}

#Footer {
    font: normal 8px/normal Verdana,sans-serif;
    margin-top: 10px;
    width: 900px;
    text-align: center;
}

#Footer .FooterNav {
    font-size: 10px;
}

#Footer .Legalese {
    margin: 0;
}

#SplashContainer #SignInPane {
 float:left;
 width:157px !important;
}
</style>
<?php } ?>
<script>
var _____WB$wombat$assign$function_____ = function(name) {return (self._wb_wombat && self._wb_wombat.local_init && self._wb_wombat.local_init(name)) || self[name]; };
if (!self.__WB_pmw) { self.__WB_pmw = function(obj) { this.__WB_source = obj; return this; } }
{
  let window = _____WB$wombat$assign$function_____("window");
  let self = _____WB$wombat$assign$function_____("self");
  let document = _____WB$wombat$assign$function_____("document");
  let location = _____WB$wombat$assign$function_____("location");
  let top = _____WB$wombat$assign$function_____("top");
  let parent = _____WB$wombat$assign$function_____("parent");
  let frames = _____WB$wombat$assign$function_____("frames");
  let opener = _____WB$wombat$assign$function_____("opener");

/***********************************************
* Cross browser Marquee II- © Dynamic Drive (www.dynamicdrive.com)
* This notice MUST stay intact for legal use
* Visit http://www.dynamicdrive.com/ for this script and 100s more.
***********************************************/

var delayb4scroll=2000 //Specify initial delay before marquee starts to scroll on page (2000=2 seconds)
var marqueespeed=1 //Specify marquee scroll speed (larger is faster 1-10)
var pauseit=1 //Pause marquee onMousever (0=no. 1=yes)?

////NO NEED TO EDIT BELOW THIS LINE////////////

var copyspeed=marqueespeed
var pausespeed=(pauseit==0)? copyspeed: 0
var actualheight=''

function scrollmarquee(){
if (parseInt(cross_marquee.style.top)>(actualheight*(-1)+8))
cross_marquee.style.top=parseInt(cross_marquee.style.top)-copyspeed+"px"
else
cross_marquee.style.top=parseInt(marqueeheight)+8+"px"
}

function initializemarquee(){
cross_marquee=document.getElementById("vmarquee")
cross_marquee.style.top=0
marqueeheight=document.getElementById("marqueecontainer").offsetHeight
actualheight=cross_marquee.offsetHeight
if (window.opera || navigator.userAgent.indexOf("Netscape/7")!=-1){ //if Opera or Netscape 7x, add scrollbars to scroll and exit
cross_marquee.style.height=marqueeheight+"px"
cross_marquee.style.overflow="scroll"
return
}
setTimeout('lefttime=setInterval("scrollmarquee()",100)', delayb4scroll)
}

if (window.addEventListener)
window.addEventListener("load", initializemarquee, false)
else if (window.attachEvent)
window.attachEvent("onload", initializemarquee)
else if (document.getElementById)
window.onload=initializemarquee




}
</script>
<div id="Body">
    <div id="SplashContainer">
        <div id="SignInPane">

<?php if($loggedin == "yes"){ ?>

<div id="LoginViewContainer">
    <div id="LoginView">
        <h5>Logged in</h5>
        <div id="AlreadySignedIn">
            <a title="<?=$_USER['username']?>" href="/My/Home.aspx"
               style="display:inline-block;height:226px;width:152px;cursor:pointer;">
                <img src="/renders/render_user_<?=$_USER['id']?>.png?rand=<?=rand(0,198391839891232);?>"
                     style="display:inline-block;width:150px;margin-top:15px;"
                     border="0"
                     alt="<?=htmlspecialchars($_USER['username']);?>">
            </a>
        </div>
    </div>
</div>

<?php } else { ?>

<div id="LoginViewContainer">
    <div id="LoginView">
        <h5>Member Login</h5>

        <div class="AspNet-Login">
            <form method="POST" action="/Login/Default.aspx">

                <div class="AspNet-Login-UserPanel">
                    <label class="Label">Character Name</label>
                    <input name="UserName" type="text" tabindex="1" class="Text">
                </div>

                <div class="AspNet-Login-PasswordPanel">
                    <label class="Label">Password</label>
                    <input name="Password" type="password" tabindex="2" class="Text">
                </div>

                <div class="AspNet-Login-SubmitPanel">
                    <button type="submit" name="lb" tabindex="4" class="Button">Login</button>
                </div>

                <div align="center">
                    <br>
                    <a class="Button" href="/Login/NewAge.aspx">Register</a>
                </div>

                <div align="center">
                    <br>
                    <a class="Button" href="">Parent Login</a>
                </div>

                <div class="AspNet-Login-PasswordRecoveryPanel">
                    <a href="Login/ResetPasswordRequest.aspx">Forgot your password?</a>
                </div>

            </form>
        </div>
    </div>
</div>

<?php } ?>

        </div>
    </div>
</div>
	<div class="FrontPagePanel" id="Movie">
	    <iframe width="424" height="250" src="https://www.youtube.com/embed/neICusdquZI?si=aHKhu5NCfbpgQppR" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
        </div> <div class="FrontPagePanel" id="FrontPageRectangleAd">
	    

<div style="overflow: hidden;">
     
        <?php require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/ad3.php'); ?>
</div>  


	</div>
	<div class="FrontPagePanel" id="SalesPitch">
	    
        <a id="ctl00_cph<?=$sitename?>_MoneyMachine_PlayNowButton" href="Games.aspx"><img src="/images/PlayNow3.png?rand=<?=rand(0,198391839891232);?>" border="0"></a>   
       
	</div>
	<div class="FrontPagePanel" id="RandomFacts">
	    


<div id="ctl00_cph<?=$sitename?>_RandomFacts_pRandomFacts">
	

        <h3 style="text-align: center;"><?=$sitename?> Facts</h3>
        
        <div id="marqueecontainer" onmouseover="copyspeed=pausespeed" onmouseout="copyspeed=marqueespeed">
        <div id="vmarquee" style="position: absolute;">

<?php


$userq = $db->prepare("SELECT * FROM users");
$userq->execute();
$users = $userq->rowCount();

$shirtq = $db->prepare("SELECT * FROM catalog WHERE type='shirt'");
$shirtq->execute();
$itemss = $shirtq->rowCount();

$pantsq = $db->prepare("SELECT * FROM catalog WHERE type='pants'");
$pantsq->execute();
$itemsp = $pantsq->rowCount();

$adminsq = $db->prepare("SELECT * FROM users WHERE user_admin='Administrator'");
$adminsq->execute();
$admins = $adminsq->rowCount();
?>
         <div class="RandomFactoid"><img src="/images/House.png"><a href="Item.aspx?ID=1"><b>teh site</b></a> has been visited <b>0</b> times today</div>
<div class="RandomFactoid">
    <img src="/images/Admin.png">
    <b><?=$admins?></b> administrators are providing help in the <?=$sitename?> community
</div>

<div class="RandomFactoid">
    <img src="/images/Shirt.png">
    <b><?=$itemss?></b> <a href="Catalog.aspx?type=shirt">shirts are available in the shirts section of the catalog
</div>

<div class="RandomFactoid">
    <img src="/images/Pants.png">
    <b><?=$itemsp?></b> <a href="Catalog.aspx?type=pants">pants are available in the pants section of the catalog
</div>

<div class="RandomFactoid">
    <img src="/images/Shield.png">
    there are <b><?=$users?></b> <a href="Parents.aspx">users</a> keeping track of their account on <?=$sitename?>
</div>

<div class="RandomFactoid">
    <img src="/images/House.png">
    <a href="Item.aspx?ID=1"><b>Nothing</b></a> has been favorited <b>0</b> times today
</div>

<div class="RandomFactoid">
    <img src="/images/ShoppingBag.png">
    the average bid for a user-run <b>rectangle</b> ad is <b>2761</b> tickets
</div>

<div class="RandomFactoid">
    <img src="/images/Bux.png">
    100 <?=$sitename?> buys about <b>1000</b> tickets on the <a href="My/TradeCurrency.aspx">Currency Exchange</a> right now
</div>

        </div>
        </div>
    

</div>

	</div>
<?php
$sql = "
    SELECT 
        games.*,
        users.id AS creatorid,
        users.username AS username
    FROM games
    LEFT JOIN users ON users.id = games.creatorid
    ORDER BY RAND()
    LIMIT 1
";

$stmt = $conn->prepare($sql);
$stmt->execute();
$fetch = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="FrontPagePanel" id="WhatsNew">
    <div>

<?php foreach ($fetch as $game): ?>

        <div style="text-align: center;">
            <h3>
                Featured Free Game:
                <span id="ctl00_cph<?=$sitename?>_FeaturedGames_GameName">
                    <?=$game['name']?>
                </span>
            </h3>
        </div>

        <div style="float: left;">
            <div style="margin: 0px 5px 5px 5px;">
                <a title="<?=$game['name']?>"
                   href="PlaceItem.aspx?ID=<?=$game['id']?>"
                   style="display:inline-block;">
                    <img height="230" width="420"
                         src="/Thumbs/Places/<?=$game['id']?>.png?rand=<?=rand()?>"
                         border="0">
                </a>
            </div>
        </div>

        <div style="float: right;">
            <div style="margin: 0px 5px 5px 2px; text-align: center;">
                <a title="Play this free game!"
                   href="PlaceItem.aspx?ID=<?=$game['id']?>">
                    <img src="/images/PlayThis.png" border="0">
                </a>

                <div id="LastUpdate">Updated: Never</div>
                <div id="Favorited">Favorited: 0 times</div>
                <div class="Visited">Visited: 0 times</div>

                <div id="Creator" class="Creator">
                    <div class="Avatar">
                        <a title="<?=$game['username']?>"
                           href="User.aspx?ID=<?=$game['creatorid']?>"
                           style="display:inline-block;">
                            <img src="/renders/render_user_<?=$game['creatorid']?>.png?rand=<?=rand()?>"
                                 width="80" border="0">
                        </a>
                    </div>
                    Creator:
                    <a href="User.aspx?ID=<?=$game['creatorid']?>">
                        <?=$game['username']?>
                    </a>
                </div>
            </div>
        </div>

        <div style="clear: both;"></div>

<?php endforeach; ?>

    </div>
</div>

<div class="FrontPagePanel" id="ParentsCorner">
    <div id="Inside">
        <img class="ShieldImage" src="/images/SuperSafe32.png" border="0">
        <div style="float:left; font-size:x-large; width:220px; text-align:center;">
            Gamers' Corner
        </div>
        <div style="clear:left;"></div>

        <p><?=$sitename?> is a gamer-friendly place on the internet where your gamers can have fun in a safe, <i>"moderated"</i> online environment</p>

        <a class="Button" href="#">Learn More</a>
        <a class="Button" href="#">Access Parent Account</a>
        <a href="info/Privacy.aspx">
            <div style="width:120px; float:left; padding:5px;">Privacy Policy</div>
             <a id="ctl00_cph<?=$sitename?>_TrusteeSeal" class="TrusteeSeal" href="https://web.archive.org/web/20090604133254/http://www.truste.org/ivalidate.php?url=www.<?=$sitename?>.com&amp;sealid=105"><img src="/images/truste_seal_kids.gif" border="0"></a>	    
        </a>
    </div>
</div>

<div class="FrontPagePanel" id="FrontPageBannerAd">
    <div style="overflow:hidden;">
        <?php include($_SERVER["DOCUMENT_ROOT"]."/maincore/adsf.php"); ?>
        
    </div>
</div>

<div class="FrontPagePanel" id="NewsFeeder">
    <div id="<?=$sitename?>News">
        <h4 style="text-align:center; margin:0 0 2px 0;">
            <a href="http://bloxrl.lol/">
                <font color="graytext"><?=$sitename?> News</font>
            </a>
        </h4>
<ul style="margin:0; padding-left:15px;">
        <?php 
if ($loggedin == 'yes') {

    $stmt = $con->query("SELECT * FROM news ORDER BY id DESC LIMIT 5");
    while ($n = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo '<li><a href="'.$n['url'].'">'.$n['title'].'</a><br>';
    }

    include $_SERVER['DOCUMENT_ROOT'].'/randomv2.php';
    echo '</div>';
} else {
    ?>
    <div id="Figure">
      <a id="ctl00_cphRoblox_LoginView1_ImageFigure" disabled="disabled" title="Figure" onclick="return false" style="display:inline-block;">
        <img src="/renders/render_user_1.png" style="width: 55px; height: 65px;" border="0" alt="Figure" blankurl="http://t1.roblox.com:80/blank-115x130.gif"/>
      </a>
    </div>
    <?php
}
?>
    </div>
</div>
</ul>

        </div><div style="clear: both;"></div>
<?php require_once($_SERVER['DOCUMENT_ROOT']."/maincore/footer.php");?>
<?php endif; ?>
<title>Free Games At <?=$sitelink4?></title>
<?php if (
    $theme == '2009theme' ||
    $theme == 'Roblox' ||
    $theme == 'Hydra Theme' ||
    $theme == 'BlockVerse Theme' ||
    $theme == 'nostro' ||
    $theme == 'GoodBlox' ||
    $theme == '???' ||
    $theme == 'Lenoboy theme' ||
    $theme == 'dark'
): ?>
<div id="Body">

<div id="SplashContainer">
		<div id="SignInPane">
			
<div id="LoginViewContainer">
	
			<div id="LoginView">
				<?php if($loggedin == 'yes') { ?><h5>Logged In</h5>
  <div id="AlreadySignedIn">
          <a title="<?=$_USER['username']?>" href="/User.aspx" style="display:inline-block;height:190px;width:152px;cursor:pointer;"><img src="/renders/render_user_<?=$_USER['id']?>.png?rand=<?php echo random_int(1,999999999999999999); ?>" style="display:inline-block;width:150px;margin-top:15px;" border="0" id="img" alt="<?=$_USER['username']?>"></a>
        <?php } else { ?><h5>Member Login</h5>
				
<div class="AspNet-Login">
            <div class="AspNet-Login"><form method="POST" action="/Login/Default.aspx">
              <div class="AspNet-Login-UserPanel">
                <label for="ctl00_cphRoblox_rbxLoginView_lvLoginView_lSignIn_UserName" id="ctl00_cphRoblox_rbxLoginView_lvLoginView_lSignIn_UserNameLabel" class="Label">Character Name</label>
                <input name="UserName" type="text" id="ctl00_cphRoblox_rbxLoginView_lvLoginView_lSignIn_UserName" tabindex="1" class="Text">
              </div>
              <div class="AspNet-Login-PasswordPanel">
                <label for="ctl00_cphRoblox_rbxLoginView_lvLoginView_lSignIn_Password" id="ctl00_cphRoblox_rbxLoginView_lvLoginView_lSignIn_PasswordLabel" class="Label">Password</label>
                <input name="Password" type="password" id="ctl00_cphRoblox_rbxLoginView_lvLoginView_lSignIn_Password" tabindex="2" class="Text">
              </div>
							<div class="AspNet-Login-SubmitPanel">
								<button type="submit" name="lb" tabindex="4" type="submit" class="Button">Login</button>
							</div>
              					 <div class="AspNet-Login-SubmitPanel">
                               <a tabindex="4" class="Button" href="Login/NewAge.aspx">Register</a>
                        </div>
							<div class="AspNet-Login-PasswordRecoveryPanel">
								<a id="ctl00_cphRoblox_rbxLoginView_lvLoginView_lSignIn_hlPasswordRecovery" tabindex="5" href="Login/ResetPasswordRequest.aspx">Forgot your password?</a>
							</div>
						</div> <?php } ?>
					
</div>
			</div>
		
</div>

			<br>
<?php 
if ($loggedin == 'yes') {
    echo '<div style="text-align:center; background-color:#eeeeee; border:1px solid black;"><br>';
    echo '<h3>'.$sitename.' News</h3>';

    $stmt = $con->query("SELECT * FROM news ORDER BY id DESC LIMIT 5");
    while ($n = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo '<a href="'.$n['url'].'">'.$n['title'].'</a><br><br><br>';
    }

    include $_SERVER['DOCUMENT_ROOT'].'/random.php';
    echo '</div>';
} else {
    ?>
    <div id="Figure">
      <a id="ctl00_cphRoblox_LoginView1_ImageFigure" disabled="disabled" title="Figure" onclick="return false" style="display:inline-block;">
        <img src="/renders/render_user_1.png" style="width: 155px; height: 185px;" border="0" alt="Figure" blankurl="http://t1.roblox.com:80/blank-115x130.gif"/>
      </a>
    </div>
    <?php
}
?>


		</div>
		
		        

<div id="RobloxAtAGlance">
    <h2><?=$sitename?> Virtual Playworld</h2>
	<h3><?=$sitename?> is Free!</h3>
	<ul id="ThingsToDo">
		<li id="Point1">
			<h3>Build your personal Place</h3>
			<div>Create buildings, vehicles, scenery, and traps with thousands of virtual bricks.</div>
		</li>
		<li id="Point2">
			<h3>Meet new friends online</h3>
			<div>Visit your friend's place, chat in 3D, and build together.</div>
		</li>
		<li id="Point3">
			<h3>Battle in the Brick Arenas</h3>
			<div>Play with the slingshot, rocket, or other brick battle tools.  Be careful not to get "bloxxed".</div>
		</li>
	</ul>
	<div id="Showcase" style="margin-right: 10px;">
        <iframe id="embedplayer" src="https://www.youtube.com/embed/neICusdquZI?si=aHKhu5NCfbpgQppR" width="400" height="326" allowfullscreen="" scrolling="off" frameborder="0" data-ruffle-polyfilled=""></iframe>
        <br><br>
      </div>
	<div id="Install">
		<div id="CompatibilityNote">Works with your<br>Windows PC!</div>
		<div id="DownloadAndPlay"><a id="ctl00_cphRoblox_RobloxAtAGlanceLoginView_RobloxAtAGlance_Anonymous_hlDownloadAndPlay" href="/Install/Default.aspx"><img src="/images/PlayNowGreenFader.gif" alt="FREE - Download and Play!" border="0"></a></div>
	</div>
	<div id="ForParents">
		<a id="ctl00_cphRoblox_RobloxAtAGlanceLoginView_RobloxAtAGlance_Anonymous_hlKidSafe" title="ROBLOX is kid-safe!" href="Parents.aspx" style="display:inline-block;"><img title="<?=$sitename?> is private safe!" src="/images/private.png" border="0"></a>
	</div>
</div>
<?php $sql = "SELECT * FROM games ORDER BY rand() LIMIT 5";
   $stmt = $conn->prepare($sql);
$stmt->execute();
$fetch = $stmt->fetchall(PDO::FETCH_ASSOC);
?>
<div id="UserPlacesPane">
  <div id="UserPlaces_Content">
    <table id="ctl00_cphRoblox_CoolPlaces_CoolPlacesDataList" cellspacing="0" border="0" width="100%">
  <tr>
					 <?php foreach ($fetch as $game):?>
    <td class="UserPlace">
        <a id="ctl00_cphRoblox_CoolPlaces_CoolPlacesDataList_ctl00_rbxContentImage" title="<?=htmlspecialchars($game['name'])?>" href="<?= "/PlaceItem.aspx?ID=" . $game['id'] ?>" style="display:inline-block;cursor:pointer;"> <img src="/Thumbs/Places/<?=$game['id']?>.png" onerror="this.src='/images/unavail.png'" style="width: 120px; height: 70px;" border="0" alt="<?=htmlspecialchars($game['name']) ?>"/></a>
      </td>
      <?php endforeach; ?>
  </tr>
</table>
  </div>
  <div id="UserPlaces_Header">
    <h3>Cool Places</h3>
    <p>Check out some of our favorite <?=$sitename?> places!</p>
  </div>
  <div id="ctl00_cphRoblox_CoolPlaces_ie6_peekaboo" style="clear: both"></div>
</div>
  </div>

        </div>
		<?php
require_once($_SERVER["DOCUMENT_ROOT"]."/maincore/foot.php");
?>
		<?php endif; ?>
		