<?php
require $_SERVER["DOCUMENT_ROOT"] . '/maincore/config.php';

if (!isset($_USER['id'])) {
    echo "Not logged in.";
    exit;
}

try {

    $db->beginTransaction();

    $itemId   = (int)($_GET['id'] ?? 0);
    $currency = $_POST['currency'] ?? '';

    $stmt = $db->prepare("SELECT * FROM catalog WHERE id = ? LIMIT 1");
    $stmt->execute([$itemId]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$item) {
        throw new Exception("Item not found.");
    }

    if ($item['status'] !== 'accepted') {
        throw new Exception("Item not for sale.");
    }

    $stmt = $db->prepare("SELECT 1 FROM owned_items WHERE itemid=? AND ownerid=? LIMIT 1");
    $stmt->execute([$itemId, $_USER['id']]);
    if ($stmt->fetch()) {
        throw new Exception("You already own this item.");
    }

    $price = 0;

    if ($currency === 'free' && $item['currency'] === 'free') {
        $price = 0;
    } elseif ($currency === 'bux' && in_array($item['currency'], ['bux','both'])) {
        $price = (int)$item['price_bux'];
    } elseif ($currency === 'tix' && in_array($item['currency'], ['tix','both'])) {
        $price = (int)$item['price_tix'];
    } else {
        throw new Exception("Invalid purchase option.");
    }

    $userBalance = (int)$_USER[$currency] ?? 0;

    if ($price > 0 && $userBalance < $price) {
        throw new Exception("Not enough funds.");
    }

    if ($price > 0) {
        $stmt = $db->prepare("UPDATE users SET `$currency` = `$currency` - ? WHERE id = ?");
        $stmt->execute([$price, $_USER['id']]);
    }

    if ($price > 0 && $item['creator_id'] != $_USER['id']) {
        $stmt = $db->prepare("UPDATE users SET `$currency` = `$currency` + ? WHERE id = ?");
        $stmt->execute([$price, $item['creator_id']]);
    }

    $stmt = $db->prepare("INSERT INTO owned_items (itemid, ownerid, type) VALUES (?, ?, ?)");
    $stmt->execute([$itemId, $_USER['id'], $item['type']]);

    $db->commit();

    echo "OK";
    exit;

} catch (Exception $e) {

    if ($db->inTransaction()) {
        $db->rollBack();
    }

    echo $e->getMessage();
    exit;
}