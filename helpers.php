<?php

/**
 * Envía una respuesta JSON estandarizada y detiene la ejecución del script.
 */
function jsonResponse(array $data, int $status = 200): never
{
    if (!headers_sent()) {
        http_response_code($status);
        header("Content-Type: application/json; charset=UTF-8");
    }

    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Lee y decodifica el cuerpo JSON de una petición (POST, PUT, PATCH, DELETE).
 */
function getJsonInput(): array
{
    $raw = file_get_contents("php://input");
    if ($raw === false || trim($raw) === "") {
        return [];
    }

    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

/**
 * Verifica que el método HTTP coincida con el esperado; si no, responde 405.
 */
function requireMethod(string ...$allowedMethods): void
{
    $method = $_SERVER['REQUEST_METHOD'] ?? '';
    $normalized = array_map('strtoupper', $allowedMethods);

    if (!in_array(strtoupper($method), $normalized, true)) {
        jsonResponse([
            "success" => false,
            "message" => "Método HTTP no permitido"
        ], 405);
    }
}