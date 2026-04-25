<?php

include 'conexion.php';

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");


$sql = "SELECT * FROM especialidades";
$resultado = mysqli_query($conexion, $sql);

$especialidades = [];

while ($fila = mysqli_fetch_assoc($resultado)) {
    $especialidades[] = $fila;
}

echo json_encode($especialidades);



?>