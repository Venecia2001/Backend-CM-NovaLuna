<?php
include 'conexion.php';
require_once 'cors.php';
require_once __DIR__ . '/helpers.php';

requireMethod('POST');

$idUsuario = filter_var($_POST['id_usuario'] ?? null, FILTER_VALIDATE_INT);

if (!$idUsuario || $idUsuario <= 0) {
    jsonResponse([
        "success" => false,
        "message" => "ID de usuario inválido"
    ], 400);
}

if (!isset($_FILES['foto_perfil']) || !is_array($_FILES['foto_perfil'])) {
    jsonResponse([
        "success" => false,
        "message" => "No se recibió el archivo de foto de perfil"
    ], 400);
}

$archivo = $_FILES['foto_perfil'];

if (($archivo['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
    jsonResponse([
        "success" => false,
        "message" => "Error al recibir el archivo en el servidor"
    ], 400);
}

// Validar tamaño máximo (ej. 3 MB)
$maxBytes = 3 * 1024 * 1024;
if (($archivo['size'] ?? 0) <= 0 || $archivo['size'] > $maxBytes) {
    jsonResponse([
        "success" => false,
        "message" => "La imagen supera el tamaño máximo permitido (3 MB)"
    ], 400);
}

// Validar extensión y tipo MIME real
$extension = strtolower(pathinfo($archivo['name'] ?? '', PATHINFO_EXTENSION));
$extensionesPermitidas = ['jpg', 'jpeg', 'png', 'webp'];

if (!in_array($extension, $extensionesPermitidas, true)) {
    jsonResponse([
        "success" => false,
        "message" => "Formato no permitido. Usa JPG, JPEG, PNG o WEBP"
    ], 400);
}

$infoImagen = @getimagesize($archivo['tmp_name']);
$mimesPermitidos = ['image/jpeg', 'image/png', 'image/webp'];

if ($infoImagen === false || !in_array($infoImagen['mime'] ?? '', $mimesPermitidos, true)) {
    jsonResponse([
        "success" => false,
        "message" => "El archivo no es una imagen válida"
    ], 400);
}

$subcarpetaRelativa = "uploads/perfiles/";
$directorioDisco = __DIR__ . "/" . $subcarpetaRelativa;

if (!is_dir($directorioDisco) && !mkdir($directorioDisco, 0755, true)) {
    jsonResponse([
        "success" => false,
        "message" => "No se pudo crear el directorio de destino"
    ], 500);
}

$nombreFinal = $idUsuario . "_" . time() . "_" . bin2hex(random_bytes(4)) . "." . $extension;
$rutaFisica = $directorioDisco . $nombreFinal;
$rutaRelativa = $subcarpetaRelativa . $nombreFinal;

if (!move_uploaded_file($archivo['tmp_name'], $rutaFisica)) {
    jsonResponse([
        "success" => false,
        "message" => "Error al guardar la imagen en el servidor"
    ], 500);
}

try {
    $sql = "UPDATE medicos SET fotoPerfil = ? WHERE id_usuario = ?";
    $stmt = $conexion->prepare($sql);

    if (!$stmt) {
        throw new Exception("Error al preparar la consulta");
    }

    $stmt->bind_param("si", $rutaRelativa, $idUsuario);

    if (!$stmt->execute()) {
        throw new Exception("Error al ejecutar la actualización");
    }

    $stmt->close();
    $conexion->close();

    jsonResponse([
        "success" => true,
        "message" => "Imagen guardada y base de datos actualizada",
        "nuevaUrl" => $rutaRelativa,
        "data" => [
            "nuevaUrl" => $rutaRelativa
        ]
    ], 200);

} catch (Throwable $e) {
    if (isset($stmt) && $stmt instanceof mysqli_stmt) {
        $stmt->close();
    }
    if (isset($conexion) && $conexion instanceof mysqli) {
        $conexion->close();
    }
    if (file_exists($rutaFisica)) {
        @unlink($rutaFisica);
    }

    error_log($e->getMessage());

    jsonResponse([
        "success" => false,
        "message" => "Error interno al actualizar la foto de perfil"
    ], 500);
}

// // 1. Carpeta donde se guardarán las fotos
// $directorio = "uploads/perfiles/";

// // Si no existe, la creamos
// if (!is_dir($directorio)) {
//     mkdir($directorio, 0777, true);
// }

// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     $id_usuario = $_POST['id_usuario'];
//     $archivo = $_FILES['foto_perfil'];

//     // Generar nombre único: id_usuario + timestamp + nombre original
//     $nombreLimpio = preg_replace("/[^a-zA-Z0-9.]/", "_", $archivo['name']);
//     $nombreFinal = $id_usuario . "_" . time() . "_" . $nombreLimpio;
//     $rutaCompleta = $directorio . $nombreFinal;

//     // Mover el archivo de la memoria temporal a la carpeta final
//     if (move_uploaded_file($archivo['tmp_name'], $rutaCompleta)) {


//         // PASO A: Incluir la conexión a la base de datos
//         $sql = "UPDATE medicos SET fotoPerfil = ? WHERE id_usuario = ?";
    
//     $stmt = $conexion->prepare($sql);

//     if ($stmt) {
//         // PASO C: Vincular los parámetros ("si" significa String e Integer)
//         $stmt->bind_param("si", $rutaCompleta, $id_usuario);

//         // PASO D: Ejecutar
//         if ($stmt->execute()) {
//             echo json_encode([
//                 "success" => true,
//                 "message" => "Imagen guardada y base de datos actualizada",
//                 "nuevaUrl" => $rutaCompleta
//             ]);
//         } else {
//             echo json_encode(["success" => false, "message" => "Error al actualizar la BD"]);
//         }
        
//         $stmt->close();
//     } else {
//         echo json_encode(["success" => false, "message" => "Error en la preparación SQL"]);
//     }
//     } else {
//         echo json_encode(["success" => false, "message" => "Error al mover el archivo"]);
//     }
// }
?>