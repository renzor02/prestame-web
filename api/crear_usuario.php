<?php
session_start();
require_once __DIR__ . '/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../registrar.php');
    exit();
}

$nombre = trim($_POST['nombre'] ?? '');
$correo = trim($_POST['correo'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');
$contrasena = $_POST['contrasena'] ?? '';

if (strlen($nombre) < 2 || strlen($nombre) > 100) {
    header('Location: ../registrar.php?error=nombre');
    exit();
}

if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || strlen($correo) > 150) {
    header('Location: ../registrar.php?error=correo');
    exit();
}

$telefonoLimpio = preg_replace('/\s+/', '', $telefono);
if (strlen($telefonoLimpio) < 8 || strlen($telefonoLimpio) > 20) {
    header('Location: ../registrar.php?error=telefono');
    exit();
}

if (strlen($contrasena) < 6) {
    header('Location: ../registrar.php?error=contrasena');
    exit();
}

try {
    $stmt = $conexion->prepare('SELECT id_usuario FROM usuarios WHERE correo = :correo LIMIT 1');
    $stmt->execute(['correo' => $correo]);
    if ($stmt->fetch()) {
        header('Location: ../registrar.php?error=duplicado');
        exit();
    }

    $hash = password_hash($contrasena, PASSWORD_BCRYPT);
    $sql = 'INSERT INTO usuarios (nombre, correo, telefono, contrasena) VALUES (:nombre, :correo, :telefono, :contrasena)';
    $insert = $conexion->prepare($sql);
    $insert->execute([
        'nombre' => $nombre,
        'correo' => $correo,
        'telefono' => $telefonoLimpio,
        'contrasena' => $hash,
    ]);

    header('Location: ../login.php?registro=exitoso');
    exit();
} catch (PDOException $e) {
    header('Location: ../registrar.php?error=bd');
    exit();
}