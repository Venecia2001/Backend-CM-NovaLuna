<?php

include "conexion.php";

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$idMedico = $data['id_medico'] ?? null;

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

$medicos = [];
while ($fila = mysqli_fetch_assoc($resultado)) {
    $medicos[] = $fila;
}

echo json_encode($medicos);