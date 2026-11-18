
<?php

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../models/Tienda.php";

$database = new Database();
$db = $database->getConnection();

$tienda = new Tienda($db);

$errores = [];

$nombre = "";
$direccion = "";
$telefono = "";
$correo = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = trim($_POST["nombre"] ?? "");
    $direccion = trim($_POST["direccion"] ?? "");
    $telefono = trim($_POST["telefono"] ?? "");
    $correo = trim($_POST["correo"] ?? "");

    // Validar campos
    if ($nombre === "") {
        $errores[] = "El nombre es obligatorio.";
    }

    if ($direccion === "") {
        $errores[] = "La dirección es obligatoria.";
    }

    if ($telefono === "") {
        $errores[] = "El teléfono es obligatorio.";
    }

    if ($correo === "" || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "Introduce un correo electrónico válido.";
    }

    // Registrar tienda
    if (empty($errores)) {

        $datos = [
            "nombre" => $nombre,
            "direccion" => $direccion,
            "telefono" => $telefono,
            "correo" => $correo
        ];

        if ($tienda->create($datos)) {
            header("Location: index.php");
            exit;
        } else {
            $errores[] = "No se pudo registrar la tienda.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Crear Tienda</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Registrar Nueva Tienda</h4>
        </div>

        <div class="card-body">

            <?php if (!empty($errores)): ?>

                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errores as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Nombre de la tienda</label>
                    <input type="text"
                           name="nombre"
                           class="form-control"
                           value="<?= htmlspecialchars($nombre) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Dirección</label>
                    <input type="text"
                           name="direccion"
                           class="form-control"
                           value="<?= htmlspecialchars($direccion) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Teléfono</label>
                    <input type="text"
                           name="telefono"
                           class="form-control"
                           value="<?= htmlspecialchars($telefono) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Correo electrónico</label>
                    <input type="email"
                           name="correo"
                           class="form-control"
                           value="<?= htmlspecialchars($correo) ?>"
                           required>
                </div>

                <button type="submit" class="btn btn-primary">
                    Guardar Tienda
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