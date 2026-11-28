<?php

include 'conexion.php';
require_once 'cors.php';
require_once __DIR__ . '/helpers.php';

requireMethod('POST');

$data = getJsonInput();

$medico_relac = (int) ($data['medico_relac'] ?? 0);
$diaSemana = (int) ($data['selectDias'] ?? 0);

$horaInicio  = trim((string) ($data['horaInicio'] ?? ''));
$horaCese    = trim((string) ($data['horaCese'] ?? ''));

if ($medico_relac <= 0 || $diaSemana <= 0 || $horaInicio === '' || $horaCese === '') {
    jsonResponse([
        "success" => false,
        "message" => "Debe completar todos los campos del horario"
    ], 400);
}

try {

    $sqlValidacion = "SELECT COUNT(*) AS total FROM horarios_disponibles 
                    WHERE medico_relac = ? AND dia = ? AND hora_inicio = ? AND hora_cese = ?";

    $stmtValidacion = $conexion->prepare($sqlValidacion);

    if (!$stmtValidacion) {
        throw new Exception("Error al preparar la consulta de validación");
    }

    $stmtValidacion->bind_param("iiss", $medico_relac, $diaSemana, $horaInicio, $horaCese);

    if (!$stmtValidacion->execute()) {
        throw new Exception("Error al ejecutar la consulta de validación");
    }

    $resultadoValidacion = $stmtValidacion->get_result();
    $filaValidacion = mysqli_fetch_assoc($resultadoValidacion);

    if ($filaValidacion['total'] > 0) {
        jsonResponse([
            "success" => false,
            "message" => "El horario ya está registrado para este médico y día"
        ], 400);
    }

    $sql = "INSERT INTO horarios_disponibles (medico_relac, dia, hora_inicio, hora_cese)
            VALUES (?, ?, ?, ?)";

    $stmt = $conexion->prepare($sql);

    if (!$stmt) {
        throw new Exception("Error al preparar la consulta");
    }

    $stmt->bind_param("iiss", $medico_relac, $diaSemana, $horaInicio, $horaCese);

    if (!$stmt->execute()) {
        throw new Exception("Error al ejecutar la inserción");
    }

    $nuevoId = $conexion->insert_id;
    $stmt->close();
    $conexion->close();

    jsonResponse([
        "success" => true,
        "message" => "Horario registrado de forma correcta",
        "data" => [
            "id" => $nuevoId,
            "medico_relac" => $medico_relac,
            "dia" => $diaSemana,
            "hora_inicio" => $horaInicio,
            "hora_cese" => $horaCese
        ]
    ], 201);

} catch (Throwable $e) {
    if (isset($stmt) && $stmt instanceof mysqli_stmt) {
        $stmt->close();
    }
    if (isset($conexion) && $conexion instanceof mysqli) {
        $conexion->close();
    }

    jsonResponse([
        "success" => false,
        "message" => "Error interno al registrar el horario"
    ], 500);
}
