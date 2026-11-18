
<?php

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../models/Tienda.php";

$database = new Database();
$db = $database->getConnection();

$tienda = new Tienda($db);
$tiendas = $tienda->getAll();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gestión de Tiendas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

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

</body>
</html>