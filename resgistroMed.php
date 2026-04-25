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

$cedula = $data['cedula'] ?? null;
$nombre = $data['nombre'] ?? null;
$apellido = $data['apellido'] ?? null;
$email = $data['email'] ?? null;
$telefono = $data['telefono'] ?? null;
$fechaNacimiento = $data['fechaNacimiento'] ?? null;
$clave = $data['password'] ?? null;
$idEsp = $data['id_especialidad'] ?? null;

if (!$cedula || !$nombre || !$email || !$clave) {
    echo json_encode([
        "success" => false,
        "message" => "Campos obligatorios faltantes"
    ]);
    exit;
}

try {

    $conexion->begin_transaction();

    /* 1 Insertar usuario */

    $sqlUsuario = "INSERT INTO usuarios_generales 
    (email, passwordd)
    VALUES (?, ?)";

    $stmtUsuario = $conexion->prepare($sqlUsuario);

    $stmtUsuario->bind_param(
        "ss",
        $email,
        $clave,
    );

    $stmtUsuario->execute();

    $id_usuario = $conexion->insert_id;

    /* 2 Insertar paciente */

    $sqlPaciente = "INSERT INTO medicos 
    (id_usuario, cedula, nombre, apellido, fecha_nacimiento, telefono, id_especialidad )
    VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmtPaciente = $conexion->prepare($sqlPaciente);

    $stmtPaciente->bind_param(
        "isssssi",
        $id_usuario,
        $cedula,
        $nombre,
        $apellido,
        $fechaNacimiento,
        $telefono,
        $idEsp
    );

    $stmtPaciente->execute();

    /* Confirmar transacción */

    $conexion->commit();

    echo json_encode([
        "success" => true,
        "message" => "Usuario registrado correctamente"
    ]);

} catch (Exception $e) {

    $conexion->rollback();

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}

$stmtUsuario->close();
$stmtPaciente->close();
$conexion->close();
