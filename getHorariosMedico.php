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

$id_medico = (int) ($data['medico_relac'] ?? 0);

$sql = 'SELECT `horario_id`, `medico_relac`, `dia`, `hora_inicio`, `hora_cese`, `estatus` FROM `horarios_disponibles` WHERE medico_relac = ?';

$stmt = $conexion->prepare($sql);

$stmt->bind_param(
    "i",
    $id_medico
);

mysqli_stmt_execute($stmt);

// 4. Obtenemos el resultado
$resultado = mysqli_stmt_get_result($stmt);

$horarios = [];
while ($fila = mysqli_fetch_assoc($resultado)) {
    $horarios[] = $fila;
}

echo json_encode($horarios);

/* 🧹 Limpieza */
$stmt->close();
$conexion->close();

exit;