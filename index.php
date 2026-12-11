<?php
session_start();
$objetosDestacados = [];
$errorBD = false;
$logueado = isset($_SESSION['id_usuario']);

try {
    require_once __DIR__ . '/api/conexion.php';
    $sql = "SELECT o.id_objeto, o.nombre, o.descripcion, o.precio_dia,
                   o.ubicacion, o.imagen, c.nombre_categoria
            FROM objetos o
            LEFT JOIN categorias c ON c.id_categoria = o.id_categoria
            WHERE o.disponibilidad = 1
            ORDER BY o.id_objeto DESC
            LIMIT 6";
    $stmt = $conexion->query($sql);
    $objetosDestacados = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $errorBD = true;
}

function e($valor) {
    return htmlspecialchars((string)($valor ?? ''), ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRÉSTAME | Alquila lo que necesitas</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<header class="site-header">
    <div class="nav-wrap">
        <a class="brand" href="index.php"><span class="brand-mark">P</span> PRÉSTAME</a>
        <nav class="main-nav">
            <a class="active" href="index.php">Inicio</a>
            <a href="catalogo.php">Catálogo</a>
            <a href="#como-funciona">Cómo funciona</a>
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
    </div>
</header>

<main>
    <section class="hero">
        <div class="hero-content">
            <span class="eyebrow"><span class="status-dot"></span> COMUNIDAD DE ALQUILER COLABORATIVO</span>
            <h1>La herramienta que necesitas,<br><span>cuando la necesitas.</span></h1>
            <p>Encuentra herramientas y artículos cerca de ti. Alquila de forma sencilla, económica y segura con PRÉSTAME.</p>
            <div class="hero-actions">
                <a class="btn btn-orange" href="catalogo.php">Explorar catálogo <span>→</span></a>
                <a class="btn btn-light-outline" href="<?= $logueado ? 'publicar.php' : 'registrar.php' ?>">
                    <?= $logueado ? 'Publicar un objeto' : 'Únete a PRÉSTAME' ?>
                </a>
            </div>
            <div class="hero-points">
                <span>✓ Ahorra dinero</span><span>✓ Encuentra cerca de ti</span><span>✓ Aprovecha lo que ya existe</span>
            </div>
        </div>
        <div class="hero-visual">
            <div class="visual-card visual-card-main">
                <div class="visual-top"><span>HERRAMIENTAS DISPONIBLES</span><span class="live-tag">● EN LÍNEA</span></div>
                <div class="tool-illustration">🛠️</div>
                <div class="visual-bottom"><div><strong>Todo para tu próximo proyecto</strong><small>Explora opciones en tu comunidad</small></div><span class="visual-arrow">↗</span></div>
            </div>
            <div class="floating-note"><span class="note-icon">₡</span><div><strong>Solo pagas por usar</strong><small>Alquiler por día</small></div></div>
            <div class="hero-grid"></div>
        </div>
    </section>

    <section class="stats-strip">
        <div><strong>01</strong><span>Busca lo que necesitas</span></div>
        <div><strong>02</strong><span>Revisa precio y ubicación</span></div>
        <div><strong>03</strong><span>Contacta al propietario</span></div>
    </section>

    <section class="section" id="como-funciona">
        <div class="section-heading">
            <div><span class="eyebrow">SENCILLO Y PRÁCTICO</span><h2>¿Cómo funciona PRÉSTAME?</h2></div>
            <p>Una forma práctica de encontrar artículos que necesitas sin tener que comprarlos.</p>
        </div>
        <div class="steps-grid">
            <article class="step-card"><span class="step-number">01</span><div class="step-icon">⌕</div><h3>Explora</h3><p>Busca herramientas por nombre, categoría o ubicación.</p></article>
            <article class="step-card"><span class="step-number">02</span><div class="step-icon">▤</div><h3>Compara</h3><p>Consulta las características y el precio por día de cada objeto.</p></article>
            <article class="step-card"><span class="step-number">03</span><div class="step-icon">↗</div><h3>Contacta</h3><p>Comunícate directamente con el propietario para coordinar el alquiler.</p></article>
        </div>
    </section>

    <section class="section section-muted">
        <div class="section-heading">
            <div><span class="eyebrow">OPCIONES DE LA COMUNIDAD</span><h2>Objetos disponibles</h2></div>
            <a class="text-link" href="catalogo.php">Ver todo el catálogo →</a>
        </div>
        <?php if ($errorBD): ?>
            <div class="notice">El catálogo estará disponible cuando se ejecute <code>instalar_bd.php</code> y se publiquen los primeros objetos.</div>
        <?php elseif (!$objetosDestacados): ?>
            <div class="empty-state"><div class="empty-icon">▦</div><h3>Aún no hay publicaciones</h3><p>Cuando se publiquen objetos, aparecerán aquí.</p><a class="btn btn-orange" href="catalogo.php">Ir al catálogo</a></div>
        <?php else: ?>
            <div class="product-grid">
                <?php foreach ($objetosDestacados as $objeto): ?>
                    <article class="product-card">
                        <a class="product-image" href="detalle.php?id=<?= (int)$objeto['id_objeto'] ?>">
                            <?php if (!empty($objeto['imagen'])): ?>
                                <img src="uploads/<?= e(basename($objeto['imagen'])) ?>" alt="<?= e($objeto['nombre']) ?>">
                            <?php else: ?><span class="placeholder-icon">🧰</span><?php endif; ?>
                        </a>
                        <div class="product-info">
                            <span class="category-label"><?= e($objeto['nombre_categoria'] ?: 'Herramienta') ?></span>
                            <h3><?= e($objeto['nombre']) ?></h3>
                            <p class="product-location">⌖ <?= e($objeto['ubicacion']) ?></p>
                            <div class="product-footer"><strong>₡<?= number_format((float)$objeto['precio_dia'], 0, ',', '.') ?><small> / día</small></strong><a href="detalle.php?id=<?= (int)$objeto['id_objeto'] ?>">Ver detalle →</a></div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="cta-band">
        <div><span class="eyebrow">FORMA PARTE DE LA COMUNIDAD</span><h2>¿Tienes algo que otras personas podrían necesitar?</h2><p>PRÉSTAME conecta a quienes tienen herramientas con quienes necesitan utilizarlas.</p></div>
        <a class="btn btn-orange" href="<?= $logueado ? 'mis-objetos.php' : 'login.php' ?>">
            <?= $logueado ? 'Gestionar mis objetos →' : 'Ingresar a mi cuenta →' ?>
        </a>
    </section>
</main>

<footer class="site-footer"><a class="brand brand-footer" href="index.php"><span class="brand-mark">P</span> PRÉSTAME</a><p>Comparte, encuentra y aprovecha.</p><small>© <?= date('Y') ?> PRÉSTAME.</small></footer>
<script src="js/app.js" defer></script>
</body>
</html>