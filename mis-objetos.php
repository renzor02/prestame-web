<?php
session_start();

if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis objetos | PRÉSTAME</title>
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
                    <li class="nav-item"><a class="nav-link" href="publicar.php">Publicar objeto</a></li>
                    <li class="nav-item"><a class="nav-link activo" href="mis-objetos.php">Mis objetos</a></li>
                    <li class="nav-item"><a class="nav-link" href="api/logout.php">Cerrar sesión</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-5">
        <header class="text-center mb-4">
            <h1 class="display-6 fw-bold">Mis objetos</h1>
            <p class="text-muted">Edita, elimina o cambia la disponibilidad de lo que publicaste</p>
        </header>
        <div class="row justify-content-center mb-4">
            <div class="col-md-7 col-lg-5">
                <form id="buscarForm" class="input-group">
                    <input id="objetoInput" class="form-control"
                        placeholder="Buscar por nombre" aria-label="Objeto">
                    <button class="btn btn-warning fw-bold" type="submit">Buscar</button>
                </form>
            </div>
        </div>
        <div class="text-center mb-4">
            <a class="btn btn-warning fw-bold" href="publicar.php"><i class="bi bi-plus-lg"></i> Publicar objeto</a>
            <button id="todosBtn" class="btn btn-outline-dark">Mostrar todos</button>
            <div id="mensaje" class="text-center mb-4 mt-3" role="status" aria-live="polite"></div>
            <div id="tarjetas" class="row g-4 justify-content-center"></div>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <script src="./js/objetosApp.js"></script>
</body>

</html>