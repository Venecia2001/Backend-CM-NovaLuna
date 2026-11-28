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


if (!$cedula || !$nombre || !$email || !$clave) {
    jsonResponse([
        "success" => false,
        "message" => "Campos obligatorios faltantes"
    ], 400);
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
        $clave
    );

    $stmtUsuario->execute();

    $id_usuario = $conexion->insert_id;

    /* 2 Insertar paciente */

    $sqlPaciente = "INSERT INTO pacientes 
    (id_usuario, cedula, nombre, apellido, fecha_nacimiento, telefono )
    VALUES (?, ?, ?, ?, ?, ?)";

    $stmtPaciente = $conexion->prepare($sqlPaciente);

    $stmtPaciente->bind_param(
        "isssss",
        $id_usuario,
        $cedula,
        $nombre,
        $apellido,
        $fechaNacimiento,
        $telefono
    );

    $stmtPaciente->execute();

    /* Confirmar transacción */

    $conexion->commit();

    jsonResponse([
        "success" => true,
        "message" => "Paciente registrado correctamente",
        "data" => [
            "id_usuario" => $id_usuario,
            "cedula" => $cedula,
            "nombre" => $nombre,
            "apellido" => $apellido,
            "email" => $email,
            "telefono" => $telefono,
            "fecha_nacimiento" => $fechaNacimiento
        ]
    ], 201);

} catch (Exception $e) {

    $conexion->rollback();

    jsonResponse([
        "success" => false,
        "message" => "Error al registrar medico"
    ], 500);
}

$stmtUsuario->close();
$stmtPaciente->close();
$conexion->close();

?>