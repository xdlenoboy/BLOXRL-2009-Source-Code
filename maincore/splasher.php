<?php
class Splasher {

    public static function GetRandomSplash() {
        global $db;

        $stmt = $db->query("SELECT message FROM splashes ORDER BY RAND() LIMIT 1");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row || empty($row['message'])) {
            return null;
        }

        return $row['message'];
    }

    public static function GenerateSplashHeader() {
        $splash = self::GetRandomSplash();

        if ($splash === null) {
            return;
        }
        $alertText  = $splash;

        if (substr($splash, 0, 6) === '!array') {
            $alertText  = substr($splash, 6);
        }

        $alertText = htmlspecialchars($alertText, ENT_QUOTES, 'UTF-8');

        echo "
        <div class='SystemAlert'>
            <div class='SystemAlertText CustomAlert'>
                <div class='Exclamation'></div>
                <div>{$alertText}</div>
            </div>
        </div>
        ";
    }
}
?>
