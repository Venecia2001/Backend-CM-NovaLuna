<?php

require_once __DIR__ . '/cors.php';
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/helpers.php';

requireMethod('GET');

try{

    $sql = "SELECT p.*, ug.email, ug.passwordd, r.nombre AS nombre_rol 
        FROM pacientes p 
        JOIN usuarios_generales ug ON ug.id_usuario = p.id_usuario 
        JOIN roles r ON r.id_rol = ug.rol_id";

    
        $resultado = $conexion->query($sql);

        if (!$resultado) {
            throw new Exception("Error al consultar los pacientes");
        }

        $pacientes = [];
        while ($fila = $resultado->fetch_assoc()) {
            $pacientes[] = $fila;
        }

        $resultado->free();
        $conexion->close();

        jsonResponse([
            "success" => true,
            "message" => "Pacientes obtenidos correctamente",
            "data" => $pacientes
        ], 200);

} catch (Exception $e) {
    jsonResponse([
        "success" => false,
        "message" => "Error al procesar la solicitud: " . $e->getMessage()
    ], 500);
}



