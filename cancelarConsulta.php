<?php


require_once __DIR__ . '/cors.php';
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/helpers.php';

requireMethod('POST');

$data = getJsonInput();

$idCita = (int) ($data['consulta_id'] ?? 0);

try{

    $sqlBd = "UPDATE consultas_medicas SET estado = 'cancelado' WHERE id_consulta = ?";

    $stmt = $conexion->prepare($sqlBd);
    if (!$stmt) {
        throw new Exception("Error al preparar la consulta: " . $conexion->error);
    }
    $stmt->bind_param("i", $idCita);

    if ($stmt->execute()) {
        jsonResponse([
            "success" => true,
            "mensaje" => `Consulta N $idCita sU estado fue actualido correctamente`
        ], 200);
    } else {
        jsonResponse([
            "success" => false,
            "mensaje" => "Error al cancelar la consulta"
        ], 500);
    }

} catch (Exception $e) {
    jsonResponse(['error' => $e->getMessage()], 500);
    exit;
}