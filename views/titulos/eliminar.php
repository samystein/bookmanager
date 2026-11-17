<?php

// Datos ficticios: después vendrán de getById().
$titulo = [
    'id_titulo' => 1,
    'titulo' => 'Introducción a PHP'
];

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

    <p>Vista de prueba con datos ficticios. No elimina registros.</p>

    <p>
        ¿Deseas eliminar el título
        <strong>
            <?= htmlspecialchars(
                $titulo['titulo'],
                ENT_QUOTES,
                'UTF-8'
            ) ?>
        </strong>?
    </p>

    <form method="post">
        <input
            type="hidden"
            name="id_titulo"
            value="<?= (int) $titulo['id_titulo'] ?>"
        >

        <button type="submit" disabled>
            Confirmar eliminación
        </button>

        <a href="index.php">Cancelar</a>
    </form>
</body>
</html>