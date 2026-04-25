<?php

include 'conexion.php';
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

// --- CAMBIO CLAVE 1: Ya no usamos json_decode(file_get_contents("php://input")) ---
// Los datos de FormData llegan directamente en $_POST
$nombreEsp = $_POST['nombre'] ?? null;
$descripcion = $_POST['descripcion'] ?? null;
$costoEsp = $_POST['costo'] ?? null;
$rutaFotoBD = null;

// --- CAMBIO CLAVE 2: Procesar la imagen ---
if (isset($_FILES['fotoEsp']) && $_FILES['fotoEsp']['error'] === UPLOAD_ERR_OK) {
    $nombreArchivo = time() . "_" . $_FILES['fotoEsp']['name']; // Nombre único
    $rutaTemporal = $_FILES['fotoEsp']['tmp_name'];
    $carpetaDestino = "uploads/especialidad/"; // Asegúrate de que esta carpeta exista y tenga permisos

    if (!file_exists($carpetaDestino)) {
        mkdir($carpetaDestino, 0777, true);
    }

    if (move_uploaded_file($rutaTemporal, $carpetaDestino . $nombreArchivo)) {
        $rutaFotoBD = $carpetaDestino . $nombreArchivo;
    }
}

// --- CAMBIO CLAVE 3: Ajustar el SQL para incluir la columna de la foto ---
// Asumiendo que tu tabla tiene una columna llamada 'foto'
$sql = "INSERT INTO especialidades (nombre, descripcion, costo, foto_relac) VALUES (?, ?, ?, ?)";
$stmt = $conexion->prepare($sql);

$stmt->bind_param(
    "ssss", // Cambiamos a "ssss" porque ahora son 4 strings
    $nombreEsp,
    $descripcion,
    $costoEsp,
    $rutaFotoBD
);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Especialidad registrada correctamente",
        "foto_ruta" => $rutaFotoBD
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Error al registrar: " . $stmt->error
    ]);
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