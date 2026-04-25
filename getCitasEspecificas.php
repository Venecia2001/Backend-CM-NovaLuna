<?php

include 'conexion.php';
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$id_medico = (int) ($data['id_medico'] ?? 0);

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

echo json_encode($medicos);

/* 🧹 Limpieza */
$stmt->close();
$conexion->close();

exit;