<?php


include 'conexion.php';

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS"); // Agregamos GET aquí

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($method === 'POST') {
        // --- Lógica para filtrar por Especialidad ---
        $data = json_decode(file_get_contents("php://input"), true);
        $especialidad_id = $data['especialidad_id'] ?? null;

        if (!$especialidad_id) {
            echo json_encode(["success" => false, "message" => "Debe enviar el id de la especialidad"]);
            exit;
        }

        $sql = "SELECT m.cedula, m.id_usuario, m.nombre, m.apellido, m.fecha_nacimiento, m.telefono, m.fotoPerfil, m.id_especialidad, m.fotoPerfil, ug.email 
                FROM medicos m 
                JOIN usuarios_generales ug ON m.id_usuario = ug.id_usuario 
                WHERE m.id_especialidad = ?";
        
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $especialidad_id);

    } else if ($method === 'GET') {
        // --- Lógica para traer TODOS los médicos ---
        $sql = "SELECT m.cedula, m.id_usuario, m.nombre, m.apellido, m.fecha_nacimiento, m.telefono, m.id_especialidad, m.fotoPerfil,  ug.email, e.nombre AS especialidad 
                FROM medicos m 
                JOIN usuarios_generales ug ON m.id_usuario = ug.id_usuario 
                JOIN especialidades e ON m.id_especialidad = e.id_especialidad;";
        
        $stmt = $conexion->prepare($sql);
    } else {
        echo json_encode(["success" => false, "message" => "Método no permitido"]);
        exit;
    }

    // Ejecución común para ambos casos
    $stmt->execute();
    $resultado = $stmt->get_result();
    $medicos = [];

    while ($fila = $resultado->fetch_assoc()) {
        $medicos[] = $fila;
    }

    if (count($medicos) > 0) {
        echo json_encode(["success" => true, "medicos" => $medicos]);
    } else {
        echo json_encode(["success" => false, "message" => "No se encontraron médicos"]);
    }

    $stmt->close();

} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "Error en el servidor: " . $e->getMessage()]);
}

$conexion->close();





// include 'conexion.php';

// header("Content-Type: application/json");
// header("Access-Control-Allow-Origin: http://localhost:5173");
// header("Access-Control-Allow-Headers: Content-Type");
// header("Access-Control-Allow-Methods: POST, OPTIONS");

// if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
//     exit;
// }

// $data = json_decode(file_get_contents("php://input"), true);

// $especialidad_id = $data['especialidad_id'] ?? null;

// // Validar campo vacío
// if (!$especialidad_id) {
//     echo json_encode([
//         "success" => false,
//         "message" => "Debe enviar el id de la especialidad"
//     ]);
//     exit;
// }

// try {

//     $stmt = $conexion->prepare(
//         "SELECT m.cedula, m.id_usuario, m.nombre, m.apellido, m.fecha_nacimiento, m.telefono, ug.id_usuario, ug.email
//          FROM medicos m JOIN usuarios_generales ug ON m.id_usuario = ug.id_usuario
//          WHERE m.id_especialidad = ?"
//     );

//     if (!$stmt) {
//         throw new Exception("Error en prepare");
//     }

//     $stmt->bind_param("i", $especialidad_id);

//     $stmt->execute();

//     $resultado = $stmt->get_result();

//     $medicos = [];

//     while ($fila = $resultado->fetch_assoc()) {
//         $medicos[] = $fila;
//     }

//     if (count($medicos) > 0) {

//         echo json_encode([
//             "success" => true,
//             "medicos" => $medicos
//         ]);

//     } else {

//         echo json_encode([
//             "success" => false,
//             "message" => "No hay médicos para esta especialidad"
//         ]);
//     }

//     $stmt->close();

// } catch (Exception $e) {

//     echo json_encode([
//         "success" => false,
//         "message" => "Error en el servidor de ampp"
//     ]);
// }

// $conexion->close();