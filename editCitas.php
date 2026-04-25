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

$idCita = (int) ($data['idCita'] ?? 0);
$estadoCita = $data['nuevoEstado'] ?? null;

$sqlBd = "UPDATE consultas_medicas SET estado = ? WHERE id_consulta = ?";

$stmt = $conexion->prepare($sqlBd);
$stmt->bind_param("si", $estadoCita, $idCita);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "mensaje" => `Consulta fue $estadoCita correctamente`
    ]);
} else {
    echo json_encode([
        "success" => false,
        "mensaje" => "Error al cancelar la consulta"
    ]);
}