
<?php

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../models/Tienda.php";

$database = new Database();
$db = $database->getConnection();

$tienda = new Tienda($db);

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("Identificador de tienda no válido.");
}

// Buscar la tienda
$registro = $tienda->getById($id);

if (!$registro) {
    die("La tienda no existe.");
}

// Confirmar eliminación
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if ($tienda->delete($id)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "No se pudo eliminar la tienda.";
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Eliminar Tienda</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow-sm">

        <div class="card-header bg-danger text-white">
            <h4 class="mb-0">Eliminar Tienda</h4>
        </div>

        <div class="card-body">

            <div class="alert alert-warning">
                ¿Estás seguro de que deseas eliminar esta tienda?
                Esta acción no se puede deshacer.
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <p><strong>Nombre:</strong>
                <?= htmlspecialchars($registro['nombre']) ?>
            </p>

            <p><strong>Dirección:</strong>
                <?= htmlspecialchars($registro['direccion']) ?>
            </p>

            <p><strong>Teléfono:</strong>
                <?= htmlspecialchars($registro['telefono']) ?>
            </p>

            <p><strong>Correo:</strong>
                <?= htmlspecialchars($registro['correo']) ?>
            </p>

            <form method="POST">

                <button type="submit" class="btn btn-danger">
                    Sí, eliminar
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Cancelar
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>
