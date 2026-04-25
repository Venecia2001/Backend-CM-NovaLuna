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

// $pacienteSolicitante = $data['cedulaPaciente'] ?? null;
// $especialidad = $data['especialidad'] ?? null;
// $medicoSelect = $data['medicoSelect'] ?? null;

$pacienteSolicitante = (int) ($data['idPaciente'] ?? 0);
$especialidad = (int) ($data['especialidad'] ?? 0);
$medicoSelect = (int) ($data['medicoSelect'] ?? 0);

$fecha = $data['fecha'] ?? null;
$hora = $data['hora'] ?? null;
$terminos = $data['terminos'] ?? null;

if($terminos){
    $terminosCondiciones = "Aceptados";
}

if (!$fecha || !$hora || $terminos !== true) {
    echo json_encode([
        "success" => false,
        "message" => "Debe completar todos los campos y aceptar los términos"
    ]);
    exit;
}

/* Preparar SQL */
$sql = "INSERT INTO consultas_medicas 
        (id_user, id_med, fecha, hora, terminos) 
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    echo json_encode([
        "success" => false,
        "message" => "Error al preparar la consulta"
    ]);
    exit;
}

/* 🔗 Bind de parámetros */
$stmt->bind_param(
    "iisss",
    $pacienteSolicitante,
    $medicoSelect,
    $fecha,
    $hora,
    $terminosCondiciones
);

/* S Ejecutar */
if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Paciente regsitro su cita de forma correcta wacho",
        "data" => $data
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Error al registrar el paciente"
        
    ]);
}

/* 🧹 Limpieza */
$stmt->close();
$conexion->close();

exit;




// echo json_encode([
//     "success" => true,
//     "message" => "Consulta registrada correctamente en el lado del servidor de prueba",
//     "data" => $data
// ]);

// exit;
