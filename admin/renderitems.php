<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/header.php');

// Only admins
if (!isset($_USER) || $_USER['user_admin'] !== "Administrator") {
    header("Location: /");
    exit;
}

$stmt = $db->prepare("
    SELECT id, name, type 
    FROM catalog 
    WHERE type IN ('shirt','pants','hat')
    ORDER BY id DESC
");
$stmt->execute();
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


        <h4 style="margin:0;"><font face="Comic Sans MS" size="4">Item Renderer</font></h4>
        <p style="margin-top: 10px; font-family:Verdana; font-size:12px;">
            Select an item to send it to the renderer.  
        </p>

        <table border="1" cellspacing="0" cellpadding="5" width="100%" style="background:#f9f9f9; font-family:Comic Sans MS; font-size:12px;">
            <tr style="background:#ddd;">
                <th align="left">Name</th>
                <th align="left">Type</th>
                <th>Render</th>
            </tr>

            <?php foreach ($items as $item): ?>

                <?php
                // If hat → renderhat.php
                if ($item['type'] === 'hat') {
                    $renderLink = "/Api/renderhat.php?id=" . $item['id'];
                } else {
                    $renderLink = "/Api/render.php?type=" . $item['type'] . "&id=" . $item['id'];
                }
                ?>

                <tr>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td><?= htmlspecialchars(ucfirst($item['type'])) ?></td>
                    <td align="center">
                        <a href="<?= $renderLink ?>" target="_blank" style="font-weight:bold;">Render</a>
                    </td>
                </tr>

            <?php endforeach; ?>

        </table>


    </div>
  </div>
</div>
