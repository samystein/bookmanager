<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$database = new Database();
$db = $database->getConnection();

$modeloTitulo = new Titulo($db);

$id = is_string($_GET['id'] ?? null)
    ? trim($_GET['id'])
    : '';

if ($id === '' || strlen($id) > 6) {
    http_response_code(400);
    exit('Identificador no válido.');
}

$titulo = $modeloTitulo->getById($id);

if ($titulo === false) {
    http_response_code(404);
    exit('Título no encontrado.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $eliminado = $modeloTitulo->delete($id);

        if ($eliminado) {
            header('Location: index.php');
            exit;
        }

        $error = 'No se pudo eliminar el título.';

    } catch (InvalidArgumentException $exception) {
        $error = $exception->getMessage();

    } catch (PDOException $exception) {
        $error = 'Ocurrió un error al eliminar en la base de datos.';
    }
}

$escapar = static function ($valor): string {
    return htmlspecialchars(
        (string) $valor,
        ENT_QUOTES,
        'UTF-8'
    );
};

$links = [
  '/views/tiendas/index.php' => ['title' => 'Tiendas', 'icon' => 'bi-shop'],
  '/views/titulos/index.php' => ['title' => 'Titulos', 'icon' => 'bi-card-heading'],
  '/views/titulos/eliminar.php' => ['title' => 'Eliminar Titulos', 'icon' => 'bi-card-heading'],
];
$current = '/views/titulos/eliminar.php';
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
    <h1>Eliminar título</h1>

    <?php if ($error !== ''): ?>
        <p role="alert">
            <?= $escapar($error) ?>
        </p>
    <?php endif; ?>

    <p>¿Seguro que deseas eliminar este título?</p>

    <dl>
        <dt>Identificador</dt>
        <dd><?= $escapar($titulo['id_titulo']) ?></dd>

        <dt>Título</dt>
        <dd><?= $escapar($titulo['titulo']) ?></dd>
    </dl>

    <form method="post">
        <button type="submit">Confirmar eliminación</button>

        <a href="index.php">Cancelar</a>
    </form>
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

