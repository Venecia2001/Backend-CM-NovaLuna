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

$idEsp = (int) ($data['idEsp'] ?? 0);

$stmt = $conexion->prepare("
     DELETE FROM `especialidades` WHERE id_especialidad  = ?
");

$stmt->bind_param(
    "i",
    $idEsp
);

/* S Ejecutar */
if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Se elimino correcto wacho"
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