<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/maincore/header.php');


$id = (int)($_GET['ID'] ?? 0);

$itemq = $db->prepare("SELECT * FROM catalog WHERE id=?");
$itemq->execute([$id]);
$item = $itemq->fetch(PDO::FETCH_ASSOC);

if (!$item || $item['creator_id'] != $_USER['id']) {
    header("Location: /");
    exit;
}

$typeNames = [
    'tshirt' => 'T-Shirt',
    'shirt'  => 'Shirt',
    'pants'  => 'Pants',
    'face'   => 'Face',
    'hat'    => 'Hat'
];
$typea = $typeNames[$item['type']] ?? 'Item';

if (isset($_POST['updatend'])) {
    $db->prepare("UPDATE catalog SET name=?, description=? WHERE id=?")
       ->execute([
           $_POST['iName'],
           $_POST['iDesc'],
           $id
       ]);
    header("Location: /Item.aspx?ID=".$id);
    exit;
}

if (isset($_POST['updateall'])) {

    if (!isset($_POST['sellItem'])) {
        $db->prepare("UPDATE catalog SET onsale=0 WHERE id=?")
           ->execute([$id]);
        header("Location: /Item.aspx?ID=".$id);
        exit;
    }

    if (isset($_POST['is_free']) || isset($_POST['free_only'])) {
        $db->prepare("
            UPDATE catalog 
            SET currency='free', price_bux=0, price_tix=0, onsale=1
            WHERE id=?
        ")->execute([$id]);

        header("Location: /Item.aspx?ID=".$id);
        exit;
    }

    $useBux = isset($_POST['use_bux']);
    $useTix = isset($_POST['use_tix']);

    if (!$useBux && !$useTix) {
        die("Choose a currency or mark item as Free.");
    }

    $priceBux = $useBux ? max(0, (int)$_POST['price_bux']) : 0;
    $priceTix = $useTix ? max(0, (int)$_POST['price_tix']) : 0;

    if ($useBux && $priceBux < 1) die("Bux price must be at least 1");
    if ($useTix && $priceTix < 1) die("Tix price must be at least 1");

    if ($useBux && $useTix) $currency = 'both';
    elseif ($useBux)        $currency = 'bux';
    else                    $currency = 'tix';

    $db->prepare("
        UPDATE catalog 
        SET currency=?, price_bux=?, price_tix=?, onsale=1
        WHERE id=?
    ")->execute([$currency, $priceBux, $priceTix, $id]);

    header("Location: /Item.aspx?ID=".$id);
    exit;
}
?>


<div id="Body">
<div id="EditItemContainer">
<div id="EditItem">

<h2>Edit <?=$typea?></h2>

<form method="post">
<div id="ItemName">
    <b>Name:</b><br>
    <input name="iName" class="TextBox" maxlength="64" value="<?=htmlspecialchars($item['name'])?>">
</div>

<div id="ItemDescription">
    <b>Description:</b><br>
    <textarea name="iDesc" class="MultilineTextBox"><?=htmlspecialchars($item['description'])?></textarea>
</div>

<div class="Buttons">
    <input type="submit" name="updatend" class="Button" value="Update">
    <a href="/Item.aspx?id=<?=$id?>" class="Button">Cancel</a>
</div>
</form>

<form method="post">
<div id="SellThisItem">
<fieldset>
<legend>Sell this Item</legend>

<div class="SellThisItemRow">
<input type="checkbox" id="sellItemChk" name="sellItem" <?=$item['onsale'] ? 'checked' : ''?>>
<label>Sell this Item</label>
</div>

<div id="PricingPanel" <?=$item['onsale'] ? '' : 'style="display:none;"'?>>

<div style="text-align:center;margin:10px;">
<label>
<input type="checkbox" id="isFreeChk" name="is_free" <?=$item['currency']==='free'?'checked':''?>>
Free Item
</label>
&nbsp;&nbsp;
<label>
<input type="checkbox" id="freeOnlyChk" name="free_only">
idk
</label>
</div>

<div style="text-align:center;margin-bottom:10px;">
<label>
<input type="checkbox" id="buxChk" name="use_bux"
<?=in_array($item['currency'],['bux','both'])?'checked':''?>>
Bux
</label>

<label>
<input type="checkbox" id="tixChk" name="use_tix"
<?=in_array($item['currency'],['tix','both'])?'checked':''?>>
Tix
</label>
</div>

<div style="text-align:center;">
Bux:
<input type="number" id="buxPrice" name="price_bux" value="<?=$item['price_bux']?>" style="width:60px;">
Tix:
<input type="number" id="tixPrice" name="price_tix" value="<?=$item['price_tix']?>" style="width:60px;">
</div>

</div>
</fieldset>
</div>

<div class="Buttons">
<input type="submit" name="updateall" class="Button" value="Update">
<a href="/Item.aspx?ID=<?=$id?>" class="Button">Cancel</a>
</div>

</form>
</div>
</div>
</div>

<script>
function updatePricing() {

    if ($("#isFreeChk").is(":checked")) {
        $("#buxChk,#tixChk").prop("checked",false).prop("disabled",true);
        $("#buxPrice,#tixPrice").val(0).prop("disabled",true);
        return;
    }

    $("#buxChk,#tixChk").prop("disabled",false);
    $("#buxPrice").prop("disabled", !$("#buxChk").is(":checked"));
    $("#tixPrice").prop("disabled", !$("#tixChk").is(":checked"));

    if ($("#freeOnlyChk").is(":checked")) {
        $("#isFreeChk").prop("checked",true);
        updatePricing();
    }
}

$("#sellItemChk").change(function(){
    $("#PricingPanel").toggle(this.checked);
});

$("#isFreeChk,#freeOnlyChk,#buxChk,#tixChk").change(updatePricing);
$(document).ready(updatePricing);
</script>
