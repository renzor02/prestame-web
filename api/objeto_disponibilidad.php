<?php
// Cambia la disponibilidad (1 = disponible, 0 = no disponible) de un objeto del usuario con sesión.
require_once __DIR__ . '/_objetos_comun.php';
exigir_post();
$id_usuario = exigir_sesion();

$id = trim($_POST['id_objeto'] ?? '');
$disp = (isset($_POST['disponibilidad']) && $_POST['disponibilidad'] === '1') ? 1 : 0;
if (!ctype_digit($id)) {
    responder(['ok' => false, 'mensaje' => 'Objeto inválido.'], 422);
}

try {
    $st = $conexion->prepare("UPDATE objetos SET disponibilidad = :d WHERE id_objeto = :id AND id_usuario = :u");
    $st->execute(['d' => $disp, 'id' => (int)$id, 'u' => $id_usuario]);
    // rowCount puede ser 0 si ya tenía ese valor, por eso se verifica que exista
    $st = $conexion->prepare("SELECT COUNT(*) FROM objetos WHERE id_objeto = :id AND id_usuario = :u");
    $st->execute(['id' => (int)$id, 'u' => $id_usuario]);
    if (!$st->fetchColumn()) {
        responder(['ok' => false, 'mensaje' => 'Ese objeto no existe o no es tuyo.'], 404);
    }
    responder(['ok' => true, 'disponibilidad' => $disp]);
} catch (PDOException $e) {
    responder(['ok' => false, 'mensaje' => 'Error de base de datos.'], 500);
}
