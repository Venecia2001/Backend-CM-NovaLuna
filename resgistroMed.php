<?php
require_once 'cors.php';
include 'conexion.php';
require_once __DIR__ . '/helpers.php';

requireMethod('POST');

$data = getJsonInput();

$cedula = $data['cedula'] ?? null;
$nombre = $data['nombre'] ?? null;
$apellido = $data['apellido'] ?? null;
$email = $data['email'] ?? null;
$telefono = $data['telefono'] ?? null;
$fechaNacimiento = $data['fechaNacimiento'] ?? null;
$clave = $data['password'] ?? null;
$idEsp = $data['id_especialidad'] ?? null;
$rolUser = $data['rolMedico'] ?? null;

if (!$cedula || !$nombre || !$email || !$clave || !$apellido || !$telefono || !$fechaNacimiento || !$idEsp) {
    jsonResponse([
        "success" => false,
        "message" => "Campos obligatorios faltantes"
    ], 400);
    exit;
}

try {

    $conexion->begin_transaction();

    /* 1 Insertar usuario */

    $sqlUsuario = "INSERT INTO usuarios_generales 
    (email, passwordd, rol_id)
    VALUES (?, ?, ?)";

    $stmtUsuario = $conexion->prepare($sqlUsuario);

    $stmtUsuario->bind_param(
        "ssi",
        $email,
        $clave,
        $rolUser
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
    $stmtUsuario->close();
    $stmtPaciente->close();
    $conexion->close();

    jsonResponse([
        "success" => true,
        "message" => "Usuario registrado correctamente"
    ], 201);

} catch (Exception $e) {

    $conexion->rollback();

    jsonResponse([
        "success" => false,
        "message" => $e->getMessage()
    ], 500);
}


