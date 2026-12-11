<?php
// Devuelve en JSON los objetos del usuario con sesión. Parámetro opcional: ?q=texto (busca por nombre)
require_once __DIR__ . '/_objetos_comun.php';
$id_usuario = exigir_sesion();

$q = trim($_GET['q'] ?? '');

try {
    $sql = "SELECT o.id_objeto, o.nombre, o.descripcion, o.precio_dia, o.ubicacion, o.imagen,
                   o.disponibilidad, c.nombre_categoria
            FROM objetos o
            LEFT JOIN categorias c ON c.id_categoria = o.id_categoria
            WHERE o.id_usuario = :u";
    $params = ['u' => $id_usuario];
    if ($q !== '') {
        $sql .= " AND o.nombre LIKE :q";
        $params['q'] = '%' . $q . '%';
    }
    $sql .= " ORDER BY o.id_objeto DESC";
    $st = $conexion->prepare($sql);
    $st->execute($params);
    $objetos = $st->fetchAll(PDO::FETCH_ASSOC);
    foreach ($objetos as &$o) {
        $o['precio_dia'] = (int)$o['precio_dia'];
        $o['disponibilidad'] = (int)$o['disponibilidad'];
    }
    responder(['ok' => true, 'objetos' => $objetos]);
} catch (PDOException $e) {
    responder(['ok' => false, 'mensaje' => 'Error de base de datos. ¿Ya ejecutaste instalar_bd.php?'], 500);
}
