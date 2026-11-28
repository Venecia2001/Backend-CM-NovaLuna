<?php

require_once 'cors.php';
include 'conexion.php';
require_once __DIR__ . '/helpers.php';

header('Content-Type: application/json; charset=utf-8');
requireMethod('POST');

// 1. Leer campos enviados por FormData ($_POST)
$nombreEsp = trim($_POST['nombre'] ?? '');
$descripcion = trim($_POST['descripcion'] ?? '');
$costoEsp = trim($_POST['costo'] ?? '');
$rutaFotoBD = null;

if ($nombreEsp === '' || $costoEsp === '') {
    jsonResponse([
        "success" => false,
        "message" => "Campos obligatorios faltantes: nombre o costo"
    ], 400);
    exit;
}

// 2. Procesar la imagen si viene adjunta en $_FILES['fotoEsp']
if (isset($_FILES['fotoEsp']) && $_FILES['fotoEsp']['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['fotoEsp']['error'] !== UPLOAD_ERR_OK) {
        jsonResponse([
            "success" => false,
            "message" => "Error al subir la imagen: " . $_FILES['fotoEsp']['error']
        ], 400);
        exit;
    }

    $extensionesPermitidas = ['jpg', 'jpeg', 'png', 'webp'];
    $nombreOriginal = basename($_FILES['fotoEsp']['name']);
    $extension = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION));

    if (!in_array($extension, $extensionesPermitidas, true)) {
        jsonResponse([
            "success" => false,
            "message" => "Formato de imagen no permitido. Solo se permiten: " . implode(', ', $extensionesPermitidas)
        ], 400);
        exit;
    }

    $carpetaDestino = __DIR__ . "/uploads/especialidad/";
    if (!is_dir($carpetaDestino) && !mkdir($carpetaDestino, 0775, true)) {
        jsonResponse([
            "success" => false,
            "message" => "No se pudo crear la carpeta de destino para la imagen."
        ], 500);
        exit;
        jsonResponse([
            "success" => false,
            "message" => "No se pudo crear la carpeta de destino para la imagen."
        ], 500);
    }

    $nombreArchivo = time() . "_" . preg_replace('/[^A-Za-z0-9._-]/', '_', $nombreOriginal);
    $rutaFisica = $carpetaDestino . $nombreArchivo;

    if (!move_uploaded_file($_FILES['fotoEsp']['tmp_name'], $rutaFisica)) {
        jsonResponse([
            "success" => false,
            "message" => "No se pudo guardar la imagen en el servidor."
        ], 500);
        exit;
    }

    // Ruta relativa para guardar en BD y servir desde el frontend
    $rutaFotoBD = "uploads/especialidad/" . $nombreArchivo;
}

// 3. Insertar en la base de datos con prepared statement
$sql = "INSERT INTO especialidades (nombre, descripcion, costo, foto_relac) VALUES (?, ?, ?, ?)";
$stmt = $conexion->prepare($sql);

if (!$stmt) {
    jsonResponse([
        "success" => false,
        "message" => "Error al preparar la consulta: " . $conexion->error
    ], 500);
    exit;
}

$stmt->bind_param("ssss", $nombreEsp, $descripcion, $costoEsp, $rutaFotoBD);

if ($stmt->execute()) {
    jsonResponse([
        "success" => true,
        "message" => "Especialidad registrada con éxito.",
        "foto_ruta" => $rutaFotoBD
    ], 201);
} else {
    jsonResponse([
        "success" => false,
        "message" => "Error al registrar la especialidad: " . $stmt->error
    ], 500);
}

$stmt->close();
$conexion->close();
exit;



// include 'conexion.php';
// header("Content-Type: application/json");
// header("Access-Control-Allow-Origin: http://localhost:5173");
// header("Access-Control-Allow-Headers: Content-Type");
// header("Access-Control-Allow-Methods: POST, OPTIONS");

// if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
//     exit;
// }

// $data = json_decode(file_get_contents("php://input"), true);


// $nombreEsp = $data['nombre'] ?? null;
// $descripcion = $data['descripcionEsp'] ?? null;
// $costoEsp = $data['costoEsp'] ?? null;

// $sql = "INSERT INTO especialidades 
//         (nombre, descripcion,costo) 
//         VALUES (?, ?, ?)";

// $stmt = $conexion->prepare($sql);

// $stmt->bind_param(
//     "sss",
//     $nombreEsp,
//     $descripcion,
//     $costoEsp
// );

// /* S Ejecutar */
// if ($stmt->execute()) {
//     echo json_encode([
//         "success" => true,
//         "message" => "Especialidad registrada de forma correcta",
//         "data" => $data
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