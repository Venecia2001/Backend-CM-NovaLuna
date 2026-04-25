<?php

include 'conexion.php';

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");


$data = json_decode(file_get_contents("php://input"), true);

$hora = $data['hora'];
$medicoId = $data['medico_id'];
$fecha  = $data['fecha'];

$sqlValidacion = 'SELECT * FROM `consultas_medicas` WHERE id_med = ? AND fecha = ? AND hora = ? AND estado = "pendiente"';

$stmt = $conexion->prepare($sqlValidacion);

$stmt->bind_param(
    "iss",
    $medicoId,
    $fecha,
    $hora
);

$stmt->execute();

// Obtenemos el resultado
$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    // Si entró aquí, es porque encontró al menos una fila con esos datos
    echo json_encode([
        "success" => true,
        "horaOcupada" => true, 
        "message" => "El médico ya tiene una cita programada para esta fecha y hora."
    ]);
} else {
    // No hay resultados, el horario está libre
    echo json_encode([
        "success" => false,
        "horaOcupada" => false,
        "message" => "Horario disponible."
    ]);
}
?>