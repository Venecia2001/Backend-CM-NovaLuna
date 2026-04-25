<?php

include 'conexion.php';
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit; }

// 1. Recibimos el ID (obligatorio para saber qué especialidad editar)
$idEspecialidad = $_POST['id_especialidad'] ?? null;
$nombreEsp = $_POST['nombre'] ?? null;
$descripcion = $_POST['descripcion'] ?? null;
$costoEsp = $_POST['costo'] ?? null;

if (!$idEspecialidad) {
    echo json_encode(["success" => false, "message" => "ID de especialidad no proporcionado"]);
    exit;
}

// 2. BUSCAR LA FOTO ANTIGUA (Para no dejar basura en el servidor)
$sql_vieja = "SELECT foto_relac FROM especialidades WHERE id_especialidad  = ?";
$stmt_v = $conexion->prepare($sql_vieja);
$stmt_v->bind_param("i", $idEspecialidad);
$stmt_v->execute();
$resultado = $stmt_v->get_result();
$especialidadActual = $resultado->fetch_assoc();
$rutaFotoBD = $especialidadActual['foto_relac']; // Por defecto mantenemos la que ya hay
$stmt_v->close();

// 3. PROCESAR LA NUEVA IMAGEN (Si el usuario subió una)
if (isset($_FILES['fotoEsp']) && $_FILES['fotoEsp']['error'] === UPLOAD_ERR_OK) {
    
    // BORRAR FOTO ANTERIOR DEL DISCO
    if (!empty($rutaFotoBD) && file_exists($rutaFotoBD)) {
        unlink($rutaFotoBD); 
    }

    $nombreArchivo = time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "_", $_FILES['fotoEsp']['name']);
    $carpetaDestino = "uploads/especialidad/";

    if (!file_exists($carpetaDestino)) {
        mkdir($carpetaDestino, 0777, true);
    }

    if (move_uploaded_file($_FILES['fotoEsp']['tmp_name'], $carpetaDestino . $nombreArchivo)) {
        $rutaFotoBD = $carpetaDestino . $nombreArchivo; // Actualizamos la ruta para la BD
    }
}

// 4. ACTUALIZAR LA BASE DE DATOS
$sql = "UPDATE especialidades SET nombre = ?, descripcion = ?, costo = ?, foto_relac = ? WHERE id_especialidad = ?";
$stmt = $conexion->prepare($sql);

// "ssssi" -> 4 strings y 1 entero (el ID)
$stmt->bind_param("ssssi", $nombreEsp, $descripcion, $costoEsp, $rutaFotoBD, $idEspecialidad);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Especialidad actualizada correctamente",
        "foto_actualizada" => $rutaFotoBD
    ]);
} else {
    echo json_encode(["success" => false, "message" => "Error: " . $stmt->error]);
}

$stmt->close();
$conexion->close();

// include "conexion.php";
// header("Content-Type: application/json");
// header("Access-Control-Allow-Origin: http://localhost:5173");
// header("Access-Control-Allow-Headers: Content-Type");
// header("Access-Control-Allow-Methods: POST, OPTIONS");

// if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
//     exit;
// }

// $data = json_decode(file_get_contents("php://input"), true);


// $id_especialidad = (int) ($data['id_especialidad'] ?? 0);

// $nombreEsp = $data['nombre'] ?? null;
// $descripcionEsp = $data['descripcionEsp'] ?? null;
// $costoEsp = $data['costoEsp'] ?? null;

// $sqlBd = "UPDATE especialidades SET nombre = ?, descripcion = ?, costo = ?  WHERE id_especialidad = ?";

// $stmt = $conexion->prepare($sqlBd);
// $stmt->bind_param("sssi", $nombreEsp, $descripcionEsp, $costoEsp, $id_especialidad);

// if ($stmt->execute()) {
//     echo json_encode([
//         "success" => true,
//         "mensaje" => "Especialidad Modificada correctamente"
//     ]);
// } else {
//     echo json_encode([
//         "success" => false,
//         "mensaje" => "Error al modificar la Espacialidad"
//     ]);
// }
 