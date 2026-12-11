<?php
// Monta la base de datos de PRÉSTAME ejecutando database/prestame_db.sql
// Uso: abrir http://localhost/prestame-web/instalar_bd.php (basta una vez).
// Si cambian el usuario o la contraseña de MySQL, ajustarlos aquí y en api/conexion.php.

$host = 'localhost';
$username = 'root';
$password = '';

$ok = false;
$mensaje = '';
$ejecutadas = 0;

try {
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // leemos el archivo .sql y lo separamos en sentencias por el ";"
    $sql = file_get_contents(__DIR__ . '/database/prestame_db.sql');
    $sentencias = explode(';', $sql);

    foreach ($sentencias as $sentencia) {
        $sentencia = trim($sentencia);
        if ($sentencia != '') {
            $pdo->exec($sentencia);
            $ejecutadas++;
        }
    }
    $ok = true;
    $mensaje = "Base de datos prestame_db lista ($ejecutadas sentencias ejecutadas).";
} catch (Exception $e) {
    $mensaje = 'No se pudo montar la base de datos: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalar base de datos | PRÉSTAME</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<main class="detail-main">
    <div class="notice">
        <strong><?= $ok ? '✓ Listo' : '✗ Hubo un problema' ?></strong><br>
        <?= htmlspecialchars($mensaje) ?>
    </div>
    <?php if ($ok): ?>
        <p>Tablas creadas: usuarios, categorias, ubicaciones y objetos.</p>
        <p><a class="btn btn-orange" href="index.php">Ir al inicio →</a></p>
    <?php else: ?>
        <p>Revisa que MySQL esté encendido (XAMPP) y que el usuario y la contraseña de este archivo sean los correctos.</p>
    <?php endif; ?>
</main>
</body>
</html>
