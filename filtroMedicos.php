<?php

require_once 'cors.php';
include 'conexion.php';
require_once __DIR__ . '/helpers.php';

requireMethod('POST');

$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($method === 'POST') {
        // --- Lógica para filtrar por Especialidad ---
        $data = getJsonInput();
        $especialidad_id = $data['especialidad_id'] ?? null;

        if (!$especialidad_id) {
            jsonResponse(["success" => false, "message" => "Debe enviar el id de la especialidad"], 400);
            exit;
        }

        $sql = "SELECT m.cedula, m.id_usuario, m.nombre, m.apellido, m.fecha_nacimiento, m.telefono, m.fotoPerfil, m.id_especialidad, m.fotoPerfil, ug.email 
                FROM medicos m 
                JOIN usuarios_generales ug ON m.id_usuario = ug.id_usuario 
                WHERE m.id_especialidad = ?";
        
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $especialidad_id);

    } else if ($method === 'GET') {
        // --- Lógica para traer TODOS los médicos ---
        $sql = "SELECT m.cedula, m.id_usuario, m.nombre, m.apellido, m.fecha_nacimiento, m.telefono, m.id_especialidad, m.fotoPerfil,  ug.email, e.nombre AS especialidad 
                FROM medicos m 
                JOIN usuarios_generales ug ON m.id_usuario = ug.id_usuario 
                JOIN especialidades e ON m.id_especialidad = e.id_especialidad;";
        
        $stmt = $conexion->prepare($sql);
    } else {
        jsonResponse(["success" => false, "message" => "Método no permitido"], 405);
        exit;
    }

    // Ejecución común para ambos casos
    $stmt->execute();
    $resultado = $stmt->get_result();
    $medicos = [];

    while ($fila = $resultado->fetch_assoc()) {
        $medicos[] = $fila;
    }

    if (count($medicos) > 0) {
        jsonResponse(["success" => true, "medicos" => $medicos], 200);
    } else {
        jsonResponse(["success" => false, "message" => "No hay médicos para esta especialidad"], 404);
    }

    $stmt->close();
    $conexion->close();

} catch (Exception $e) {
    jsonResponse(["success" => false, "message" => "Error en el servidor: " . $e->getMessage()], 500);
}


