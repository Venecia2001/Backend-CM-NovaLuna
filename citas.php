<?php

include 'conexion.php';

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");


$sql = "SELECT cm.*, m.cedula AS cedulaMedcio, m.nombre, m.apellido, p.nombre AS nombre_paciente, p.cedula AS cedulaPaciente FROM consultas_medicas cm JOIN medicos m ON m.id_usuario = cm.id_med JOIN pacientes p ON p.id_usuario = cm.id_user";
$resultado = mysqli_query($conexion, $sql);

$citas = [];

while ($fila = mysqli_fetch_assoc($resultado)) {
    $citas[] = $fila;
}

echo json_encode($citas);


// FROM usuarios u JOIN medicos m ON m.id_medico = u.id 
?>