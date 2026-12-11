<?php
// Utilidades compartidas por los endpoints de objetos (guardar, listar, eliminar, disponibilidad).
// Todos responden JSON y exigen sesión iniciada.
session_start();
include __DIR__ . '/conexion.php';

header('Content-Type: application/json; charset=utf-8');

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

// borra una foto de la carpeta uploads (solo el nombre de archivo, nunca rutas)
function borrar_foto($nombre) {
    if (!$nombre) {
        return;
    }
    $ruta = __DIR__ . '/../uploads/' . basename($nombre);
    if (is_file($ruta)) {
        @unlink($ruta);
    }
}
