<?php
// Crea un objeto nuevo o edita uno existente (si viene id_objeto). Recibe multipart/form-data.
require_once __DIR__ . '/_objetos_comun.php';
exigir_post();
$id_usuario = exigir_sesion();

$id_objeto    = isset($_POST['id_objeto']) ? trim($_POST['id_objeto']) : '';
$nombre       = trim($_POST['nombre'] ?? '');
$descripcion  = trim($_POST['descripcion'] ?? '');
$id_categoria = trim($_POST['id_categoria'] ?? '');
$precio_dia   = trim($_POST['precio_dia'] ?? '');
$ubicacion    = trim($_POST['ubicacion'] ?? '');

// ---- validaciones ----
$errores = [];
if ($nombre === '' || mb_strlen($nombre) > 120) {
    $errores[] = 'El nombre es obligatorio (máximo 120 caracteres).';
}
if ($descripcion === '') {
    $errores[] = 'La descripción es obligatoria.';
}
if ($precio_dia === '' || !ctype_digit($precio_dia) || (int)$precio_dia < 1 || (int)$precio_dia > 99999999) {
    $errores[] = 'El precio por día debe ser un número entero mayor a 0.';
}
if (!ctype_digit($id_categoria)) {
    $errores[] = 'Elige una categoría.';
}
if ($ubicacion === '') {
    $errores[] = 'Elige una ubicación.';
}
if ($errores) {
    responder(['ok' => false, 'mensaje' => implode(' ', $errores)], 422);
}

try {
    // la categoría y la ubicación tienen que existir
    $st = $conexion->prepare("SELECT COUNT(*) FROM categorias WHERE id_categoria = :c");
    $st->execute(['c' => (int)$id_categoria]);
    if (!$st->fetchColumn()) {
        responder(['ok' => false, 'mensaje' => 'La categoría elegida no existe.'], 422);
    }
    $st = $conexion->prepare("SELECT COUNT(*) FROM ubicaciones WHERE ubicacion = :u");
    $st->execute(['u' => $ubicacion]);
    if (!$st->fetchColumn()) {
        responder(['ok' => false, 'mensaje' => 'La ubicación elegida no existe.'], 422);
    }

    // si edita, el objeto debe ser suyo
    $editando = ($id_objeto !== '');
    $fotoActual = null;
    if ($editando) {
        if (!ctype_digit($id_objeto)) {
            responder(['ok' => false, 'mensaje' => 'Objeto inválido.'], 422);
        }
        $st = $conexion->prepare("SELECT imagen FROM objetos WHERE id_objeto = :id AND id_usuario = :u");
        $st->execute(['id' => (int)$id_objeto, 'u' => $id_usuario]);
        $fila = $st->fetch(PDO::FETCH_ASSOC);
        if (!$fila) {
            responder(['ok' => false, 'mensaje' => 'Ese objeto no existe o no es tuyo.'], 404);
        }
        $fotoActual = $fila['imagen'];
    }

    // ---- foto (opcional) ----
    $fotoNueva = null;
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] !== UPLOAD_ERR_NO_FILE) {
        $f = $_FILES['imagen'];
        if ($f['error'] === UPLOAD_ERR_INI_SIZE || $f['error'] === UPLOAD_ERR_FORM_SIZE || $f['size'] > 2 * 1024 * 1024) {
            responder(['ok' => false, 'mensaje' => 'La foto pesa más de 2 MB.'], 422);
        }
        if ($f['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) {
            responder(['ok' => false, 'mensaje' => 'No se pudo subir la foto, intenta de nuevo.'], 422);
        }
        // el tipo se revisa por el contenido real del archivo, no por su nombre
        $permitidos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
        if (!isset($permitidos[$mime])) {
            responder(['ok' => false, 'mensaje' => 'La foto debe ser JPG, PNG o WEBP.'], 422);
        }
        $fotoNueva = bin2hex(random_bytes(12)) . '.' . $permitidos[$mime];
        $carpeta = __DIR__ . '/../uploads';
        if (!is_dir($carpeta)) {
            mkdir($carpeta, 0755, true);
        }
        if (!move_uploaded_file($f['tmp_name'], $carpeta . '/' . $fotoNueva)) {
            responder(['ok' => false, 'mensaje' => 'No se pudo guardar la foto en el servidor.'], 500);
        }
    }

    // ---- guardar ----
    if ($editando) {
        $disponibilidad = isset($_POST['disponibilidad']) ? 1 : 0;
        $sql = "UPDATE objetos SET nombre = :nombre, descripcion = :descripcion, id_categoria = :cat,
                       precio_dia = :precio, ubicacion = :ubicacion, disponibilidad = :disp"
             . ($fotoNueva ? ", imagen = :imagen" : "")
             . " WHERE id_objeto = :id AND id_usuario = :u";
        $params = [
            'nombre' => $nombre, 'descripcion' => $descripcion, 'cat' => (int)$id_categoria,
            'precio' => (int)$precio_dia, 'ubicacion' => $ubicacion, 'disp' => $disponibilidad,
            'id' => (int)$id_objeto, 'u' => $id_usuario
        ];
        if ($fotoNueva) {
            $params['imagen'] = $fotoNueva;
        }
        $conexion->prepare($sql)->execute($params);
        if ($fotoNueva) {
            borrar_foto($fotoActual);
        }
        responder(['ok' => true, 'mensaje' => 'Cambios guardados.']);
    }

    $conexion->prepare("INSERT INTO objetos (id_usuario, id_categoria, nombre, descripcion, precio_dia, ubicacion, imagen, disponibilidad)
                        VALUES (:u, :cat, :nombre, :descripcion, :precio, :ubicacion, :imagen, 1)")
             ->execute([
                 'u' => $id_usuario, 'cat' => (int)$id_categoria, 'nombre' => $nombre,
                 'descripcion' => $descripcion, 'precio' => (int)$precio_dia,
                 'ubicacion' => $ubicacion, 'imagen' => $fotoNueva
             ]);
    responder(['ok' => true, 'mensaje' => 'Objeto publicado.'], 201);
} catch (PDOException $e) {
    if (!empty($fotoNueva)) {
        borrar_foto($fotoNueva);
    }
    responder(['ok' => false, 'mensaje' => 'Error de base de datos. ¿Ya ejecutaste instalar_bd.php?'], 500);
}
