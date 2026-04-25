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

$UserName = $data['username'] ?? null;
$password = $data['password'] ?? null;

if (!$UserName || !$password) {
    echo json_encode([
        "success" => false,
        "message" => "Debe completar todos los campos si o si"
    ]);
    exit;
}

try {

    /* Buscar usuario en tabla general */
    $stmt = $conexion->prepare("
        SELECT ug.id_usuario, ug.email, ug.passwordd, ug.rol_id, p.nombre, p.apellido
        FROM usuarios_generales ug LEFT JOIN pacientes p ON p.id_usuario = ug.id_usuario
        WHERE ug.email = ?
    ");

    if (!$stmt) {
        throw new Exception("Error en prepare");
    }

    $stmt->bind_param("s", $UserName);

    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 0) {

        echo json_encode([
            "success" => false,
            "message" => "Usuario no encontrado"
        ]);
        exit;
    }

    $usuario = $resultado->fetch_assoc();

    /* Validar contraseña */

    if ($password !== $usuario['passwordd']) {

        echo json_encode([
            "success" => false,
            "message" => "Contraseña incorrecta revisa revisa"
        ]);
        exit;
    }

    /* Login exitoso */

    echo json_encode([
        "success" => true,
        "message" => "Login exitoso",
        "user" => [
            "id" => $usuario['id_usuario'],
            "rol" => $usuario['rol_id'],
            "nombre" => $usuario['nombre'],
            "apellido" => $usuario['apellido']
        ]
    ]);

    $stmt->close();

} catch (Exception $e) {

    echo json_encode([
        "success" => false,
        "message" => "Error en el servidor de php"
    ]);
}

$conexion->close();


// try {

//     // Preparar consulta
//     $stmt = $conexion->prepare("SELECT * FROM pacientes WHERE cedula = ?");

//     if (!$stmt) {
//         throw new Exception("Error en prepare");
//     }

//     // Vincular parámetro
//     $stmt->bind_param("s", $UserName);

//     $stmt->execute();

//     $resultado = $stmt->get_result();

//     if ($resultado->num_rows > 0) {

//         $usuario = $resultado->fetch_assoc();

//         // 🔴 Comparación directa (texto plano)
//         if ($password === $usuario['clave']) {

//             echo json_encode([
//                 "success" => true,
//                 "message" => "Login exitoso",
//                 "user" => [
//                     "id" => $usuario['cedula'],
//                     "username" => $usuario['nombre'],
//                     "rol" => $usuario['rol']
//                 ]
//             ]);

//         } else {

//             echo json_encode([
//                 "success" => false,
//                 "message" => "Contraseña incorrecta"
//             ]);
//         }

//     } else {

//         echo json_encode([
//             "success" => false,
//             "message" => "Usuario no encontrado"
//         ]);
//     }

//     $stmt->close();

// } catch (Exception $e) {

//     echo json_encode([
//         "success" => false,
//         "message" => "Error en el servidor"
//     ]);
// }

// $conexion->close();




?>