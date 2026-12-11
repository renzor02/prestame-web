<?php
session_start();
$registroExitoso = isset($_GET['registro']) && $_GET['registro'] === 'exitoso';
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRÉSTAME - Iniciar Sesión</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<header class="site-header"><div class="nav-wrap">
    <a class="brand" href="index.php"><span class="brand-mark">P</span> PRÉSTAME</a>
    <nav class="main-nav"><a href="index.php">Inicio</a><a href="catalogo.php">Catálogo</a><a href="index.php#como-funciona">Cómo funciona</a></nav>
    <div class="nav-actions"><a class="btn btn-orange btn-small" href="registrar.php">Crear cuenta</a></div>
    <button class="menu-toggle" type="button" aria-label="Abrir menú">☰</button>
</div></header>

<main class="auth-wrapper">
    <div class="auth-card">
        <h2>Iniciar Sesión - PRÉSTAME</h2>

        <?php if ($registroExitoso): ?>
            <div class="alert-box alert-success">¡Cuenta creada con éxito! Ya puedes iniciar sesión.</div>
        <?php elseif ($error === '1'): ?>
            <div class="alert-box alert-error">Correo o contraseña incorrectos.</div>
        <?php elseif ($error === 'bd'): ?>
            <div class="alert-box alert-error">Ocurrió un error de base de datos. Intenta nuevamente.</div>
        <?php endif; ?>

        <form action="api/login.php" method="POST">
            <div class="form-group">
                <label for="correo">Correo Electrónico:</label>
                <input type="email" id="correo" name="correo" required>
            </div>
            <div class="form-group">
                <label for="contrasena">Contraseña:</label>
                <input type="password" id="contrasena" name="contrasena" required>
            </div>
            <button type="submit" class="btn btn-orange btn-full">Entrar</button>
        </form>
        <p class="auth-footer-text">¿No tienes cuenta? <a href="registrar.php">Regístrate aquí</a></p>
    </div>
</main>

<footer class="site-footer"><a class="brand brand-footer" href="index.php"><span class="brand-mark">P</span> PRÉSTAME</a><p>Comparte, encuentra y aprovecha.</p><small>© <?= date('Y') ?> PRÉSTAME. Proyecto académico.</small></footer>
<script src="js/app.js" defer></script>
<script src="js/login.js" defer></script>
</body>
</html>