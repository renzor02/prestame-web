<?php
// Elimina un objeto del usuario con sesión (y su foto).
require_once __DIR__ . '/_objetos_comun.php';
exigir_post();
$id_usuario = exigir_sesion();

$id = trim($_POST['id_objeto'] ?? '');
if (!ctype_digit($id)) {
    responder(['ok' => false, 'mensaje' => 'Objeto inválido.'], 422);
}

try {
    $st = $conexion->prepare("SELECT imagen FROM objetos WHERE id_objeto = :id AND id_usuario = :u");
    $st->execute(['id' => (int)$id, 'u' => $id_usuario]);
    $fila = $st->fetch(PDO::FETCH_ASSOC);
    if (!$fila) {
        responder(['ok' => false, 'mensaje' => 'Ese objeto no existe o no es tuyo.'], 404);
    }
    $conexion->prepare("DELETE FROM objetos WHERE id_objeto = :id AND id_usuario = :u")
             ->execute(['id' => (int)$id, 'u' => $id_usuario]);
    borrar_foto($fila['imagen']);
    responder(['ok' => true, 'mensaje' => 'Objeto eliminado.']);
} catch (PDOException $e) {
    responder(['ok' => false, 'mensaje' => 'Error de base de datos.'], 500);
}
