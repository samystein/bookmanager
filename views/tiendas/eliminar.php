<?php
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../models/Tienda.php";

$id = filter_input(INPUT_GET, 'id', FILTER_UNSAFE_RAW);
if (!is_string($id) || !preg_match('/^[A-Za-z0-9]{1,4}$/', $id)) { http_response_code(400); exit('Identificador no válido.'); }
$registro = null;
$error = '';
$esc = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
try {
    $tienda = new Tienda((new Database())->getConnection());
    $registro = $tienda->getById($id);
    if (!$registro) { http_response_code(404); exit('La tienda no existe.'); }
} catch (Throwable $exception) {
    error_log('Store lookup failed: ' . $exception->getMessage());
    $error = 'No se pudo cargar la tienda. Revisa la conexión y la estructura de la tabla.';
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($tienda, $registro)) {
    try {
        if ($tienda->delete($id)) { header('Location: index.php'); exit; }
        $error = 'No se pudo eliminar la tienda.';
    } catch (Throwable $exception) {
        error_log('Store deletion failed: ' . $exception->getMessage());
        $error = 'No se pudo eliminar la tienda.';
    }
}
?>
<!DOCTYPE html>
<html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Eliminar tienda</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><main class="container py-5"><div class="card shadow-sm mx-auto" style="max-width: 720px"><div class="card-header bg-danger text-white"><h1 class="h4 mb-0">Eliminar tienda</h1></div><div class="card-body">
<?php if ($error !== ''): ?><div class="alert alert-danger"><?= $esc($error) ?></div><?php endif; ?>
<?php if ($registro): ?><div class="alert alert-warning">¿Confirmas que deseas eliminar esta tienda?</div>
<dl class="row"><?php foreach (['id_tienda' => 'ID', 'nombre_tienda' => 'Nombre', 'direcc_tienda' => 'Dirección', 'ciudad' => 'Ciudad', 'estado' => 'Estado', 'pais' => 'País', 'cod_postal' => 'Código postal', 'terminos' => 'Términos'] as $campo => $etiqueta): ?><dt class="col-sm-4"><?= $esc($etiqueta) ?></dt><dd class="col-sm-8"><?= $esc($registro[$campo]) ?></dd><?php endforeach; ?></dl>
<form method="post"><button type="submit" class="btn btn-danger">Sí, eliminar</button> <a href="index.php" class="btn btn-secondary">Cancelar</a></form>
<?php else: ?><a href="index.php" class="btn btn-secondary">Volver</a><?php endif; ?>
</div></div></main></body></html>
