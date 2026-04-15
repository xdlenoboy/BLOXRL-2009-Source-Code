<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/maincore/config.php';

$page   = (int)($_POST['page'] ?? 1);
$gameId = (int)($_POST['gameid'] ?? 0);

if(!$gameId){
    exit("Invalid game.");
}

$g = $db->prepare("SELECT max_players FROM games WHERE id=?");
$g->execute([$gameId]);
$game = $g->fetch(PDO::FETCH_ASSOC);

if(!$game){
    exit("Game not found.");
}

$maxPlayers = (int)$game['max_players'];

$stmt = $db->prepare("
SELECT *
FROM game_servers
WHERE game_id=? AND status='running'
ORDER BY id DESC
");
$stmt->execute([$gameId]);

$servers = $stmt->fetchAll(PDO::FETCH_ASSOC);

if(!$servers){
    echo '<div style="text-align:center;padding:20px;">No running servers.</div>';
    exit;
}

echo '<table style="width:100%">';

foreach($servers as $server){

    $serverGameId = (int)$server['game_id'];

    $p = $db->prepare("
        SELECT u.id, u.username
        FROM serverplayers sp
        JOIN users u ON sp.userid = u.id
        WHERE sp.serverid = ?
    ");
    $p->execute([$serverGameId]);

    $players = $p->fetchAll(PDO::FETCH_ASSOC);
    $playerCount = count($players);

    echo '<tr>';

    echo '<td width="180" valign="top">';
    echo ''.$playerCount.' of '.$maxPlayers.' players max<br><br>';

    if($playerCount >= $maxPlayers){
        echo '<input type="button" class="Button Disabled" value="Full" disabled>';
    }else{
        echo '<input type="button" class="Button" value="Join" onclick="join()">';
    }

    echo '</td>';

    echo '<td valign="top">';

    if($players){

        foreach($players as $user){

            $uid = (int)$user['id'];
            $uname = htmlspecialchars($user['username']);

            echo '<a href="/User.aspx?ID='.$uid.'" title="'.$uname.'">';
            echo '<img src="/renders/render_user_'.$uid.'.png?rand='.random_int(1,999999999).'" height="80" style="margin:2px">';
            echo '</a>';

        }

    } else {

        echo '<span style="color:#777;">No players in this server.</span>';

    }

    echo '</td>';
    echo '</tr>';
}

echo '</table>';