<?php

include 'conexion.php';

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$medico_relac = (int) ($data['medico_relac'] ?? 0);
$diaSemana = (int) ($data['selectDias'] ?? 0);
$horaInicio = $data['horaInico'];
$horaCese = $data['horaCese'];

$sql = "INSERT INTO horarios_disponibles 
        (medico_relac , dia, hora_inicio, hora_cese) 
        VALUES (?, ?, ?, ?)";

$stmt = $conexion->prepare($sql);

$stmt->bind_param(
    "iiss",
    $medico_relac,
    $diaSemana,
    $horaInicio,
    $horaCese
);

/* S Ejecutar */
if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Horario registrado de forma correcta",
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Error al registrar el paciente"
        
    ]);
}

/* 🧹 Limpieza */
$stmt->close();
$conexion->close();

exit;
