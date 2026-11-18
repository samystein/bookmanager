
<?php

// Importar las clases
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../models/Tienda.php";

// Crear conexión
$database = new Database();
$db = $database->getConnection();

// Crear objeto Tienda
$tienda = new Tienda($db);

$errores = [];

// Obtener y validar el ID
$id = $_GET['id'] ?? '';

if (!is_string($id) || !ctype_digit($id) || (int)$id <= 0) {
    die("Identificador de tienda no válido.");
}

$id = (int) $id;

// Buscar la tienda
$registro = $tienda->getById($id);

if (!$registro) {
    die("La tienda no existe.");
}

// Procesar formulario
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $datos = [
        "nombre" => trim($_POST["nombre"] ?? ""),
        "direccion" => trim($_POST["direccion"] ?? ""),
        "telefono" => trim($_POST["telefono"] ?? ""),
        "correo" => trim($_POST["correo"] ?? "")
    ];

    // Validaciones
    if ($datos["nombre"] === "") {
        $errores[] = "El nombre es obligatorio.";
    }

    if ($datos["direccion"] === "") {
        $errores[] = "La dirección es obligatoria.";
    }

    if ($datos["telefono"] === "") {
        $errores[] = "El teléfono es obligatorio.";
    }

    if (!filter_var($datos["correo"], FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El correo electrónico no es válido.";
    }

    // Actualizar registro
    if (empty($errores)) {

        if ($tienda->update($id, $datos)) {
            header("Location: index.php");
            exit;
        } else {
            $errores[] = "No se pudo actualizar la tienda.";
        }
    }

    // Conservar los datos introducidos
    $registro = array_merge($registro, $datos);
}

?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar Tienda</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow-sm">

        <div class="card-header bg-warning">
            <h4 class="mb-0">Editar Tienda</h4>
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
                           value="<?= htmlspecialchars($registro['nombre']) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Dirección</label>

                    <input type="text"
                           name="direccion"
                           class="form-control"
                           value="<?= htmlspecialchars($registro['direccion']) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Teléfono</label>

                    <input type="text"
                           name="telefono"
                           class="form-control"
                           value="<?= htmlspecialchars($registro['telefono']) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Correo electrónico</label>

                    <input type="email"
                           name="correo"
                           class="form-control"
                           value="<?= htmlspecialchars($registro['correo']) ?>"
                           required>
                </div>

                <button type="submit" class="btn btn-warning">
                    Guardar Cambios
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
