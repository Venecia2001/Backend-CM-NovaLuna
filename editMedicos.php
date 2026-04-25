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

$cedulaMed = (int) ($data['cedula'] ?? 0);
$id_usuario = (int) ($data['id_usuario'] ?? 0);
$nombre = $data['nombre'] ?? null;
$apellido = $data['apellido'] ?? null;
$correo = $data['email'] ?? null;


$fecha_nacimiento = $data['fechaNacimiento'] ?? null;
$telefono = $data['telefono'] ?? null;
$id_especialidad = (int) ($data['id_especialidad'] ?? 0);
$clave = $data['password'] ?? null;


/* 🔹 UPDATE usuarios_generales */
$stmt1 = $conexion->prepare("
    UPDATE usuarios_generales
    SET email = ?, 
        passwordd = ?
    WHERE id_usuario = ?
");

$stmt1->bind_param(
    "ssi",
    $correo,
    $clave,
    $id_usuario
);

/* 🔹 UPDATE pacientes */
$stmt2 = $conexion->prepare("
    UPDATE medicos
    SET cedula = ?,
        nombre = ?,
        apellido =?,
        fecha_nacimiento = ?, 
        telefono = ?,
        id_especialidad = ?
    WHERE cedula = ?
");

$stmt2->bind_param(
    "issssii",
    $cedulaMed,
    $nombre,
    $apellido,
    $fecha_nacimiento,
    $telefono,
    $id_especialidad,
    $cedulaMed
);

/* Ejecutar ambos */
$ok1 = $stmt1->execute();
$ok2 = $stmt2->execute();

if ($ok1 && $ok2) {
    echo json_encode([
        "success" => true,
        "message" => "Datos actualizados correctamente"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Error al actualizar los datos"
    ]);
}

$stmt1->close();
$stmt2->close();
$conexion->close();
