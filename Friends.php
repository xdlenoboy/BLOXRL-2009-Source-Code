<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/header.php');

$userid = filter_var($_REQUEST['UserID'], FILTER_SANITIZE_NUMBER_INT);

$stmt = $db->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$userid]);
$ba = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$ba) {
    die("User not found.");
}

$a = $db->prepare("
    SELECT 
        CASE 
            WHEN sent_from = ? THEN sent_to
            ELSE sent_from
        END AS friend_id
    FROM friends
    WHERE (sent_from=? OR sent_to=?) AND accepted=1
");
$a->execute([$userid, $userid, $userid]);
$friends = $a->fetchAll(PDO::FETCH_ASSOC);
$hisfriends = count($friends);

$roww = 0;
?>
<title>
  <?=$sitename?> - <?=htmlspecialchars($ba['username'])?>'s Friends
</title>

<div id="Body">
<div id="FriendsContainer">
    <div id="Friends">
        <h4><?=htmlspecialchars($ba['username'])?>'s Friends (<?=$hisfriends?>)</h4>

        <div align="center">
            Pages:
            <a href="Friends.aspx?UserID=<?=$userid?>&amp;Page=2">Next &gt;&gt;</a>
        </div>

        <table cellspacing="0" align="Center" border="0">
            <tr>
            <?php foreach ($friends as $f): 
                $friendid = $f['friend_id'];

                $b = $db->prepare("SELECT * FROM users WHERE id=?");
                $b->execute([$friendid]);
                $user = $b->fetch(PDO::FETCH_ASSOC);

                if (!$user) continue;
            ?>
                <td>
                    <div class="Friend">
                        <div class="Avatar">
                            <a title="<?=htmlspecialchars($user['username'])?>"
                               href="/User.aspx?ID=<?=$user['id']?>"
                               style="display:inline-block;cursor:pointer;">

                                <img src="/renders/render_user_<?=$user['id']?>.png?rand=<?=random_int(1, 999999999999999999)?>"
                                     width="111" height="141" border="0"
                                     alt="<?=htmlspecialchars($user['username'])?>">
                            </a>
                        </div>

                        <div class="Summary">
                            <span class="OnlineStatus">
                                <?php
                                $online = ($user['lastseen'] + 300 > time());
                                $icon = $online ? "/images/Online.gif" : "/images/Offline.gif";
                                ?>
                                <img src="<?=$icon?>" style="border-width:0px;">
                            </span>

                            <span class="Name">
                                <a href="User.aspx?ID=<?=$user['id']?>">
                                    <?=htmlspecialchars($user['username'])?>
                                </a>
                            </span>
                        </div>
                    </div>
                </td>

            <?php
                $roww++;
                if ($roww >= 6) {
                    echo "</tr><tr>";
                    $roww = 0;
                }
            endforeach; ?>
            </tr>
        </table>
    </div>
</div>
</div>
<?php require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/foot.php'); ?>