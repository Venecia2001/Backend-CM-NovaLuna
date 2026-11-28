<?php

require_once __DIR__ . '/cors.php';
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/helpers.php';

requireMethod('POST');

$data = getJsonInput();

$idUser = (int) ($data['idUser'] ?? 0);

if (!$idUser || $idUser <= 0) {
    jsonResponse([
        "success" => false,
        "message" => "El ID de usuario es obligatorio y debe ser un número válido"
    ], 400);
}

try {
    $stmt = $conexion->prepare("
         DELETE FROM `usuarios_generales` WHERE id_usuario  = ?
    ");

    if (!$stmt) {
        throw new Exception("Error al preparar la consulta de eliminación");
    }

    $stmt->bind_param(
        "i",
        $idUser
    );

    if (!$stmt->execute()) {
        throw new Exception("Error al ejecutar la eliminación del usuario");
    }

    $filasAfectadas = $stmt->affected_rows;

    $stmt->close();
    $conexion->close();

    if ($filasAfectadas <= 0) {
        jsonResponse([
            "success" => false,
            "message" => "No se encontró el usuario para eliminar"
        ], 404);
    }

    jsonResponse([
        "success" => true,
        "message" => "Se eliminó correctamente"
    ], 200);

} catch (Throwable $e) {
    if (isset($stmt) && $stmt instanceof mysqli_stmt) {
        $stmt->close();
    }
    if (isset($conexion) && $conexion instanceof mysqli) {
        $conexion->close();
    }

    error_log($e->getMessage());

    jsonResponse([
        "success" => false,
        "message" => "Error interno al eliminar el usuario"
    ], 500);
}
