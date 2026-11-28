<?php

include 'conexion.php';
require_once 'cors.php';
require_once __DIR__ . '/helpers.php';

requireMethod('POST');

$data = getJsonInput();

$id_medico = (int) ($data['id_medico'] ?? 0);

try{

    $sql = 'SELECT cm.*, m.cedula AS cedulaMedcio, m.nombre, m.apellido, p.nombre AS nombre_paciente, p.cedula AS cedulaPaciente, p.apellido AS apellido_paciente  FROM consultas_medicas cm JOIN medicos m ON m.id_usuario = cm.id_med JOIN pacientes p ON p.id_usuario = cm.id_user WHERE cm.id_med = ?';

    $stmt = $conexion->prepare($sql);

    $stmt->bind_param(
        "i",
        $id_medico
    );

    mysqli_stmt_execute($stmt);

    // 4. Obtenemos el resultado
    $resultado = mysqli_stmt_get_result($stmt);

    $medicos = [];
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $medicos[] = $fila;
    }

    if (!$medicos) {
        jsonResponse([
            "success" => false,
            "message" => "No se encontraron citas específicas para el médico con ID: $id_medico"
        ], 404);
    }

    jsonResponse([
        "success" => true,
        "message" => "Citas específicas obtenidas correctamente",
        "consultas" => $medicos
    ], 200);

    /* 🧹 Limpieza */
    $stmt->close();
    $conexion->close();

    exit;

} catch (Exception $e) {
    jsonResponse([
        "success" => false,
        "message" => "Error al obtener citas específicas: " . $e->getMessage()
    ], 500);
}