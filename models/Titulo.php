<?php

class Titulo
{
    private PDO $db;

private ?string $id_titulo = null;
private string $titulo = "";
private float $precio = 0;
private ?string $id_pub = null;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
{
    $sql = "SELECT id_titulo, titulo, precio, id_pub
            FROM titulos
            ORDER BY titulo";

    $stmt = $this->db->prepare($sql);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
    public function getPublicadores(): array
{
    $sql = "SELECT id_pub, nombre_pub AS nombre
            FROM publicadores
            ORDER BY nombre_pub";

    $stmt = $this->db->prepare($sql);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

   public function getById(string $id): array|false
{
    $sql = "SELECT id_titulo, titulo, tipo, id_pub,
                   precio, avance, total_ventas, notas,
                   fecha_pub, contrato
            FROM titulos
            WHERE id_titulo = :id";

    $stmt = $this->db->prepare($sql);

    $stmt->bindValue(':id', $id, PDO::PARAM_STR);

    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
}
       public function create(array $datos): bool
{
    $idTitulo = trim($datos['id_titulo'] ?? '');
    $titulo = trim($datos['titulo'] ?? '');
    $tipo = trim($datos['tipo'] ?? '');
    $idPub = trim($datos['id_pub'] ?? '');
    $notas = trim($datos['notas'] ?? '');
    $fechaPub = trim($datos['fecha_pub'] ?? '');
    $contrato = trim($datos['contrato'] ?? '');

    $precio = filter_var(
        $datos['precio'] ?? '',
        FILTER_VALIDATE_FLOAT
    );

    if ($idTitulo === '' || strlen($idTitulo) > 6) {
        throw new InvalidArgumentException(
            'El identificador del título debe tener entre 1 y 6 caracteres.'
        );
    }

    if (
        $titulo === '' ||
        $tipo === '' ||
        $notas === '' ||
        $fechaPub === '' ||
        $contrato === ''
    ) {
        throw new InvalidArgumentException(
            'Completa todos los campos obligatorios.'
        );
    }

    if ($idPub === '' || strlen($idPub) > 4) {
        throw new InvalidArgumentException(
            'Selecciona una editorial válida.'
        );
    }

    if ($precio === false || $precio < 0) {
        throw new InvalidArgumentException(
            'El precio debe ser un número mayor o igual a cero.'
        );
    }

    $sql = "INSERT INTO titulos (
                id_titulo, titulo, tipo, id_pub,
                precio, notas, fecha_pub, contrato
            )
            VALUES (
                :id_titulo, :titulo, :tipo, :id_pub,
                :precio, :notas, :fecha_pub, :contrato
            )";

    $stmt = $this->db->prepare($sql);

    return $stmt->execute([
        ':id_titulo' => $idTitulo,
        ':titulo' => $titulo,
        ':tipo' => $tipo,
        ':id_pub' => $idPub,
        ':precio' => $precio,
        ':notas' => $notas,
        ':fecha_pub' => $fechaPub,
        ':contrato' => $contrato
    ]);
}

       public function update(string $id, array $datos): bool
{
    $id = trim($id);

    if ($id === '' || strlen($id) > 6) {
        throw new InvalidArgumentException(
            'El identificador del título no es válido.'
        );
    }

    $titulo = trim($datos['titulo'] ?? '');
    $tipo = trim($datos['tipo'] ?? '');
    $idPub = trim($datos['id_pub'] ?? '');
    $notas = trim($datos['notas'] ?? '');
    $fechaPub = trim($datos['fecha_pub'] ?? '');
    $contrato = trim($datos['contrato'] ?? '');

    $precio = filter_var(
        $datos['precio'] ?? '',
        FILTER_VALIDATE_FLOAT
    );

    if (
        $titulo === '' ||
        $tipo === '' ||
        $notas === '' ||
        $fechaPub === '' ||
        $contrato === ''
    ) {
        throw new InvalidArgumentException(
            'Completa todos los campos obligatorios.'
        );
    }

    if ($idPub === '' || strlen($idPub) > 4) {
        throw new InvalidArgumentException(
            'Selecciona una editorial válida.'
        );
    }

    if ($precio === false || $precio < 0) {
        throw new InvalidArgumentException(
            'El precio debe ser un número mayor o igual a cero.'
        );
    }

    $sql = "UPDATE titulos
            SET titulo = :titulo,
                tipo = :tipo,
                id_pub = :id_pub,
                precio = :precio,
                notas = :notas,
                fecha_pub = :fecha_pub,
                contrato = :contrato
            WHERE id_titulo = :id";

    $stmt = $this->db->prepare($sql);

    return $stmt->execute([
        ':titulo' => $titulo,
        ':tipo' => $tipo,
        ':id_pub' => $idPub,
        ':precio' => $precio,
        ':notas' => $notas,
        ':fecha_pub' => $fechaPub,
        ':contrato' => $contrato,
        ':id' => $id
    ]);
}
     public function delete(string $id): bool
{
    $id = trim($id);

    if ($id === '' || strlen($id) > 6) {
        throw new InvalidArgumentException(
            'El identificador del título no es válido.'
        );
    }

    $tablasRelacionadas = [
        'derechos',
        'titulo_autor',
        'detalle_venta'
    ];

    foreach ($tablasRelacionadas as $tabla) {
        $sql = "SELECT COUNT(*)
                FROM $tabla
                WHERE id_titulo = :id";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':id', $id, PDO::PARAM_STR);

        $stmt->execute();

        if ((int) $stmt->fetchColumn() > 0) {
            throw new InvalidArgumentException(
                'No se puede eliminar el título porque tiene registros relacionados.'
            );
        }
    }

    $sql = "DELETE FROM titulos
            WHERE id_titulo = :id";

    $stmt = $this->db->prepare($sql);

    $stmt->bindValue(':id', $id, PDO::PARAM_STR);

    return $stmt->execute();
}

    

}