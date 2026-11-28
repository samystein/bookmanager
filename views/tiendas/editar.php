<?php
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../models/Tienda.php";

$id = filter_input(INPUT_GET, 'id', FILTER_UNSAFE_RAW);
if (!is_string($id) || !preg_match('/^[A-Za-z0-9]{1,4}$/', $id)) { http_response_code(400); exit('Identificador no válido.'); }
$campos = ['nombre_tienda' => '', 'direcc_tienda' => '', 'ciudad' => '', 'estado' => '', 'pais' => '', 'cod_postal' => '', 'terminos' => ''];
$errores = [];
$esc = static fn($valor): string => htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$tienda = null;
try {
    $tienda = new Tienda((new Database())->getConnection());
    $registro = $tienda->getById($id);
    if (!$registro) { http_response_code(404); exit('La tienda no existe.'); }
} catch (Throwable $exception) {
    error_log('Store lookup failed: ' . $exception->getMessage());
    $registro = array_fill_keys(array_keys($campos), '');
    $errores[] = 'No se pudo cargar la tienda. Verifica la conexión y la estructura de la tabla.';
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($campos as $campo => $_) $registro[$campo] = trim((string) ($_POST[$campo] ?? ''));
    $longitudes = ['nombre_tienda' => 40, 'direcc_tienda' => 40, 'ciudad' => 15, 'estado' => 2, 'pais' => 3, 'cod_postal' => 5, 'terminos' => 6];
    foreach ($longitudes as $campo => $maximo) {
        if ($registro[$campo] === '') $errores[] = 'Todos los campos son obligatorios.';
        elseif ((function_exists('mb_strlen') ? mb_strlen($registro[$campo], 'UTF-8') : strlen($registro[$campo])) > $maximo) $errores[] = 'Uno o más campos superan la longitud permitida.';
    }
    if (!$errores && $tienda) {
        try { if ($tienda->update($id, $registro)) { header('Location: index.php'); exit; } $errores[] = 'No se pudo actualizar la tienda.'; }
        catch (Throwable $exception) { error_log('Store update failed: ' . $exception->getMessage()); $errores[] = 'No se pudo actualizar la tienda.'; }
    }
}
?>
<!DOCTYPE html>
<html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Editar tienda</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><main class="container py-5"><div class="card shadow-sm mx-auto" style="max-width: 760px"><div class="card-header bg-warning"><h1 class="h4 mb-0">Editar tienda <?= $esc($id) ?></h1></div><div class="card-body">
<?php if ($errores): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errores as $error): ?><li><?= $esc($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post"><div class="row">
<?php foreach (['nombre_tienda' => ['Nombre', 40], 'direcc_tienda' => ['Dirección', 40], 'ciudad' => ['Ciudad', 15], 'estado' => ['Estado', 2], 'pais' => ['País', 3], 'cod_postal' => ['Código postal', 5], 'terminos' => ['Términos', 6]] as $campo => [$label, $max]): ?>
<div class="col-md-6 mb-3"><label class="form-label" for="<?= $esc($campo) ?>"><?= $esc($label) ?></label><input class="form-control" id="<?= $esc($campo) ?>" name="<?= $esc($campo) ?>" maxlength="<?= $max ?>" value="<?= $esc($registro[$campo] ?? '') ?>" required></div>
<?php endforeach; ?>
</div><button class="btn btn-warning" type="submit">Guardar cambios</button> <a class="btn btn-secondary" href="index.php">Cancelar</a></form>
</div></div></main></body></html>
