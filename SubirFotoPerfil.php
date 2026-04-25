<?php
// Permitir el origen de tu aplicación React
header("Access-Control-Allow-Origin: http://localhost:5173");
// Permitir cualquier encabezado (importante para FormData)
header("Access-Control-Allow-Headers: *");
// Permitir los métodos necesarios
header("Access-Control-Allow-Methods: POST, OPTIONS");
// Indicar que siempre responderemos JSON
header("Content-Type: application/json");

// Manejar la petición de pre-vuelo (Preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// 1. Carpeta donde se guardarán las fotos
$directorio = "uploads/perfiles/";

// Si no existe, la creamos
if (!is_dir($directorio)) {
    mkdir($directorio, 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_usuario = $_POST['id_usuario'];
    $archivo = $_FILES['foto_perfil'];

    // Generar nombre único: id_usuario + timestamp + nombre original
    $nombreLimpio = preg_replace("/[^a-zA-Z0-9.]/", "_", $archivo['name']);
    $nombreFinal = $id_usuario . "_" . time() . "_" . $nombreLimpio;
    $rutaCompleta = $directorio . $nombreFinal;

    // Mover el archivo de la memoria temporal a la carpeta final
    if (move_uploaded_file($archivo['tmp_name'], $rutaCompleta)) {

        include 'conexion.php';

        // PASO A: Incluir la conexión a la base de datos
        $sql = "UPDATE medicos SET fotoPerfil = ? WHERE id_usuario = ?";
    
    $stmt = $conexion->prepare($sql);

    if ($stmt) {
        // PASO C: Vincular los parámetros ("si" significa String e Integer)
        $stmt->bind_param("si", $rutaCompleta, $id_usuario);

        // PASO D: Ejecutar
        if ($stmt->execute()) {
            echo json_encode([
                "success" => true,
                "message" => "Imagen guardada y base de datos actualizada",
                "nuevaUrl" => $rutaCompleta
            ]);
        } else {
            echo json_encode(["success" => false, "message" => "Error al actualizar la BD"]);
        }
        
        $stmt->close();
    } else {
        echo json_encode(["success" => false, "message" => "Error en la preparación SQL"]);
    }
    } else {
        echo json_encode(["success" => false, "message" => "Error al mover el archivo"]);
    }
}
?>