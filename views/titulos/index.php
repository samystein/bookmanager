<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$database = new Database();

$db = $database->getConnection();

$modeloTitulo = new Titulo($db);

$titulos = $modeloTitulo->getAll();

$links = [
    '/views/tiendas/index.php' => ['title' => 'Tiendas', 'icon' => 'bi-shop'],
  '/views/titulos/index.php' => ['title' => 'Titulos', 'icon' => 'bi-card-heading'],
];
$current = '/views/titulos/index.php';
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
    <a href="crear.php">Crear título</a>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Precio</th>
                <th>Editorial (ID)</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            <?php if (empty($titulos)): ?>
                <tr>
                    <td colspan="5">
                        No hay títulos para mostrar.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($titulos as $titulo): ?>
                    <tr>
                        <td>
                            <?= htmlspecialchars(
                                $titulo['id_titulo'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $titulo['titulo'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </td>

                        <td>
                            <?php if ($titulo['precio'] === null): ?>
                                Sin precio
                            <?php else: ?>
                                <?= number_format(
                                    (float) $titulo['precio'],
                                    2
                                ) ?>
                            <?php endif; ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $titulo['id_pub'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </td>

                        <td>
                            <a href="/views/titulos/editar.php?id=<?= rawurlencode($titulo['id_titulo']) ?>">
                                Editar
                            </a>

                            <a href="/views/titulos/eliminar.php?id=<?= rawurlencode($titulo['id_titulo']) ?>">
                                Eliminar
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
