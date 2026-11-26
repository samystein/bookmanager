<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$database = new Database();

$db = $database->getConnection();

$modeloTitulo = new Titulo($db);

$titulos = $modeloTitulo->getAll();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Listado de títulos</title>
</head>
<body>
    <h1>Listado de títulos</h1>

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
                            <a href="editar.php?id=<?= rawurlencode($titulo['id_titulo']) ?>">
                                Editar
                            </a>

                            <a href="eliminar.php?id=<?= rawurlencode($titulo['id_titulo']) ?>">
                                Eliminar
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>