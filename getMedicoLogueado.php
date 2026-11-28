<?php

include "conexion.php";
require_once 'cors.php';
require_once __DIR__ . '/helpers.php';

requireMethod('POST');

$data = getJsonInput();

$idMedico = $data['id_medico'] ?? null;

if (!$idMedico || $idMedico <= 0) {
    jsonResponse([
        "success" => false,
        "message" => "El ID de médico es obligatorio y debe ser un número válido"
    ], 400);
}

try{

$sql = "SELECT m.cedula, m.id_usuario, m.nombre, m.apellido, m.fecha_nacimiento, m.telefono, m.id_especialidad, m.fotoPerfil, ug.id_usuario, ug.email, ug.passwordd, esp.nombre AS nombreEsp
         FROM medicos m JOIN usuarios_generales ug ON m.id_usuario = ug.id_usuario JOIN especialidades esp 
    ON m.id_especialidad = esp.id_especialidad WHERE ug.id_usuario = ?;";

$stmt = mysqli_prepare($conexion, $sql);

// 2. Vinculamos el parámetro (la "i" significa que el ID es un Integer/Entero)
mysqli_stmt_bind_param($stmt, "i", $idMedico);

// 3. Ejecutamos
mysqli_stmt_execute($stmt);

// 4. Obtenemos el resultado
$resultado = mysqli_stmt_get_result($stmt);

$medico = [];
while ($fila = mysqli_fetch_assoc($resultado)) {
    $medico[] = $fila;
}

if (!$medico) {
        jsonResponse([
            "success" => false,
            "message" => "No se encontraron datos del médico"
        ], 404);
}

// echo json_encode($medicos);
jsonResponse([
        "success" => true,
        "message" => "los datos del medico se obtuvieron correctamente",
        "medico" => $medico
    ]);


}catch(Exception $e){
    if (isset($stmt) && $stmt instanceof mysqli_stmt) {
        $stmt->close();
    }
    if (isset($conexion) && $conexion instanceof mysqli) {
        $conexion->close();
    }

    jsonResponse([
        "success" => false,
        "message" => "Error interno al obtener los datos del médico"
    ], 500);
}

