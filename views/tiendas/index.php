<?php
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../models/Tienda.php";

$error = '';
$tiendas = [];
$esc = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
try {
    $tiendas = (new Tienda((new Database())->getConnection()))->getAll();
} catch (Throwable $exception) {
    error_log('Store listing failed: ' . $exception->getMessage());
    $error = 'No se pudo cargar el listado. Revisa la conexión y la estructura de la tabla tiendas.';
}
?>
<!DOCTYPE html>
<html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Gestión de tiendas</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><main class="container py-5">
<div class="d-flex justify-content-between align-items-center mb-4"><h1 class="h2">Gestión de tiendas</h1><a href="crear.php" class="btn btn-primary">Nueva tienda</a></div>
<?php if ($error !== ''): ?><div class="alert alert-danger"><?= $esc($error) ?></div><?php endif; ?>
<div class="card shadow-sm"><div class="card-body"><div class="table-responsive"><table class="table table-striped table-hover align-middle mb-0">
<thead class="table-dark"><tr><th>ID</th><th>Nombre</th><th>Dirección</th><th>Ciudad</th><th>Estado</th><th>País</th><th>Código postal</th><th>Términos</th><th>Acciones</th></tr></thead><tbody>
<?php if ($error === '' && !$tiendas): ?><tr><td colspan="9" class="text-center">No hay tiendas registradas.</td></tr>
<?php elseif ($error === ''): foreach ($tiendas as $registro): ?><tr>
<td><?= $esc($registro['id_tienda']) ?></td><td><?= $esc($registro['nombre_tienda']) ?></td><td><?= $esc($registro['direcc_tienda']) ?></td><td><?= $esc($registro['ciudad']) ?></td><td><?= $esc($registro['estado']) ?></td><td><?= $esc($registro['pais']) ?></td><td><?= $esc($registro['cod_postal']) ?></td><td><?= $esc($registro['terminos']) ?></td>
<td class="text-nowrap"><a href="editar.php?id=<?= rawurlencode($registro['id_tienda']) ?>" class="btn btn-warning btn-sm">Editar</a> <a href="eliminar.php?id=<?= rawurlencode($registro['id_tienda']) ?>" class="btn btn-danger btn-sm">Eliminar</a></td></tr>
<?php endforeach; endif; ?></tbody></table></div></div></div>
</main></body></html>
