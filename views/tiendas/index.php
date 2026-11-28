
<?php

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../models/Tienda.php";

$database = new Database();
$db = $database->getConnection();

$tienda = new Tienda($db);
$tiendas = $tienda->getAll();

$links = [
    '/views/tiendas/index.php' => ['title' => 'Tiendas', 'icon' => 'bi-shop'],
  '/views/titulos/index.php' => ['title' => 'Titulos', 'icon' => 'bi-card-heading'],
];
$current = '/views/tiendas/index.php';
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

    <div class="d-flex justify-content-between mb-4">
        <h2>Gestión de Tiendas</h2>

        <a href="crear.php" class="btn btn-primary">
            + Nueva Tienda
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-striped table-hover">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Dirección</th>
                            <th>Teléfono</th>
                            <th>Correo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (count($tiendas) > 0): ?>

                        <?php foreach ($tiendas as $registro): ?>

                            <tr>
                                <td><?= htmlspecialchars($registro['id']) ?></td>
                                <td><?= htmlspecialchars($registro['nombre']) ?></td>
                                <td><?= htmlspecialchars($registro['direccion']) ?></td>
                                <td><?= htmlspecialchars($registro['telefono']) ?></td>
                                <td><?= htmlspecialchars($registro['correo']) ?></td>

                                <td>
                                    <a href="editar.php?id=<?= (int)$registro['id'] ?>"
                                       class="btn btn-warning btn-sm">
                                        Editar
                                    </a>

                                    <a href="eliminar.php?id=<?= (int)$registro['id'] ?>"
                                       class="btn btn-danger btn-sm">
                                        Eliminar
                                    </a>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="text-center">
                                No hay tiendas registradas.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>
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
