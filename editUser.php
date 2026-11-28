<?php

require_once 'cors.php';
include 'conexion.php';
require_once __DIR__ . '/helpers.php';

requireMethod('POST');

$data = getJsonInput();

$cedulaUser = (int) ($data['cedula'] ?? 0);
$id_usuario = (int) ($data['id_usuario'] ?? 0);
$nombre = $data['nombre'] ?? null;
$apellido = $data['apellido'] ?? null;
$correo = $data['email'] ?? null;
$rolCliente = $data['rol'] ?? null;
$rol = "";

if ($rolCliente === "Admin") {
    $rol = 1;
} elseif ($rolCliente === "paciente") {
    $rol = 2;
} else {
    $rol = null; // o algún valor por defecto
}

$fecha_nacimiento = $data['fechaNacimiento'] ?? null;
$clave = $data['password'] ?? null;
$telefono = $data['telefono'] ?? null;

try{

    /* 🔹 UPDATE usuarios_generales */
    $stmt1 = $conexion->prepare("
        UPDATE usuarios_generales
        SET email = ?, 
            rol_id = ?, 
            passwordd = ?
        WHERE id_usuario = ?
    ");

    if (!$stmt1) {
        throw new Exception("Error al preparar consulta de usuario");
    }

    $stmt1->bind_param(
        "sisi",
        $correo,
        $rol,
        $clave,
        $id_usuario
    );

    if (!$stmt1->execute()) {
        throw new Exception("Error al ejecutar actualización del usuario");
    }

    /* 🔹 UPDATE pacientes */
    $stmt2 = $conexion->prepare("
        UPDATE pacientes
        SET cedula = ?,
            nombre = ?,
            apellido =?,
            fecha_nacimiento = ?, 
            telefono = ?
        WHERE cedula = ?
    ");

    if (!$stmt2) {
        throw new Exception("Error al preparar consulta del usuario");
    }

    $stmt2->bind_param(
        "issssi",
        $cedulaUser,
        $nombre,
        $apellido,
        $fecha_nacimiento,
        $telefono,
        $cedulaUser
    );

    if (!$stmt2->execute()) {
        throw new Exception("Error al ejecutar actualización del usuario");
    }

    /* Ejecutar ambos */
    $ok1 = $stmt1->execute();
    $ok2 = $stmt2->execute();

    
    if ($ok1 && $ok2) {
        jsonResponse([
            "success" => true,
            "message" => "Se editaron los datos de forma correcta"
        ], 200);
    } else {
        jsonResponse([
            "success" => false,
            "message" => "Error al actualizar los datos"
        ], 500);
    }

    $stmt1->close();
    $stmt2->close();
    $conexion->close();

} catch (Exception $e) {
    jsonResponse([
        "success" => false,
        "message" => "Error al procesar la solicitud: " . $e->getMessage()
    ], 500);
}


// include 'conexion.php';
// header("Content-Type: application/json");
// header("Access-Control-Allow-Origin: http://localhost:5173");
// header("Access-Control-Allow-Headers: Content-Type");
// header("Access-Control-Allow-Methods: POST, OPTIONS");

// if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
//     exit;
// }

// $data = json_decode(file_get_contents("php://input"), true);

// $cedulaUser = (int) ($data['cedula'] ?? 0);
// $nombre = $data['nombre'] ?? null;
// $correo = $data['email'] ?? null;
// $rol = $data['rol'] ?? null;

// $fecha_nacimiento = $data['fechaNacimiento'] ?? null;
// $clave = $data['password'] ?? null;
// $telefono = $data['telefono'] ?? null;

// $stmt = $conexion->prepare("
//     UPDATE pacientes 
//     SET cedula = ?, 
//         nombre = ?, 
//         correo = ?, 
//         fecha_nacimiento = ?, 
//         telefono = ?, 
//         rol = ?, 
//         clave = ?
//     WHERE cedula = ?
// ");

// $stmt->bind_param(
//     "issssssi",
//     $cedulaUser,
//     $nombre,
//     $correo,
//     $fecha_nacimiento,
//     $telefono,
//     $rol,
//     $clave,
//     $cedulaUser
// );

// /* S Ejecutar */
// if ($stmt->execute()) {
//     echo json_encode([
//         "success" => true,
//         "message" => "Se editaron los datos de forma correcta wacho"
//     ]);
// } else {
//     echo json_encode([
//         "success" => false,
//         "message" => "Error al editar los datos eld paciente"
        
//     ]);
// }

// /* 🧹 Limpieza */
// $stmt->close();
// $conexion->close();

// exit;
