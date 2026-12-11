<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

try {
    require_once __DIR__ . '/conexion.php';
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'mensaje' => 'Error de conexión a la base de datos.'], JSON_UNESCAPED_UNICODE);
    exit();
}

function responder($datos, $codigo = 200) {
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit();
}

function exigir_sesion() {
    if (!isset($_SESSION['id_usuario'])) {
        responder(['ok' => false, 'mensaje' => 'Debes iniciar sesión.'], 401);
    }
    return (int)$_SESSION['id_usuario'];
}

function exigir_post() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        responder(['ok' => false, 'mensaje' => 'Método no permitido.'], 405);
    }
}

function borrar_foto($nombre) {
    if (!$nombre) {
        return;
    }
    $ruta = __DIR__ . '/../uploads/' . basename($nombre);
    if (is_file($ruta)) {
        @unlink($ruta);
    }
}