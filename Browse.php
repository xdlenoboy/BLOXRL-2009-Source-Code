<?php
require("maincore/header.php");

$resultsperpage = 10;

$usercountq = $db->query("SELECT COUNT(*) FROM users");
$usercount = $usercountq->fetchColumn();

$numberofpages = max(1, ceil($usercount / $resultsperpage));
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
if ($page < 1) $page = 1;
if ($page > $numberofpages) $page = $numberofpages;

$first = ($page - 1) * $resultsperpage;

$searchbar = isset($_POST['search']) ? trim($_POST['search']) : '';

if ($searchbar !== '') {
    $stmt = $db->prepare("SELECT * FROM users WHERE username LIKE ? ORDER BY lastseen DESC LIMIT ?, ?");
    $stmt->bindValue(1, "%".$searchbar."%", PDO::PARAM_STR);
    $stmt->bindValue(2, $first, PDO::PARAM_INT);
    $stmt->bindValue(3, $resultsperpage, PDO::PARAM_INT);
} else {
    $stmt = $db->prepare("SELECT * FROM users ORDER BY lastseen DESC LIMIT ?, ?");
    $stmt->bindValue(1, $first, PDO::PARAM_INT);
    $stmt->bindValue(2, $resultsperpage, PDO::PARAM_INT);
}

$stmt->execute();
?>

<title>People - <?=$sitename?></title>

<div id="Body">

<div id="ctl00_cphRoblox_ContainerPanel">

<div id="BrowseContainer" style="font-family: Verdana, Sans-Serif; text-align:center;">

<form method="POST">

<div id="SearchBar" class="SearchBar">

<span class="SearchBox">
<input name="search" type="text" maxlength="100"
class="TextBox"
value="<?=htmlspecialchars($searchbar)?>">
</span>

<span class="SearchButton">
<input type="submit" value="Search">
</span>

 <span class="SearchLinks"><sup><a id="ctl00_cphRoblox_ResetSearchButton" href="javascript:WebForm_DoPostBackWithOptions(new WebForm_PostBackOptions(&quot;ctl00$cphRoblox$ResetSearchButton&quot;, &quot;&quot;, true, &quot;&quot;, &quot;&quot;, false, true))">Reset</a>&nbsp;|&nbsp;</sup><a href="#"><sup>Tips</sup>
                    <span>Exact Phrase: "red brick"<br/>
                          Find ALL Terms: red and brick =OR=  red + brick<br/>
                          Find ANY Term: red or brick =OR= red | brick<br/>
                          Wildcard Suffix: tel* (Finds teleport, telamon, telephone, etc.)<br/>
                          Terms Near each other: red near brick =OR= red ~ brick<br/>
                          Excluding Terms: red and not brick =OR= red - brick<br/>
                          Grouping operations: brick and (red or blue) =OR= brick + (red | blue)<br/>
                          Combinations: "red brick" and not (tele* or tower) =OR= "red brick" - (tele* | tower)<br/>
                          Wildcard Prefix is NOT supported: *port will not find teleport, airport, etc.
                    </span></a>
                </span> 
            </div>
</form>

<div class="SearchError"></div>

<br><br>

<table class="Grid" cellspacing="0" cellpadding="4" border="0" style="border-collapse:collapse;">

<tr class="GridHeader">
<th>Avatar</th>
<th>Name</th>
<th>Status</th>
<th>Location / Last Seen</th>
</tr>

<?php
foreach ($stmt as $row) {

$online = ($row['lastseen'] + 300 >= time());

echo "<tr class='GridItem'>";

echo "<td>
<a title='".$row['username']."' href='/User.aspx?ID=".$row['id']."'>
<img src='/renders/render_user_".$row['id'].".png?rand=".rand(1,999999)."' width='75'>
</a>
</td>";

echo "<td style='word-break:break-all'>
<a href='/User.aspx?ID=".$row['id']."'>".$row['username']."</a><br>
<span>".$row['description']."</span>
</td>";

echo "<td>";

if($online){
echo "<span class='UserOnlineStatus'>Online</span>";
}else{
echo "<span class='UserOfflineStatus'>Offline</span>";
}

echo "</td>";

echo "<td>";

if($online){
echo "<span class='UserOnlineStatus'>Website</span>";
}else{
echo "<span class='UserOfflineStatus'>".date("d/m/Y g:i A", $row['lastseen'])."</span>";
}

echo "</td>";

echo "</tr>";

}
?>

<tr class="GridPager">
<td colspan="4">

<table border="0">
<tr>

<?php

$start = max(1, $page - 4);
$end = min($numberofpages, $start + 9);

if ($end - $start < 9) {
$start = max(1, $end - 9);
}

if ($page > 1) {
echo "<td><a href='/Browse.aspx?page=".($page - 1)."'>&lt;</a></td>";
}

for ($i = $start; $i <= $end; $i++) {

if ($i == $page){
echo "<td><b>$i</b></td>";
}else{
echo "<td><a href='/Browse.aspx?page=$i'>$i</a></td>";
}

}

if ($page < $numberofpages) {
echo "<td><a href='/Browse.aspx?page=".($page + 1)."'>&gt;</a></td>";
}

?>

</tr>
</table>

</td>
</tr>

</table>

</div>

</div>

</div>

<?php
require("maincore/foot.php");
?>