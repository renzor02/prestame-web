<?php
session_start();
$mensajesError = [
    'nombre' => 'Ingresa un nombre válido (entre 2 y 100 caracteres).',
    'correo' => 'Ingresa un correo electrónico válido.',
    'telefono' => 'Ingresa un número de teléfono válido (al menos 8 dígitos).',
    'contrasena' => 'La contraseña debe tener al menos 6 caracteres.',
    'duplicado' => 'Ya existe una cuenta registrada con ese correo electrónico.',
    'bd' => 'No se pudo completar el registro por un error de base de datos.',
];
$codigoError = $_GET['error'] ?? '';
$textoError = $mensajesError[$codigoError] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRÉSTAME - Registro de Usuario</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<header class="site-header"><div class="nav-wrap">
    <a class="brand" href="index.php"><span class="brand-mark">P</span> PRÉSTAME</a>
    <nav class="main-nav"><a href="index.php">Inicio</a><a href="catalogo.php">Catálogo</a><a href="index.php#como-funciona">Cómo funciona</a></nav>
    <div class="nav-actions"><a class="btn btn-outline btn-small" href="login.php">Iniciar sesión</a></div>
    <button class="menu-toggle" type="button" aria-label="Abrir menú">☰</button>
</div></header>

<main class="auth-wrapper">
    <div class="auth-card">
        <h2>Registro de Usuario - PRÉSTAME</h2>

        <?php if ($textoError !== ''): ?>
            <div class="alert-box alert-error"><?= htmlspecialchars($textoError, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form action="api/crear_usuario.php" method="POST">
            <div class="form-group">
                <label for="nombre">Nombre Completo:</label>
                <input type="text" id="nombre" name="nombre" required>
            </div>
            <div class="form-group">
                <label for="correo">Correo Electrónico:</label>
                <input type="email" id="correo" name="correo" required>
            </div>
            <div class="form-group">
                <label for="telefono">Teléfono de Contacto:</label>
                <input type="tel" id="telefono" name="telefono" required placeholder="Ej: 88888888">
            </div>
            <div class="form-group">
                <label for="contrasena">Contraseña:</label>
                <input type="password" id="contrasena" name="contrasena" required>
            </div>
            <button type="submit" class="btn btn-orange btn-full">Registrarse</button>
        </form>
        <p class="auth-footer-text">¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a></p>
    </div>
</main>

<footer class="site-footer"><a class="brand brand-footer" href="index.php"><span class="brand-mark">P</span> PRÉSTAME</a><p>Comparte, encuentra y aprovecha.</p><small>© <?= date('Y') ?> PRÉSTAME. Proyecto académico.</small></footer>
<script src="js/app.js" defer></script>
<script src="js/login.js" defer></script>
</body>
</html>