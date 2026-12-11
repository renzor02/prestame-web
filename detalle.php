<?php
session_start();

function e($valor) {
    return htmlspecialchars((string)($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

$logueado = isset($_SESSION['id_usuario']);
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$objeto = null;
$errorBD = false;

if ($id) {
    try {
        require_once __DIR__ . '/api/conexion.php';
        $sql = "SELECT o.id_objeto, o.nombre, o.descripcion, o.precio_dia, o.ubicacion,
                       o.imagen, o.disponibilidad, c.nombre_categoria,
                       u.nombre AS nombre_propietario, u.telefono AS telefono_propietario
                FROM objetos o
                LEFT JOIN categorias c ON c.id_categoria = o.id_categoria
                INNER JOIN usuarios u ON u.id_usuario = o.id_usuario
                WHERE o.id_objeto = :id
                LIMIT 1";
        $stmt = $conexion->prepare($sql);
        $stmt->execute(['id' => $id]);
        $objeto = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    } catch (PDOException $e) {
        $errorBD = true;
    }
}

$telefonoWhatsApp = '';
if ($objeto && !empty($objeto['telefono_propietario'])) {
    $telefonoWhatsApp = preg_replace('/\D+/', '', $objeto['telefono_propietario']);
    if (strlen($telefonoWhatsApp) === 8) {
        $telefonoWhatsApp = '506' . $telefonoWhatsApp;
    }
}
$mensajeWhatsApp = $objeto ? rawurlencode('Hola, me interesa alquilar el objeto "' . $objeto['nombre'] . '" que vi en PRÉSTAME. ¿Está disponible?') : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del objeto | PRÉSTAME</title>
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
<main class="detail-main">
    <a class="back-link" href="catalogo.php">← Volver al catálogo</a>
    <?php if ($errorBD): ?>
        <div class="notice">No se pudo consultar el objeto. Verifica la conexión o ejecuta <code>instalar_bd.php</code>.</div>
    <?php elseif (!$objeto): ?>
        <div class="empty-state"><div class="empty-icon">?</div><h2>Objeto no encontrado</h2><p>El objeto solicitado no existe o ya no está publicado.</p><a class="btn btn-orange" href="catalogo.php">Regresar al catálogo</a></div>
    <?php else: ?>
        <div class="detail-grid">
            <div class="detail-image">
                <?php if (!empty($objeto['imagen'])): ?><img src="uploads/<?= e(basename($objeto['imagen'])) ?>" alt="<?= e($objeto['nombre']) ?>"><?php else: ?><span class="placeholder-icon">🧰</span><?php endif; ?>
            </div>
            <section class="detail-info">
                <span class="category-label"><?= e($objeto['nombre_categoria'] ?: 'Herramienta') ?></span>
                <h1><?= e($objeto['nombre']) ?></h1>
                <p class="detail-location">⌖ <?= e($objeto['ubicacion']) ?></p>
                <div class="detail-price">₡<?= number_format((float)$objeto['precio_dia'], 0, ',', '.') ?><small> / por día</small></div>
                <div class="detail-divider"></div>
                <h2>Descripción</h2>
                <p class="detail-description"><?= nl2br(e($objeto['descripcion'])) ?></p>
                <div class="availability <?= (int)$objeto['disponibilidad'] === 1 ? 'available' : 'unavailable' ?>">
                    <?= (int)$objeto['disponibilidad'] === 1 ? '● Disponible para alquiler' : '● No disponible actualmente' ?>
                </div>
                <div class="owner-card"><div class="owner-avatar"><?= e(mb_strtoupper(mb_substr($objeto['nombre_propietario'], 0, 1, 'UTF-8'), 'UTF-8')) ?></div><div><small>PUBLICADO POR</small><strong><?= e($objeto['nombre_propietario']) ?></strong><span>Propietario del objeto</span></div></div>
                <?php if ((int)$objeto['disponibilidad'] === 1 && $telefonoWhatsApp !== ''): ?>
                    <a class="btn btn-orange btn-full contact-btn" target="_blank" rel="noopener noreferrer" href="https://wa.me/<?= e($telefonoWhatsApp) ?>?text=<?= $mensajeWhatsApp ?>">Contactar por WhatsApp ↗</a>
                <?php else: ?>
                    <p class="notice">No hay un número de contacto disponible o el objeto no está disponible.</p>
                <?php endif; ?>
            </section>
        </div>
    <?php endif; ?>
</main>
<footer class="site-footer"><a class="brand brand-footer" href="index.php"><span class="brand-mark">P</span> PRÉSTAME</a><p>Comparte, encuentra y aprovecha.</p><small>© <?= date('Y') ?> PRÉSTAME.</small></footer>
<script src="js/app.js" defer></script>
</body>
</html>