<?php

// Datos ficticios para comprobar la presentación del formulario.
$titulo = [
    'id_titulo' => 1,
    'titulo' => 'Introducción a PHP',
    'precio' => '500.00',
    'id_pub' => 1
];

$publicadores = [
    ['id_pub' => 1, 'nombre' => 'Editorial de prueba']
];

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

    <a href="index.php">Volver al listado</a>

    <p>Vista de prueba con datos ficticios. No guarda cambios.</p>

    <form method="post">
        <p>
            <label for="titulo">Título:</label>

            <input
                type="text"
                id="titulo"
                name="titulo"
                value="<?= htmlspecialchars(
                    $titulo['titulo'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
                required
            >
        </p>

        <p>
            <label for="precio">Precio:</label>

            <input
                type="number"
                id="precio"
                name="precio"
                value="<?= htmlspecialchars(
                    $titulo['precio'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
                min="0"
                step="0.01"
                required
            >
        </p>

        <p>
            <label for="id_pub">Editorial:</label>

            <select id="id_pub" name="id_pub" required>
                <option value="">Selecciona una editorial</option>

                <?php foreach ($publicadores as $publicador): ?>
                    <option
                        value="<?= (int) $publicador['id_pub'] ?>"
                        <?= $publicador['id_pub'] == $titulo['id_pub']
                            ? 'selected'
                            : '' ?>
                    >
                        <?= htmlspecialchars(
                            $publicador['nombre'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <button type="submit" disabled>Guardar cambios</button>
    </form>
</body>
</html>