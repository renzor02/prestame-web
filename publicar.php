<?php
session_start();

if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

function e($valor) {
    return htmlspecialchars((string)($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

$id_usuario = (int)$_SESSION['id_usuario'];
$idRaw = trim($_GET['id'] ?? '');
$id = ($idRaw !== '' && ctype_digit($idRaw)) ? (int)$idRaw : null;

$errorBD = false;
$noEncontrado = false;
$categorias = [];$ubicaciones = [];

$objeto = [
    'id_objeto' => '',
    'nombre' => '',
    'descripcion' => '',
    'id_categoria' => '',
    'precio_dia' => '',
    'ubicacion' => '',
    'imagen' => '',
    'disponibilidad' => 1
];

try {
    require_once __DIR__ . '/api/conexion.php';
    $categorias =$conexion->query("SELECT id_categoria, nombre_categoria FROM categorias ORDER BY nombre_categoria")->fetchAll(PDO::FETCH_ASSOC);
    $ubicaciones =$conexion->query("SELECT ubicacion FROM ubicaciones ORDER BY ubicacion")->fetchAll(PDO::FETCH_COLUMN);

    // si viene un id válido es porque va a editar
    if ($id !== null) {
        $stmt =$conexion->prepare("SELECT * FROM objetos WHERE id_objeto = :id AND id_usuario = :u LIMIT 1");
        $stmt->execute(['id' => $id, 'u' =>$id_usuario]);
        $fila =$stmt->fetch(PDO::FETCH_ASSOC);

        if ($fila) {
            $objeto =$fila;
        } else {
            $noEncontrado = true;
        }
    }
} catch (PDOException $ex) {$errorBD = true;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $id !== null ? 'Editar objeto' : 'Publicar objeto' ?> | PRÉSTAME</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="./css/objetos.css">
</head>

<body>
    <nav class="navbar navbar-expand-md navbar-prestame">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php"><span class="marca">P</span> PRÉSTAME</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Abrir menú">
                <i class="bi bi-list text-white"></i>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="catalogo.php">Catálogo</a></li>
                    <li class="nav-item"><a class="nav-link activo" href="publicar.php">Publicar objeto</a></li>
                    <li class="nav-item"><a class="nav-link" href="mis-objetos.php">Mis objetos</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-5">
        <header class="text-center mb-4">
            <h1 class="display-6 fw-bold"><?= $id !== null ? 'Editar objeto' : 'Publicar objeto' ?></h1>
            <p class="text-muted">Cuéntale a la comunidad qué tienes, cuánto cobras por día y dónde te pueden encontrar</p>
        </header>

        <?php if ($errorBD): ?>
            <div class="alert alert-warning text-center">La base de datos no está lista. Abre <a href="instalar_bd.php">instalar_bd.php</a> una vez y vuelve a intentar.</div>
        <?php elseif ($noEncontrado): ?>
            <div class="text-center">
                <h4>Objeto no encontrado</h4>
                <p class="text-muted">Ese objeto no existe o no es tuyo.</p>
                <a class="btn btn-warning fw-bold" href="mis-objetos.php">Ir a mis objetos</a>
            </div>
        <?php else: ?>
        <div class="row justify-content-center">
            <div class="col-md-9 col-lg-7">
                <form id="objetoForm" class="objeto-card p-4">
                    <input type="hidden" name="id_objeto" value="<?= e($objeto['id_objeto']) ?>">

                    <div class="mb-3">
                        <label for="nombre" class="form-label fw-bold">Nombre del objeto</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Ej. Taladro inalámbrico" value="<?= e($objeto['nombre']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="descripcion" class="form-label fw-bold">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="4" placeholder="Estado, accesorios que incluye, condiciones del préstamo..." required><?= e($objeto['descripcion']) ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="id_categoria" class="form-label fw-bold">Categoría</label>
                            <select class="form-select" id="id_categoria" name="id_categoria" required>
                                <option value="">Elige una categoría</option>
                                <?php foreach ($categorias as$cat): ?>
                                    <option value="<?= (int)$cat['id_categoria'] ?>" <?= (string)$objeto['id_categoria'] === (string)$cat['id_categoria'] ? 'selected' : '' ?>><?= e($cat['nombre_categoria']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="precio_dia" class="form-label fw-bold">Precio por día (₡)</label>
                            <input type="number" class="form-control" id="precio_dia" name="precio_dia" min="1" placeholder="Ej. 5000" value="<?= e($objeto['precio_dia'] !== '' && $objeto['precio_dia'] !== null ? (int)$objeto['precio_dia'] : '') ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="ubicacion" class="form-label fw-bold">Ubicación</label>
                        <select class="form-select" id="ubicacion" name="ubicacion" required>
                            <option value="">Elige dónde se retira el objeto</option>
                            <?php foreach ($ubicaciones as$lugar): ?>
                                <option value="<?= e($lugar) ?>" <?= (string)$objeto['ubicacion'] === (string)$lugar ? 'selected' : '' ?>><?= e($lugar) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="imagen" class="form-label fw-bold">Foto (opcional)</label>
                        <?php if (!empty($objeto['imagen'])): ?>
                            <div class="mb-2"><img class="foto-actual" src="uploads/<?= e(basename($objeto['imagen'])) ?>" alt="Foto actual"></div>
                        <?php endif; ?>
                        <input type="file" class="form-control" id="imagen" name="imagen" accept=".jpg,.jpeg,.png,.webp">
                        <div class="form-text">JPG, PNG o WEBP, máximo 2 MB.</div>
                    </div>

                    <?php if ($id !== null): ?>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="disponibilidad" name="disponibilidad" value="1" <?= (int)$objeto['disponibilidad'] === 1 ? 'checked' : '' ?>>
                            <label class="form-check-label" for="disponibilidad">Disponible para alquiler</label>
                        </div>
                    <?php endif; ?>

                    <div class="d-flex gap-2">
                        <button class="btn btn-warning fw-bold" type="submit" id="guardarBtn"><?= $id !== null ? 'Guardar cambios' : 'Publicar objeto' ?></button>
                        <a class="btn btn-outline-dark" href="mis-objetos.php">Cancelar</a>
                    </div>

                    <div id="mensaje" class="mt-3" role="status" aria-live="polite"></div>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <script src="./js/publicarApp.js"></script>
</body>

</html>