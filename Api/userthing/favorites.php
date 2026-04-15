<?php
// Agregar favorito
function addFavorite($con, $id_usuario, $type, $objectId) {
    $stmt = $con->prepare("INSERT IGNORE INTO favorites (id_usuario, type, object_id) VALUES (:id_usuario, :type, :object_id)");
    return $stmt->execute([
        ':id_usuario' => $id_usuario,
        ':type' => $type,
        ':object_id' => $objectId
    ]);
}

// Quitar favorito
function removeFavorite($con, $id_usuario, $type, $objectId) {
    $stmt = $con->prepare("DELETE FROM favorites WHERE id_usuario = :id_usuario AND type = :type AND object_id = :object_id");
    return $stmt->execute([
        ':id_usuario' => $id_usuario,
        ':type' => $type,
        ':object_id' => $objectId
    ]);
}

function isFavorite($con, $id_usuario, $type, $objectId) {
    $stmt = $con->prepare("SELECT 1 FROM favorites WHERE id_usuario = :id_usuario AND type = :type AND object_id = :object_id LIMIT 1");
    $stmt->execute([
        ':id_usuario' => $id_usuario,
        ':type' => $type,
        ':object_id' => $objectId
    ]);
    return $stmt->fetch() !== false;
}

function getFavorites($con, $id_usuario, $type = null) {
    $sql = "SELECT * FROM favorites WHERE id_usuario = :id_usuario";
    if($type) $sql .= " AND type = :type";
    $stmt = $con->prepare($sql);

    $params = [':id_usuario' => $id_usuario];
    if($type) $params[':type'] = $type;

    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
