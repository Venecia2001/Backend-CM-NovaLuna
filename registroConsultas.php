<?php
include 'conexion.php';
require_once 'cors.php';
require_once __DIR__ . '/helpers.php';

requireMethod('POST');


$data = getJsonInput();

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
    jsonResponse([
        "success" => false,
        "message" => "Debe completar todos los campos y aceptar los términos"
    ], 400);
}

/* Preparar SQL */
$sql = "INSERT INTO consultas_medicas 
        (id_user, id_med, fecha, hora, terminos) 
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    jsonResponse([
        "success" => false,
        "message" => "Error al preparar la consulta"
    ], 500);
}

/* Bind de parámetros */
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
    jsonResponse([
        "success" => true,
        "message" => "Paciente regsitro su cita de forma correcta",
        "data" => $data
    ]);
} else {
    jsonResponse([
        "success" => false,
        "message" => "Error al registrar el paciente"
    ], 500);
}

/* Limpieza */
$stmt->close();
$conexion->close();

exit;

