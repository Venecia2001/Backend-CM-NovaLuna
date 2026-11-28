<?php

require_once __DIR__ . '/cors.php';
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/helpers.php';

requireMethod('POST');

$data = getJsonInput();

$hora = $data['hora'];
$medicoId = $data['medico_id'];
$fecha  = $data['fecha'];

try{

    $sqlValidacion = 'SELECT * FROM `consultas_medicas` WHERE id_med = ? AND fecha = ? AND hora = ? AND estado = "pendiente"';

    $stmt = $conexion->prepare($sqlValidacion);

    if (!$stmt) {
        throw new Exception("Error al preparar la consulta: " . $conexion->error);
    }

    $stmt->bind_param(
        "iss",
        $medicoId,
        $fecha,
        $hora
    );

    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        // Si entró aquí, es porque encontró al menos una fila con esos datos
        jsonResponse([
            "success" => true,
            "horaOcupada" => true, 
            "message" => "El médico ya tiene una cita programada para esta fecha y hora."
        ], 200);
    } else {
        // No hay resultados, el horario está libre
        jsonResponse([
            "success" => false,
            "horaOcupada" => false,
            "message" => "Horario disponible."
        ], 200);
    }

} catch (Exception $e) {
    jsonResponse(['error' => $e->getMessage()], 500);
    exit;
}

?>