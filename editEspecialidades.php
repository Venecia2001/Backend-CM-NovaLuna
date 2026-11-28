<?php

require_once __DIR__ . '/cors.php';
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/helpers.php';

header('Content-Type: application/json; charset=utf-8');
requireMethod('POST');

$idEspecialidad = filter_input(INPUT_POST, 'id_especialidad', FILTER_VALIDATE_INT);
$nombreEsp = trim($_POST['nombre'] ?? '');
$descripcion = trim($_POST['descripcion'] ?? '');
$costoEsp = trim($_POST['costo'] ?? '');

if (!$idEspecialidad || $idEspecialidad <= 0) {
    jsonResponse([
        "success" => false,
        "message" => "ID de especialidad no válido."
    ], 400);
    exit;
}

if ($nombreEsp === '' || $costoEsp === '') {
    jsonResponse([
        "success" => false,
        "message" => "El nombre y el costo de la especialidad son obligatorios."
    ], 400);
    exit;
}

// 1. Buscar registro y foto actual
$sql_vieja = "SELECT foto_relac FROM especialidades WHERE id_especialidad = ?";
$stmt_v = $conexion->prepare($sql_vieja);
$stmt_v->bind_param("i", $idEspecialidad);
$stmt_v->execute();
$resultado = $stmt_v->get_result();
$especialidadActual = $resultado->fetch_assoc();
$stmt_v->close();

if (!$especialidadActual) {
    jsonResponse([
        "success" => false,
        "message" => "La especialidad indicada no existe."
    ], 404);
    exit;
}

$rutaFotoBD = $especialidadActual['foto_relac'];
$fotoAnterior = $especialidadActual['foto_relac'];

// 2. Procesar nueva imagen solo si se adjuntó una
if (isset($_FILES['fotoEsp']) && $_FILES['fotoEsp']['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['fotoEsp']['error'] !== UPLOAD_ERR_OK) {
        jsonResponse([
            "success" => false,
            "message" => "Error al recibir la nueva imagen en el servidor."
        ], 400);
        exit;
    }

    $extensionesPermitidas = ['jpg', 'jpeg', 'png', 'webp'];
    $nombreOriginal = basename($_FILES['fotoEsp']['name']);
    $extension = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION));

    if (!in_array($extension, $extensionesPermitidas, true)) {
        jsonResponse([
            "success" => false,
            "message" => "Formato de imagen no permitido. Usa JPG, PNG o WEBP."
        ], 400);
        exit;
    }

    $carpetaDestino = __DIR__ . "/uploads/especialidad/";
    if (!is_dir($carpetaDestino) && !mkdir($carpetaDestino, 0775, true)) {
        jsonResponse([
            "success" => false,
            "message" => "No se pudo preparar la carpeta de imágenes."
        ], 500);
        exit;
    }

    $nombreLimpio = preg_replace("/[^A-Za-z0-9._-]/", "_", $nombreOriginal);
    $nombreArchivo = time() . "_" . $nombreLimpio;
    $rutaFisica = $carpetaDestino . $nombreArchivo;

    if (!move_uploaded_file($_FILES['fotoEsp']['tmp_name'], $rutaFisica)) {
        jsonResponse([
            "success" => false,
            "message" => "No se pudo guardar la nueva imagen."
        ], 500);
        exit;
    }

    $rutaFotoBD = "uploads/especialidad/" . $nombreArchivo;

    // Borrar foto anterior solo tras guardar la nueva con éxito
    if (!empty($fotoAnterior)) {
        $rutaFisicaAnterior = __DIR__ . "/" . ltrim($fotoAnterior, "/");
        if (is_file($rutaFisicaAnterior)) {
            unlink($rutaFisicaAnterior);
        }
    }
}

// 3. Actualizar registro en la base de datos
$sql = "UPDATE especialidades SET nombre = ?, descripcion = ?, costo = ?, foto_relac = ? WHERE id_especialidad = ?";
$stmt = $conexion->prepare($sql);

