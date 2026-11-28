<?php

require_once 'cors.php';
include 'conexion.php';
require_once __DIR__ . '/helpers.php';

requireMethod('POST');

$data = getJsonInput();

$idCita = filter_var($data['idCita'] ?? null, FILTER_VALIDATE_INT);
$estadoCita = trim((string) ($data['nuevoEstado'] ?? ''));

if (!$idCita || $idCita <= 0 || $estadoCita === '') {
    jsonResponse([
        "success" => false,
        "message" => "ID de consulta o nuevo estado inválido"
    ], 400);
}

try {
    $sqlBd = "UPDATE consultas_medicas SET estado = ? WHERE id_consulta = ?";
    $stmt = $conexion->prepare($sqlBd);

    if (!$stmt) {
        throw new Exception("Error al preparar la consulta");
    }

    $stmt->bind_param("si", $estadoCita, $idCita);

    if (!$stmt->execute()) {
        throw new Exception("Error al actualizar el estado de la consulta");
    }

    $stmt->close();
    $conexion->close();

    jsonResponse([
        "success" => true,
        "message" => "Consulta $estadoCita correctamente"
    ], 200);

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
        "message" => "Error interno al actualizar la consulta"
    ], 500);
}