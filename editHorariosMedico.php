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

$id_horario = (int) ($data['id_horario'] ?? 0);
$diaSemana = (int) ($data['dia'] ?? 0);
$hora_inicio = $data['hora_inicio'] ?? null;
$hora_cese = $data['hora_cese'] ?? null;
$estatus = $data['estatus'] ?? null;


/* 🔹 UPDATE usuarios_generales */
$stmt1 = $conexion->prepare("
    UPDATE horarios_disponibles
    SET dia = ?, 
        hora_inicio = ?,
         hora_cese = ?,
          estatus = ?
    WHERE horario_id = ?
");

$stmt1->bind_param(
    "isssi",
    $diaSemana,
    $hora_inicio,
    $hora_cese,
    $estatus,
    $id_horario
);

/* Ejecutar ambos */
$ok1 = $stmt1->execute();

if ($ok1) {
    echo json_encode([
        "success" => true,
        "message" => "Datos actualizados correctamente"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Error al actualizar los datos"
    ]);
}

$stmt1->close();
$conexion->close();