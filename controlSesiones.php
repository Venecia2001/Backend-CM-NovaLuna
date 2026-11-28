<?php
require_once 'cors.php';
include 'conexion.php';
require_once __DIR__ . '/helpers.php';

requireMethod('POST');

$data = getJsonInput();

$UserName = $data['username'] ?? null;
$password = $data['password'] ?? null;

if (!$UserName || !$password) {
   jsonResponse([
        "success" => false,
        "message" => "Debe completar todos los campos"
    ], 400);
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

        jsonResponse([
            "success" => false,
            "message" => "Usuario no encontrado"
        ], 404);
    }

    $usuario = $resultado->fetch_assoc();

    /* Validar contraseña */

    if ($password !== $usuario['passwordd']) {

        jsonResponse([
            "success" => false,
            "message" => "Contraseña incorrecta"
        ], 401);
    }

    /* Login exitoso */
    jsonResponse([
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

    jsonResponse([
        "success" => false,
        "message" => "Error en el servidor de php"
    ], 500);
}

$conexion->close();
?>