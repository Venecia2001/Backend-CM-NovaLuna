<?php

include "conexion.php";

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

$sql = "SELECT p.*, ug.email, ug.passwordd, r.nombre AS nombre_rol 
        FROM pacientes p 
        JOIN usuarios_generales ug ON ug.id_usuario = p.id_usuario 
        JOIN roles r ON r.id_rol = ug.rol_id";
$resultado = mysqli_query($conexion, $sql);

$pacientes = [];

while ($fila = mysqli_fetch_assoc($resultado)) {
    $pacientes[] = $fila;
}

echo json_encode($pacientes);

