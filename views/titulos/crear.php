<?php

// Después obtendremos las editoriales desde MySQL.
$publicadores = ["samystein"];

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear título</title>
</head>
<body>
    <h1>Crear título</h1>

    <a href="index.php">Volver al listado</a>

    <form method="post">
        <p>
            <label for="titulo">Título:</label>
            <input
                type="text"
                id="titulo"
                name="titulo"
                required
            >
        </p>

        <p>
            <label for="precio">Precio:</label>
            <input
                type="number"
                id="precio"
                name="precio"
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
                    <option value="<?= (int) $publicador['id_pub'] ?>">
                        <?= htmlspecialchars(
                            $publicador['nombre'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>El guardado estará disponible al conectar la base de datos.</p>

        <button type="submit" disabled>Guardar título</button>
    </form>
</body>
</html>
