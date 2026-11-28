<?php

include 'conexion.php';
require_once 'cors.php';
require_once __DIR__ . '/helpers.php';

$data = getJsonInput();

$idUsuario = $data['id_usuario'];

$sql = 'SELECT cm.*, m.cedula AS cedulaMedcio, m.nombre, m.apellido, p.nombre AS nombre_paciente, p.cedula AS cedulaPaciente, p.apellido AS apellido_paciente  FROM consultas_medicas cm JOIN medicos m ON m.id_usuario = cm.id_med JOIN pacientes p ON p.id_usuario = cm.id_user WHERE cm.id_user = ? ORDER BY cm.fecha DESC
LIMIT 5';

$stmt = $conexion->prepare($sql);
$stmt->bind_param(
    "i",
    $idUsuario,
);

if ($stmt->execute()) {
    $resultado = $stmt->get_result();
    $consultas = [];

    // Guardamos cada fila en un array
    while ($fila = $resultado->fetch_assoc()) {
        $consultas[] = $fila;
    }

    // Enviamos el array como JSON
    // echo json_encode($consultas);
     jsonResponse([
        "success" => true,
        "message" => "Paciente regsitro su cita de forma correcta",
        "consultas" => $consultas
    ]);
} else {
    jsonResponse([
        "success" => false,
        "message" => "Error al ejecutar la consulta",
    ], 500);
    // Si hay error, enviamos un código de estado 500
    // http_response_code(500);
    // echo json_encode(["error" => "Error al ejecutar la consulta: " . $stmt->error]);
}

$stmt->close();
$conexion->close();