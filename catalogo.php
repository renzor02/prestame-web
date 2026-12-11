<?php
session_start();

function e($valor) {
    return htmlspecialchars((string)($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

$logueado = isset($_SESSION['id_usuario']);
$busqueda = trim($_GET['q'] ?? '');
$categoria = trim($_GET['categoria'] ?? '');
$ubicacion = trim($_GET['ubicacion'] ?? '');
$objetos = [];
$categorias = [];
$ubicaciones = [];
$errorBD = false;

try {
    require_once __DIR__ . '/api/conexion.php';
    $categorias = $conexion->query("SELECT id_categoria, nombre_categoria FROM categorias ORDER BY nombre_categoria")->fetchAll(PDO::FETCH_ASSOC);
    $ubicaciones = $conexion->query("SELECT DISTINCT ubicacion FROM objetos WHERE disponibilidad = 1 AND ubicacion IS NOT NULL AND ubicacion <> '' ORDER BY ubicacion")->fetchAll(PDO::FETCH_COLUMN);

    $sql = "SELECT o.id_objeto, o.nombre, o.descripcion, o.precio_dia, o.ubicacion,
                   o.imagen, c.nombre_categoria
            FROM objetos o
            LEFT JOIN categorias c ON c.id_categoria = o.id_categoria
            WHERE o.disponibilidad = 1";
    $params = [];

    if ($busqueda !== '') {
        $sql .= " AND (o.nombre LIKE :busqueda OR o.descripcion LIKE :busqueda)";
        $params['busqueda'] = '%' . $busqueda . '%';
    }
    if ($categoria !== '' && ctype_digit($categoria)) {
        $sql .= " AND o.id_categoria = :categoria";
        $params['categoria'] = (int)$categoria;
    }
    if ($ubicacion !== '') {
        $sql .= " AND o.ubicacion = :ubicacion";
        $params['ubicacion'] = $ubicacion;
    }

    $sql .= " ORDER BY o.id_objeto DESC";
    $stmt = $conexion->prepare($sql);
    $stmt->execute($params);
    $objetos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $errorBD = true;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo | PRÉSTAME</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<header class="site-header"><div class="nav-wrap">
    <a class="brand" href="index.php"><span class="brand-mark">P</span> PRÉSTAME</a>
    <nav class="main-nav">
        <a href="index.php">Inicio</a>
        <a class="active" href="catalogo.php">Catálogo</a>
        <a href="index.php#como-funciona">Cómo funciona</a>
        <?php if ($logueado): ?>
            <a href="mis-objetos.php">Mis objetos</a>
        <?php endif; ?>
    </nav>
    <div class="nav-actions">
        <?php if ($logueado): ?>
            <a class="btn btn-orange btn-small" href="publicar.php">Publicar objeto</a>
            <a class="btn btn-outline btn-small" href="api/logout.php">Cerrar sesión</a>
        <?php else: ?>
            <a class="btn btn-outline btn-small" href="login.php">Iniciar sesión</a>
            <a class="btn btn-orange btn-small" href="registrar.php">Crear cuenta</a>
        <?php endif; ?>
    </div>
    <button class="menu-toggle" type="button" aria-label="Abrir menú">☰</button>
</div></header>

<main>
    <section class="catalog-hero"><span class="eyebrow">ENCUENTRA LO QUE NECESITAS</span><h1>Catálogo de <span>objetos</span></h1><p>Explora herramientas y artículos disponibles para alquilar en tu comunidad.</p></section>
    <section class="catalog-layout">
        <aside class="filter-panel">
            <div class="filter-title"><h2>Filtrar búsqueda</h2><span>⌘</span></div>
            <form method="GET" action="catalogo.php" class="filter-form">
                <label for="q">Nombre o palabra clave</label>
                <input type="search" id="q" name="q" placeholder="Ej. taladro, escalera..." value="<?= e($busqueda) ?>">
                <label for="categoria">Categoría</label>
                <select id="categoria" name="categoria">
                    <option value="">Todas las categorías</option>
                    <?php foreach ($categorias as $cat): ?>
                        <option value="<?= (int)$cat['id_categoria'] ?>" <?= (string)$categoria === (string)$cat['id_categoria'] ? 'selected' : '' ?>><?= e($cat['nombre_categoria']) ?></option>
                    <?php endforeach; ?>
                </select>
                <label for="ubicacion">Ubicación</label>
                <select id="ubicacion" name="ubicacion">
                    <option value="">Todas las ubicaciones</option>
                    <?php foreach ($ubicaciones as $lugar): ?>
                        <option value="<?= e($lugar) ?>" <?= $ubicacion === $lugar ? 'selected' : '' ?>><?= e($lugar) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn btn-orange btn-full" type="submit">Aplicar filtros</button>
                <a class="clear-filters" href="catalogo.php">Limpiar filtros</a>
            </form>
        </aside>

        <div class="catalog-results">
            <div class="results-heading"><div><span class="eyebrow">CATÁLOGO PRÉSTAME</span><h2>Objetos disponibles</h2></div><span class="result-count"><?= count($objetos) ?> resultado(s)</span></div>
            <?php if ($errorBD): ?>
                <div class="notice"><strong>Catálogo pendiente de configuración.</strong><br>Ejecuta <code>instalar_bd.php</code> para crear la base de datos y sus tablas.</div>
            <?php elseif (!$objetos): ?>
                <div class="empty-state"><div class="empty-icon">⌕</div><h3>No encontramos objetos</h3><p>Prueba con otro nombre o elimina alguno de los filtros.</p><a class="btn btn-outline" href="catalogo.php">Ver todo el catálogo</a></div>
            <?php else: ?>
                <div class="product-grid">
                    <?php foreach ($objetos as $objeto): ?>
                        <article class="product-card">
                            <a class="product-image" href="detalle.php?id=<?= (int)$objeto['id_objeto'] ?>">
                                <?php if (!empty($objeto['imagen'])): ?><img src="uploads/<?= e(basename($objeto['imagen'])) ?>" alt="<?= e($objeto['nombre']) ?>"><?php else: ?><span class="placeholder-icon">🧰</span><?php endif; ?>
                            </a>
                            <div class="product-info">
                                <span class="category-label"><?= e($objeto['nombre_categoria'] ?: 'Herramienta') ?></span>
                                <h3><?= e($objeto['nombre']) ?></h3>
                                <p class="product-description"><?= e($objeto['descripcion']) ?></p>
                                <p class="product-location">⌖ <?= e($objeto['ubicacion']) ?></p>
                                <div class="product-footer"><strong>₡<?= number_format((float)$objeto['precio_dia'], 0, ',', '.') ?><small> / día</small></strong><a href="detalle.php?id=<?= (int)$objeto['id_objeto'] ?>">Ver detalle →</a></div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>
<footer class="site-footer"><a class="brand brand-footer" href="index.php"><span class="brand-mark">P</span> PRÉSTAME</a><p>Comparte, encuentra y aprovecha.</p><small>© <?= date('Y') ?> PRÉSTAME.</small></footer>
<script src="js/app.js" defer></script>
</body>
</html>