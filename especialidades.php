<?php

require_once __DIR__ . '/cors.php';
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/helpers.php';

requireMethod('GET');

try{

    $sql = "SELECT * FROM especialidades";

    // $sql2 = "SELECT e.*
    //     FROM especialidades e
    //     WHERE EXISTS (
    //         SELECT 1
    //         FROM medicos m
    //         WHERE m.id_especialidad = e.id_especialidad
    // )";
    
    $resultado = mysqli_query($conexion, $sql);

    if (!$resultado) {
        throw new Exception("Error al ejecutar la consulta de especialidades");
    }

    $especialidades = [];

    while ($fila = mysqli_fetch_assoc($resultado)) {
        $especialidades[] = $fila;
    }

     $resultado->free();
     $conexion->close();

        jsonResponse([
            "success" => true,
            "message" => "Especialidades obtenidas correctamente",
            "data" => $especialidades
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
        "message" => "Error interno al obtener las especialidades"
    ], 500);
}


?>