<?php

require_once 'cors.php';
include 'conexion.php';
require_once __DIR__ . '/helpers.php';

requireMethod('POST');

$data = getJsonInput();

$id_medico = (int) ($data['medico_relac'] ?? 0);

try{

    $sql = 'SELECT `horario_id`, `medico_relac`, `dia`, `hora_inicio`, `hora_cese`, `estatus` FROM `horarios_disponibles` WHERE medico_relac = ?';

    $stmt = $conexion->prepare($sql);

    $stmt->bind_param(
        "i",
        $id_medico
    );

    $stmt->execute();

    // 4. Obtenemos el resultado
    $resultado = $stmt->get_result();

    $horarios = [];
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $horarios[] = $fila;
    }

    if (!$horarios) {
        jsonResponse([
            "success" => false,
            "message" => "No se encontraron horarios para el médico con ID: $id_medico"
        ], 404);
    }
    
    jsonResponse([
        "success" => true,
        "message" => "Horarios obtenidos correctamente",
        "horarios" => $horarios
    ], 200);

    /* 🧹 Limpieza */
    $stmt->close();
    $conexion->close();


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
        "message" => "Error interno al obtener los horarios del médico"
    ], 500);
}