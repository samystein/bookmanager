<?php
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../models/Tienda.php";

$campos = ['id_tienda' => '', 'nombre_tienda' => '', 'direcc_tienda' => '', 'ciudad' => '', 'estado' => '', 'pais' => '', 'cod_postal' => '', 'terminos' => ''];
$errores = [];
$esc = static fn($valor): string => htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$tienda = null;
try {
    $tienda = new Tienda((new Database())->getConnection());
} catch (Throwable $exception) {
    error_log('Store connection failed: ' . $exception->getMessage());
    $errores[] = 'No se pudo conectar con la base de datos.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($campos as $campo => $_) $campos[$campo] = trim((string) ($_POST[$campo] ?? ''));
    if (!preg_match('/^[A-Za-z0-9]{1,4}$/', $campos['id_tienda'])) $errores[] = 'El ID debe tener entre 1 y 4 caracteres alfanuméricos.';
    $longitudes = ['nombre_tienda' => 40, 'direcc_tienda' => 40, 'ciudad' => 15, 'estado' => 2, 'pais' => 3, 'cod_postal' => 5, 'terminos' => 6];
    foreach ($longitudes as $campo => $maximo) {
        if ($campos[$campo] === '') $errores[] = 'Todos los campos son obligatorios.';
        elseif ((function_exists('mb_strlen') ? mb_strlen($campos[$campo], 'UTF-8') : strlen($campos[$campo])) > $maximo) $errores[] = 'Uno o más campos superan la longitud permitida.';
    }
    if (!$errores && $tienda) {
        try {
            if ($tienda->create($campos)) { header('Location: index.php'); exit; }
            $errores[] = 'No se pudo registrar la tienda.';
        } catch (Throwable $exception) {
            error_log('Store creation failed: ' . $exception->getMessage());
            $errores[] = 'No se pudo registrar la tienda. Comprueba que el ID no esté repetido.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Nueva tienda</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><main class="container py-5"><div class="card shadow-sm mx-auto" style="max-width: 760px"><div class="card-header bg-primary text-white"><h1 class="h4 mb-0">Registrar tienda</h1></div><div class="card-body">
<?php if ($errores): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errores as $error): ?><li><?= $esc($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post"><div class="row">
<?php foreach (['id_tienda' => ['ID de tienda', 4], 'nombre_tienda' => ['Nombre', 40], 'direcc_tienda' => ['Dirección', 40], 'ciudad' => ['Ciudad', 15], 'estado' => ['Estado', 2], 'pais' => ['País', 3], 'cod_postal' => ['Código postal', 5], 'terminos' => ['Términos', 6]] as $campo => [$label, $max]): ?>
<div class="col-md-6 mb-3"><label class="form-label" for="<?= $esc($campo) ?>"><?= $esc($label) ?></label><input class="form-control" id="<?= $esc($campo) ?>" name="<?= $esc($campo) ?>" maxlength="<?= $max ?>" value="<?= $esc($campos[$campo]) ?>" required></div>
<?php endforeach; ?>
</div><button class="btn btn-primary" type="submit">Guardar</button> <a class="btn btn-secondary" href="index.php">Cancelar</a></form>
</div></div></main></body></html>
