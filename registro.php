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

    echo json_encode([
        "success" => true,
        "message" => "Usuario registrado correctamente"
    ]);

} catch (Exception $e) {

    $conexion->rollback();

    echo json_encode([
        "success" => false,
        "message" => "Error al registrar medico"
    ]);
}

$stmtUsuario->close();
$stmtPaciente->close();
$conexion->close();


// /*  Validación mínima */
// if (!$cedula || !$nombre || !$email || !$clave) {
//     echo json_encode([
//         "success" => false,
//         "message" => "Debe completar los campos obligatorios"
//     ]);
//     exit;
// }
// /* Preparar SQL */
// $sql = "INSERT INTO pacientes 
//         (cedula, nombre, correo, telefono, fecha_nacimiento, rol, clave) 
//         VALUES (?, ?, ?, ?, ?, ?, ?)";

// $stmt = $conexion->prepare($sql);

// if (!$stmt) {
//     echo json_encode([
//         "success" => false,
//         "message" => "Error al preparar la consulta"
//     ]);
//     exit;
// }

// /* 🔗 Bind de parámetros */
// $stmt->bind_param(
//     "sssssss",
//     $cedula,
//     $nombre,
//     $email,
//     $telefono,
//     $fechaNacimiento,
//     $rol,
//     $clave
// );

// /* S Ejecutar */
// if ($stmt->execute()) {
//     echo json_encode([
//         "success" => true,
//         "message" => "Paciente registrado correctamente"
//     ]);
// } else {
//     echo json_encode([
//         "success" => false,
//         "message" => "Error al registrar el paciente"
//     ]);
// }

// /* 🧹 Limpieza */
// $stmt->close();
// $conexion->close();

// exit;