<?php
require 'conexion.php';
$id = intval($_GET['id'] ?? 0);
if ($id > 0) {
    // obtener nombre imagen
    $stmt = $conn->prepare("SELECT imagen FROM productos WHERE id = ?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows) {
        $img = $res->fetch_assoc()['imagen'];
        if (!empty($img) && file_exists(__DIR__ . "/uploads/" . $img)) {
            @unlink(__DIR__ . "/uploads/" . $img);
        }
    }
    $stmt = $conn->prepare("DELETE FROM productos WHERE id = ?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
}
header("Location: index.php");
exit;
