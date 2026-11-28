<?php

include 'conexion.php';
require_once 'cors.php';
require_once __DIR__ . '/helpers.php';

requireMethod('POST');

$data = getJsonInput();

$idHorario = (int) ($data['id_horario'] ?? 0);

try{

    $stmt = $conexion->prepare("
         DELETE FROM `horarios_disponibles` WHERE horario_id  = ?
    ");

    $stmt->bind_param(
        "i",
        $idHorario
    );

    
    if (!$stmt->execute()) {
        throw new Exception("Error al actualizar el estado de la consulta");
    }

    /* Ejecutar */
    if ($stmt->execute()) {
         jsonResponse([
            "success" => true,
            "message" => "Se elimino el Horario correctamente"
        ], 200);
    } else {
        jsonResponse([
            "success" => false,
            "message" => "Error al eliminar el horario"
        ], 500);
    }
    
    $stmt->close();
    $conexion->close();


} catch (Exception $e) {
    jsonResponse([
        "success" => false,
        "message" => "Error al procesar la solicitud: " . $e->getMessage()
    ], 500);
}