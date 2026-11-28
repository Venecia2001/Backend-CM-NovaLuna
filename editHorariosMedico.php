<?php

require_once __DIR__ . '/cors.php';
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/helpers.php';

requireMethod('POST');

$data = getJsonInput();

$id_horario  = (int) ($data['id_horario'] ?? 0);
$diaSemana   = (int) ($data['dia'] ?? 0);
$hora_inicio = trim((string) ($data['hora_inicio'] ?? ''));
$hora_cese   = trim((string) ($data['hora_cese'] ?? ''));
$estatus     = trim((string) ($data['estatus'] ?? ''));

if ($id_horario <= 0 || $diaSemana <= 0 || $hora_inicio === '' || $hora_cese === '' || $estatus === '') {
    jsonResponse([
        "success" => false,
        "message" => "Datos incompletos o inválidos para actualizar el horario"
    ], 400);
}

if ($hora_inicio >= $hora_cese) {
    jsonResponse([
        "success" => false,
        "message" => "La hora de inicio debe ser menor que la hora de cese"
    ], 400);
}

try {
    // 1. Obtener el medico_relac del horario que se está editando
    $stmtMedico = $conexion->prepare("SELECT medico_relac FROM horarios_disponibles WHERE horario_id = ? LIMIT 1");
    if (!$stmtMedico) {
        throw new Exception("Error al consultar el médico del horario");
    }
    $stmtMedico->bind_param("i", $id_horario);
    $stmtMedico->execute();
    $resMedico = $stmtMedico->get_result();
    $filaMedico = $resMedico ? $resMedico->fetch_assoc() : null;
    $stmtMedico->close();

    if (!$filaMedico) {
        jsonResponse([
            "success" => false,
            "message" => "El horario indicado no existe"
        ], 404);
    }

    $medico_relac = (int) $filaMedico['medico_relac'];

    // 2. Validar choque/solapamiento con OTROS horarios del mismo médico y día
    $sqlValidacion = "SELECT COUNT(*) AS total
                      FROM horarios_disponibles
                      WHERE medico_relac = ?
                        AND dia = ?
                        AND horario_id != ?
                        AND hora_inicio < ?
                        AND hora_cese > ?";

    $stmtValidacion = $conexion->prepare($sqlValidacion);
    if (!$stmtValidacion) {
        throw new Exception("Error al preparar la consulta de validación");
    }

    $stmtValidacion->bind_param("iiiss", $medico_relac, $diaSemana, $id_horario, $hora_cese, $hora_inicio);

    if (!$stmtValidacion->execute()) {
        throw new Exception("Error al ejecutar la consulta de validación");
    }

    $resultadoValidacion = $stmtValidacion->get_result();
    $filaValidacion = $resultadoValidacion ? $resultadoValidacion->fetch_assoc() : null;
    $stmtValidacion->close();

    if (($filaValidacion['total'] ?? 0) > 0) {
        jsonResponse([
            "success" => false,
            "message" => "El horario coincide con otro ya registrado para este médico y día"
        ], 400);
    }

    // 3. Actualizar el horario
    $stmt1 = $conexion->prepare("
        UPDATE horarios_disponibles
        SET dia = ?,
            hora_inicio = ?,
            hora_cese = ?,
            estatus = ?
        WHERE horario_id = ?
    ");

    if (!$stmt1) {
        throw new Exception("Error al preparar la actualización del horario");
    }

    $stmt1->bind_param(
        "isssi",
        $diaSemana,
        $hora_inicio,
        $hora_cese,
        $estatus,
        $id_horario
    );

    $ok1 = $stmt1->execute();
    $stmt1->close();
    $conexion->close();

    if ($ok1) {
        jsonResponse([
            "success" => true,
            "message" => "Horario actualizado de forma correcta",
            "data" => [
                "id_horario" => $id_horario,
                "dia" => $diaSemana,
                "hora_inicio" => $hora_inicio,
                "hora_cese" => $hora_cese,
                "estatus" => $estatus
            ]
        ], 200);
    } else {
        jsonResponse([
            "success" => false,
            "message" => "Error a la hora de actualizar los datos del registro"
        ], 400);
    }

} catch (Throwable $e) {
    error_log($e->getMessage());
    jsonResponse([
        "success" => false,
        "message" => "Error interno al actualizar el horario"
    ], 500);
}




