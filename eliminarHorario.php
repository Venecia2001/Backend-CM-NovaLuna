<?php

include 'conexion.php';
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$idHorario = (int) ($data['id_horario'] ?? 0);

$stmt = $conexion->prepare("
     DELETE FROM `horarios_disponibles` WHERE horario_id  = ?
");

$stmt->bind_param(
    "i",
    $idHorario
);

/* S Ejecutar */
if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Se elimino el Horario correctamente wacho"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Error al editar los datos eld paciente"
        
    ]);
}

/* 🧹 Limpieza */
$stmt->close();
$conexion->close();

exit;