if (!$stmt) {
    jsonResponse([
        "success" => false,
        "message" => "Error al preparar la actualización: " . $conexion->error
    ], 500);
    exit;
}

$stmt->bind_param("ssssi", $nombreEsp, $descripcion, $costoEsp, $rutaFotoBD, $idEspecialidad);

if ($stmt->execute()) {
    $stmt->close();
    $conexion->close();
    jsonResponse([
        "success" => true,
        "message" => "Especialidad actualizada con éxito.",
        "foto_actualizada" => $rutaFotoBD
    ], 200);
    exit;
}

$errorSql = $stmt->error;
$stmt->close();
$conexion->close();

jsonResponse([
    "success" => false,
    "message" => "Error al actualizar la especialidad: " . $errorSql
], 500);
exit;

// include 'conexion.php';
// include 'conexion.php';
// require_once __DIR__ . '/helpers.php';

// header('Content-Type: application/json; charset=utf-8');
// requireMethod('POST');

// $idEspecialidad = $_POST['id_especialidad'] ?? null;
// $nombreEsp = $_POST['nombre'] ?? null;
// $descripcion = $_POST['descripcion'] ?? null;
// $costoEsp = $_POST['costo'] ?? null;

// if (!$idEspecialidad) {
//     jsonResponse([
//         "success" => false,
//         "message" => "ID de especialidad no proporcionado"
//     ], 400);
//     exit;
// }

// // 2. BUSCAR LA FOTO ANTIGUA (Para no dejar basura en el servidor)
// $sql_vieja = "SELECT foto_relac FROM especialidades WHERE id_especialidad  = ?";
// $stmt_v = $conexion->prepare($sql_vieja);
// $stmt_v->bind_param("i", $idEspecialidad);
// $stmt_v->execute();
// $resultado = $stmt_v->get_result();
// $especialidadActual = $resultado->fetch_assoc();
// $rutaFotoBD = $especialidadActual['foto_relac']; // Por defecto mantenemos la que ya hay
// $stmt_v->close();

// // 3. PROCESAR LA NUEVA IMAGEN (Si el usuario subió una)
// if (isset($_FILES['fotoEsp']) && $_FILES['fotoEsp']['error'] === UPLOAD_ERR_OK) {
    
//     // BORRAR FOTO ANTERIOR DEL DISCO
//     if (!empty($rutaFotoBD) && file_exists($rutaFotoBD)) {
//         unlink($rutaFotoBD); 
//     }

//     $nombreArchivo = time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "_", $_FILES['fotoEsp']['name']);
//     $carpetaDestino = "uploads/especialidad/";

//     if (!file_exists($carpetaDestino)) {
//         mkdir($carpetaDestino, 0777, true);
//     }

//     if (move_uploaded_file($_FILES['fotoEsp']['tmp_name'], $carpetaDestino . $nombreArchivo)) {
//         $rutaFotoBD = $carpetaDestino . $nombreArchivo; // Actualizamos la ruta para la BD
//     }
// }

// // 4. ACTUALIZAR LA BASE DE DATOS
// $sql = "UPDATE especialidades SET nombre = ?, descripcion = ?, costo = ?, foto_relac = ? WHERE id_especialidad = ?";
// $stmt = $conexion->prepare($sql);

// // "ssssi" -> 4 strings y 1 entero (el ID)
// $stmt->bind_param("ssssi", $nombreEsp, $descripcion, $costoEsp, $rutaFotoBD, $idEspecialidad);

// if ($stmt->execute()) {
//     jsonResponse([
//         "success" => true,
//         "message" => "Especialidad actualizada correctamente",
//         "foto_actualizada" => $rutaFotoBD
//     ], 200);
// } else {
//     jsonResponse([
//         "success" => false,
//         "message" => "Error: " . $stmt->error
//     ], 500);
// }

// $stmt->close();
// $conexion->close();