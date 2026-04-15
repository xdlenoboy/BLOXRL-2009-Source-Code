<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/header.php');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Solo administradores
if (!isset($_USER) || $_USER['user_admin'] !== 'Administrator') {
    die("No admin, NO PASS!");
}

// Ruta del archivo de estado
$status_file = $_SERVER["DOCUMENT_ROOT"] . "/maincore/maintenance_status.php";

// Si no existe, lo crea
if (!file_exists($status_file)) {
    file_put_contents($status_file, "<?php\n\$maintenance = 'no';\n?>");
}

// Incluye el archivo de estado
include($status_file);

// Cambiar estado si se envía el formulario
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $new_status = ($_POST["action"] === "enable") ? 'yes' : 'no';
    if (is_writable(dirname($status_file))) {
        file_put_contents($status_file, "<?php\n\$maintenance = '$new_status';\n?>");
        $maintenance = $new_status;
        $message = "<p style='color:lime;'>Maintenance mode updated successfully!</p>";
    } else {
        $message = "<p style='color:red;'>Error: No permission to write in maincore directory.</p>";
    }
}
?>
<title><?=$sitename?> - Maintenance</title>
<center>
<div class="admin-container">
    <a href="index.php" class="back-button">← Back</a>
    <h2 class="admin-title"> Maintenance Mode</h2>

    <div class="admin-box">
        <p>Current status:
            <?php if ($maintenance === 'yes'): ?>
                <span style="color:#ff4444;font-weight:bold;">ENABLED</span>
            <?php else: ?>
                <span style="color:#44ff44;font-weight:bold;">DISABLED</span>
            <?php endif; ?>
        </p>

        <?php if (isset($message)) echo $message; ?>

        <form method="post">
            <?php if ($maintenance === 'no'): ?>
                <button type="submit" name="action" value="enable" class="admin-btn red">Enable Maintenance</button>
            <?php else: ?>
                <button type="submit" name="action" value="disable" class="admin-btn green">Disable Maintenance</button>
            <?php endif; ?>
        </form>
    </div>
</div>
<center>
<?php require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/foot.php'); ?>
