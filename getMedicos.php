<?php 

include "conexion.php";

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

$sql = "SELECT m.cedula, m.id_usuario, m.nombre, m.apellido, m.fecha_nacimiento, m.telefono, m.id_especialidad, ug.id_usuario, ug.email, ug.passwordd, esp.nombre AS nombreEsp
         FROM medicos m JOIN usuarios_generales ug ON m.id_usuario = ug.id_usuario JOIN especialidades esp 
    ON m.id_especialidad = esp.id_especialidad;";
$resultado = mysqli_query($conexion, $sql);

$medicos = [];

while ($fila = mysqli_fetch_assoc($resultado)) {
    $medicos[] = $fila;
}

echo json_encode($medicos);