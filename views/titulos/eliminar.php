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

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Eliminar título</title>
</head>
<body>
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
</body>
</html>