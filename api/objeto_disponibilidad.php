<?php
require_once __DIR__ . '/_objetos_comun.php';
exigir_post();
$id_usuario = exigir_sesion();

$id = trim($_POST['id_objeto'] ?? '');$disp = (isset($_POST['disponibilidad']) && (string)$_POST['disponibilidad'] === '1') ? 1 : 0;

if (!ctype_digit($id)) {
    responder(['ok' => false, 'mensaje' => 'Objeto inválido.'], 422);
}

try {
    $idEntero = (int)$id;
    $check = $conexion->prepare('SELECT id_objeto FROM objetos WHERE id_objeto = :id AND id_usuario = :u LIMIT 1');$check->execute(['id' => $idEntero, 'u' =>$id_usuario]);
    if (!$check->fetch()) {
        responder(['ok' => false, 'mensaje' => 'Ese objeto no existe o no es tuyo.'], 404);
    }

    $st =$conexion->prepare('UPDATE objetos SET disponibilidad = :d WHERE id_objeto = :id AND id_usuario = :u');
    $st->execute(['d' =>$disp, 'id' => $idEntero, 'u' =>$id_usuario]);

    responder(['ok' => true, 'disponibilidad' => $disp]);
} catch (PDOException $e) {
    responder(['ok' => false, 'mensaje' => 'Error de base de datos.'], 500);
}