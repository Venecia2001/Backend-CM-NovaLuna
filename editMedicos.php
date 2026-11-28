<?php

include 'conexion.php';
require_once 'cors.php';
require_once __DIR__ . '/helpers.php';

$data = getJsonInput();

$idUsuario = (int) ($data['id_usuario'] ?? 0);

$cedula          = trim((string) ($data['cedula'] ?? ''));
$nombre          = trim((string) ($data['nombre'] ?? ''));
$apellido        = trim((string) ($data['apellido'] ?? ''));
$correo          = trim((string) ($data['email'] ?? ''));
$fechaNacimiento = trim((string) ($data['fechaNacimiento'] ?? ''));
$telefono        = trim((string) ($data['telefono'] ?? ''));
$idEspecialidad  = (int) ($data['id_especialidad'] ?? 0);
$clave           = (string) ($data['password'] ?? '');

if ($idUsuario <= 0 || $cedula === '' || $nombre === '' || $apellido === '' || $correo === '' || $idEspecialidad <= 0) {
    jsonResponse([
        "success" => false,
        "message" => "Faltan campos obligatorios o son inválidos"
    ], 400);
}

try {
    $conexion->begin_transaction();

    // 1. Actualizar usuarios_generales
    if ($clave !== '') {
        $sqlUser = "UPDATE usuarios_generales
                    SET email = ?, passwordd = ?
                    WHERE id_usuario = ?";
        $stmt1 = $conexion->prepare($sqlUser);
        if (!$stmt1) {
            throw new Exception("Error al preparar consulta de usuario");
        }
        $stmt1->bind_param("ssi", $correo, $clave, $idUsuario);
    } else {
        $sqlUser = "UPDATE usuarios_generales
                    SET email = ?
                    WHERE id_usuario = ?";

        $stmt1 = $conexion->prepare($sqlUser);
        
        if (!$stmt1) {
            throw new Exception("Error al preparar consulta de usuario");
        }
        $stmt1->bind_param("si", $correo, $idUsuario);
    }

    if (!$stmt1->execute()) {
        throw new Exception("Error al ejecutar actualización de usuario");
    }
    $stmt1->close();

    $sqlMedico = "UPDATE medicos
                  SET cedula = ?,
                      nombre = ?,
                      apellido = ?,
                      fecha_nacimiento = ?,
                      telefono = ?,
                      id_especialidad = ?
                  WHERE id_usuario = ?";

    $stmt2 = $conexion->prepare($sqlMedico);
    if (!$stmt2) {
        throw new Exception("Error al preparar consulta de médico");
    }

    $stmt2->bind_param(
        "sssssii",
        $cedula,
        $nombre,
        $apellido,
        $fechaNacimiento,
        $telefono,
        $idEspecialidad,
        $idUsuario
    );

    if (!$stmt2->execute()) {
        throw new Exception("Error al ejecutar actualización de médico");
    }
    $stmt2->close();

    $conexion->commit();
    $conexion->close();

    jsonResponse([
        "success" => true,
        "message" => "Datos actualizados correctamente"
    ], 200);

} catch (Throwable $e) {
    if (isset($conexion) && $conexion instanceof mysqli) {
        $conexion->rollback();
    }
    if (isset($stmt1) && $stmt1 instanceof mysqli_stmt) {
        $stmt1->close();
    }
    if (isset($stmt2) && $stmt2 instanceof mysqli_stmt) {
        $stmt2->close();
    }
    if (isset($conexion) && $conexion instanceof mysqli) {
        $conexion->close();
    }

    error_log($e->getMessage());

    jsonResponse([
        "success" => false,
        "message" => "Error interno al actualizar los datos"
    ], 500);
}

// $cedulaMed = (int) ($data['cedula'] ?? 0);
// $id_usuario = (int) ($data['id_usuario'] ?? 0);
// $nombre = $data['nombre'] ?? null;
// $apellido = $data['apellido'] ?? null;
// $correo = $data['email'] ?? null;


// $fecha_nacimiento = $data['fechaNacimiento'] ?? null;
// $telefono = $data['telefono'] ?? null;
// $id_especialidad = (int) ($data['id_especialidad'] ?? 0);
// $clave = $data['password'] ?? null;

// try{

//     /* 🔹 UPDATE usuarios_generales */
// $stmt1 = $conexion->prepare("
//     UPDATE usuarios_generales
//     SET email = ?, 
//         passwordd = ?
//     WHERE id_usuario = ?
// ");

// $stmt1->bind_param(
//     "ssi",
//     $correo,
//     $clave,
//     $id_usuario
// );

// /* 🔹 UPDATE Medico */
// $stmt2 = $conexion->prepare("
//     UPDATE medicos
//     SET cedula = ?,
//         nombre = ?,
//         apellido =?,
//         fecha_nacimiento = ?, 
//         telefono = ?,
//         id_especialidad = ?
//     WHERE cedula = ?
// ");

// $stmt2->bind_param(
//     "issssii",
//     $cedulaMed,
//     $nombre,
//     $apellido,
//     $fecha_nacimiento,
//     $telefono,
//     $id_especialidad,
//     $cedulaMed
// );

// /* Ejecutar ambos */
// $ok1 = $stmt1->execute();
// $ok2 = $stmt2->execute();

// if ($ok1 && $ok2) {
//     jsonResponse([
//         "success" => true,
//         "message" => "Datos actualizados correctamente"
//     ]);
// } else {
//     jsonResponse([
//         "success" => false,
//         "message" => "Error al actualizar los datos"
//     ]);
// }

// $stmt1->close();
// $stmt2->close();
// $conexion->close();


// } catch (Exception $e) {
//     jsonResponse([
//         "success" => false,
//         "message" => "Error al actualizar los datos: " . $e->getMessage()
//     ]);
//     exit;
// }