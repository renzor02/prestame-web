<?php
// Procesa el inicio de sesión: valida correo y contraseña y guarda el usuario en la sesión.
session_start();
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: ../login.php");
    exit();
}

$correo = trim($_POST['correo'] ?? '');
$contrasena = $_POST['contrasena'] ?? '';

try {
    $stmt = $conexion->prepare("SELECT id_usuario, nombre, contrasena FROM usuarios WHERE correo = :correo");
    $stmt->execute(['correo' => $correo]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($contrasena, $usuario['contrasena'])) {
        session_regenerate_id(true);
        $_SESSION['id_usuario'] = (int)$usuario['id_usuario'];
        $_SESSION['nombre'] = $usuario['nombre'];
        header("Location: ../mis-objetos.php");
        exit();
    }
    header("Location: ../login.php?error=1");
    exit();
} catch (PDOException $e) {
    header("Location: ../login.php?error=bd");
    exit();
}
?>
