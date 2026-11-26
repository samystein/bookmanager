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

$datos = $modeloTitulo->getById($id);

if ($datos === false) {
    http_response_code(404);
    exit('Título no encontrado.');
}

$publicadores = $modeloTitulo->getPublicadores();

$error = '';

$datos['fecha_pub'] = str_replace(
    ' ',
    'T',
    substr($datos['fecha_pub'], 0, 16)
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $campos = [
        'titulo',
        'tipo',
        'id_pub',
        'precio',
        'notas',
        'fecha_pub',
        'contrato'
    ];

    foreach ($campos as $campo) {
        $datos[$campo] = is_string($_POST[$campo] ?? null)
            ? trim($_POST[$campo])
            : '';
    }

    try {
        $fecha = DateTimeImmutable::createFromFormat(
            '!Y-m-d\TH:i',
            $datos['fecha_pub']
        );

        if (
            $fecha === false ||
            $fecha->format('Y-m-d\TH:i') !== $datos['fecha_pub']
        ) {
            throw new InvalidArgumentException(
                'Introduce una fecha de publicación válida.'
            );
        }

        $idsPublicadores = array_column(
            $publicadores,
            'id_pub'
        );

        if (!in_array($datos['id_pub'], $idsPublicadores, true)) {
            throw new InvalidArgumentException(
                'Selecciona una editorial de la lista.'
            );
        }

        $datosGuardar = $datos;

        $datosGuardar['fecha_pub'] = $fecha->format(
            'Y-m-d H:i:s'
        );

        $guardado = $modeloTitulo->update(
            $id,
            $datosGuardar
        );

        if ($guardado) {
            header('Location: index.php');
            exit;
        }

        $error = 'No se pudo actualizar el título.';

    } catch (InvalidArgumentException $exception) {
        $error = $exception->getMessage();

    } catch (PDOException $exception) {
        $error = 'Ocurrió un error al actualizar en la base de datos.';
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

    <title>Editar título</title>
</head>
<body>
    <h1>Editar título</h1>

    <?php if ($error !== ''): ?>
        <p role="alert">
            <?= $escapar($error) ?>
        </p>
    <?php endif; ?>

    <form method="post">
        <p>
            <label for="id_titulo">Identificador:</label>

            <input
                type="text"
                id="id_titulo"
                value="<?= $escapar($id) ?>"
                readonly
            >
        </p>

        <p>
            <label for="titulo">Título:</label>

            <input
                type="text"
                id="titulo"
                name="titulo"
                maxlength="60"
                value="<?= $escapar($datos['titulo']) ?>"
                required
            >
        </p>

        <p>
            <label for="tipo">Tipo:</label>

            <input
                type="text"
                id="tipo"
                name="tipo"
                maxlength="15"
                value="<?= $escapar($datos['tipo']) ?>"
                required
            >
        </p>

        <p>
            <label for="id_pub">Editorial:</label>

            <select id="id_pub" name="id_pub" required>
                <option value="">Selecciona una editorial</option>

                <?php foreach ($publicadores as $publicador): ?>
                    <option
                        value="<?= $escapar($publicador['id_pub']) ?>"
                        <?= $datos['id_pub'] === $publicador['id_pub']
                            ? 'selected'
                            : '' ?>
                    >
                        <?= $escapar($publicador['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <label for="precio">Precio:</label>

            <input
                type="number"
                id="precio"
                name="precio"
                min="0"
                step="0.01"
                value="<?= $escapar($datos['precio']) ?>"
                required
            >
        </p>

        <p>
            <label for="notas">Notas:</label>

            <textarea
                id="notas"
                name="notas"
                maxlength="255"
                required
            ><?= $escapar($datos['notas']) ?></textarea>
        </p>

        <p>
            <label for="fecha_pub">Fecha de publicación:</label>

            <input
                type="datetime-local"
                id="fecha_pub"
                name="fecha_pub"
                step="60"
                value="<?= $escapar($datos['fecha_pub']) ?>"
                required
            >
        </p>

        <p>
            <label for="contrato">Contrato (1 carácter):</label>

            <input
                type="text"
                id="contrato"
                name="contrato"
                maxlength="1"
                value="<?= $escapar($datos['contrato']) ?>"
                required
            >
        </p>

        <button type="submit">Guardar cambios</button>

        <a href="index.php">Cancelar</a>
    </form>
</body>
</html>