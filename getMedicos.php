<?php 
require_once __DIR__ . '/cors.php';
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/helpers.php';

requireMethod('GET');

    try{

        $sql = "SELECT m.cedula, m.id_usuario, m.nombre, m.apellido, m.fecha_nacimiento, m.telefono, m.id_especialidad, ug.id_usuario, ug.email, ug.passwordd, esp.nombre AS nombreEsp
                FROM medicos m JOIN usuarios_generales ug ON m.id_usuario = ug.id_usuario JOIN especialidades esp 
            ON m.id_especialidad = esp.id_especialidad;";

        $resultado = mysqli_query($conexion, $sql);

        if (!$resultado) {
                throw new Exception("Error al consultar los pacientes");
        }

        $medicos = [];

        while ($fila = mysqli_fetch_assoc($resultado)) {
            $medicos[] = $fila;
        }

        $resultado->free();
        $conexion->close();

        jsonResponse([
            "success" => true,
            "message" => "Medicos obtenidos correctamente",
            "data" => $medicos
        ], 200);

    }  catch (Exception $e) {
        jsonResponse([
            "success" => false,
            "message" => "Error al procesar la solicitud: " . $e->getMessage()
        ], 500);
    }
