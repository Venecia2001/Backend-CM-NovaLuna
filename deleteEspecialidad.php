<?php 

require_once __DIR__ . '/cors.php';
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/helpers.php';

requireMethod('POST');

$data = getJsonInput();

$idEsp = (int) ($data['idEsp'] ?? 0);

try{

    $stmt = $conexion->prepare("
     DELETE FROM `especialidades` WHERE id_especialidad  = ?
    ");

    $stmt->bind_param(
        "i",
        $idEsp
    );

    /* S Ejecutar */
    if ($stmt->execute()) {
        jsonResponse([
            "success" => true,
            "message" => "Se elimino correctomente"
        ], 200);
    } else {
        jsonResponse([
            "success" => false,
            "message" => "Error al editar los datos eld paciente" 
        ], 500);
    }

    $stmt->close();
    $conexion->close();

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
        "message" => "Error interno al eliminar la especialidad"
    ], 500);
}