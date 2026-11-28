<?php

require_once __DIR__ . '/cors.php';
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/helpers.php';

requireMethod('POST');

$data = getJsonInput();

$id_medico = $data['id_medico'] ?? null;

try {

    $sql = 'SELECT * FROM `horarios_disponibles` WHERE medico_relac = ?';

    $stmt = $conexion->prepare($sql);

    if (!$stmt) {
        throw new Exception("Error al preparar la consulta: " . $conexion->error);
    }

    $stmt->bind_param(
        "i",
        $id_medico,
    );

    mysqli_stmt_execute($stmt);

    // 4. Obtenemos el resultado
    $resultado = mysqli_stmt_get_result($stmt);

    $medicosHorarios = [];
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $medicosHorarios[] = $fila;
    }

    $stmt->close();
    $conexion->close();

    jsonResponse([
        "success" => true,
        "message" => "Horarios obtenidos correctamente",
        "horarios" => $medicosHorarios
    ], 200);


} catch (Exception $e) {
    jsonResponse(['error' => $e->getMessage()], 500);
    exit;
}



