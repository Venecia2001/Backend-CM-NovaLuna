<?php

require_once __DIR__ . '/cors.php';
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/helpers.php';

requireMethod('GET');

try{
    $sql = "SELECT cm.*, m.cedula AS cedulaMedcio, m.nombre, m.apellido, p.nombre AS nombre_paciente, p.cedula AS cedulaPaciente FROM consultas_medicas cm JOIN medicos m ON m.id_usuario = cm.id_med JOIN pacientes p ON p.id_usuario = cm.id_user";
    $resultado = mysqli_query($conexion, $sql);

    // if (!$resultado) {
    //     throw new Exception("Error al obtener las citas: " . mysqli_error($conexion));
    // }

    $citas = [];

    while ($fila = mysqli_fetch_assoc($resultado)) {
        $citas[] = $fila;
    }

    if (empty($citas)) {
        jsonResponse(['message' => 'No se encontraron citas'], 404);
    }

    $conexion->close();
    
    jsonResponse([
        "success" => true,
        "message" => "citas obtenidas correctamente",
        "citas" => $citas
    ], 201);

} catch (Exception $e) {
    jsonResponse(['error' => $e->getMessage()], 500);
}

