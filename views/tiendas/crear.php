
<?php

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../models/Tienda.php";

$database = new Database();
$db = $database->getConnection();

$tienda = new Tienda($db);

$errores = [];

$nombre = "";
$direccion = "";
$telefono = "";
$correo = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = trim($_POST["nombre"] ?? "");
    $direccion = trim($_POST["direccion"] ?? "");
    $telefono = trim($_POST["telefono"] ?? "");
    $correo = trim($_POST["correo"] ?? "");

    if ($nombre === "") {
        $errores[] = "El nombre es obligatorio.";
    }

    if ($direccion === "") {
        $errores[] = "La dirección es obligatoria.";
    }

    if ($telefono === "") {
        $errores[] = "El teléfono es obligatorio.";
    }

    if ($correo === "" || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "Introduce un correo electrónico válido.";
    }

    if (empty($errores)) {

        $datos = [
            "nombre" => $nombre,
            "direccion" => $direccion,
            "telefono" => $telefono,
            "correo" => $correo
        ];

        if ($tienda->create($datos)) {
            header("Location: index.php");
            exit;
        } else {
            $errores[] = "No se pudo registrar la tienda.";
        }
    }
}

$links = [
  '/views/tiendas/index.php' => ['title' => 'Tiendas', 'icon' => 'bi-shop'],
  '/views/tiendas/crear.php' => ['title' => 'Crear Tiendas', 'icon' => 'bi-shop'],
  '/views/titulos/index.php' => ['title' => 'Titulos', 'icon' => 'bi-card-heading'],
];
$current = '/views/tiendas/crear.php';
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $links[$current]['title'] ?? 'Admin' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; }
        .sidebar { width: 240px; min-height: 100vh; }
        .sidebar .nav-link { color: rgba(255,255,255,.75); }
        .sidebar .nav-link:hover { color: #fff; }
        .sidebar .nav-link.active { background: #0d6efd; color: #fff; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark d-md-none">
    <div class="container-fluid">
        <span class="navbar-brand">Admin</span>
        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar">
            <span class="navbar-toggler-icon"></span>
        </button>
    </div>
</nav>

<div class="d-flex">
    <aside id="sidebar" class="sidebar offcanvas-md offcanvas-start bg-dark text-white p-3">
        <a href="index.php" class="d-flex align-items-center mb-3 text-white text-decoration-none fs-4">
            <i class="bi bi-shield-lock me-2"></i> Admin
        </a>
        <hr>
        <ul class="nav nav-pills flex-column">
            <?php foreach ($links as $href => $link): ?>
                <li class="nav-item mb-1">
                    <a href="<?= $href ?>" class="nav-link <?= $href === $current ? 'active' : '' ?>">
                        <i class="bi <?= $link['icon'] ?> me-2"></i><?= $link['title'] ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </aside>

    <main class="flex-grow-1 p-4">
        <h1 class="h3 mb-4">Tiendas</h1>

        <div class="card shadow-sm">
            <div class="card-body">
<div class="container mt-5">

    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Registrar Nueva Tienda</h4>
        </div>

        <div class="card-body">

            <?php if (!empty($errores)): ?>

                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errores as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Nombre de la tienda</label>
                    <input type="text"
                           name="nombre"
                           class="form-control"
                           value="<?= htmlspecialchars($nombre) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Dirección</label>
                    <input type="text"
                           name="direccion"
                           class="form-control"
                           value="<?= htmlspecialchars($direccion) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Teléfono</label>
                    <input type="text"
                           name="telefono"
                           class="form-control"
                           value="<?= htmlspecialchars($telefono) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Correo electrónico</label>
                    <input type="email"
                           name="correo"
                           class="form-control"
                           value="<?= htmlspecialchars($correo) ?>"
                           required>
                </div>

                <button type="submit" class="btn btn-primary">
                    Guardar Tienda
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Cancelar
                </a>

            </form>

        </div>
    </div>

</div>


            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Crear Tienda</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

</body>
</html>
