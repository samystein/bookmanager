<?php

class Titulo
{
    private PDO $db;

    private ?int $id_titulo = null;
    Private string $titulo = "";
    Private float $precio = 0;
    Private ?int $id_pub = null;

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

    public function getById(int $id): array|false
    {
        $sql = "SELECT id_titulo, titulo, precio, id_pub
        FROM titulos
        WHERE id_titulo = :id";

         $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

        public function create(array $datos): bool
    {
        $titulo = trim($datos['titulo'] ?? '');

        $precio = filter_var(
            $datos['precio'] ?? '',
            FILTER_VALIDATE_FLOAT
        );

        $idPub = filter_var(
            $datos['id_pub'] ?? '',
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($titulo === '') {
            throw new InvalidArgumentException(
                'El título no puede estar vacío.'
            );
        }

        if ($precio === false || $precio < 0) {
            throw new InvalidArgumentException(
                'El precio debe ser un número mayor o igual a cero.'
            );
        }

        if ($idPub === false) {
            throw new InvalidArgumentException(
                'Selecciona una editorial válida.'
            );
        }

        $sql = "INSERT INTO titulos (titulo, precio, id_pub)
                VALUES (:titulo, :precio, :id_pub)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':titulo' => $titulo,
            ':precio' => $precio,
            ':id_pub' => $idPub
        ]);
    }

        public function update(int $id, array $datos): bool
    {
        if ($id < 1) {
            throw new InvalidArgumentException(
                'El identificador del título no es válido.'
            );
        }

        $titulo = trim($datos['titulo'] ?? '');

        $precio = filter_var(
            $datos['precio'] ?? '',
            FILTER_VALIDATE_FLOAT
        );

        $idPub = filter_var(
            $datos['id_pub'] ?? '',
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($titulo === '') {
            throw new InvalidArgumentException(
                'El título no puede estar vacío.'
            );
        }

        if ($precio === false || $precio < 0) {
            throw new InvalidArgumentException(
                'El precio debe ser un número mayor o igual a cero.'
            );
        }

        if ($idPub === false) {
            throw new InvalidArgumentException(
                'Selecciona una editorial válida.'
            );
        }

        $sql = "UPDATE titulos
                SET titulo = :titulo,
                    precio = :precio,
                    id_pub = :id_pub
                WHERE id_titulo = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':titulo' => $titulo,
            ':precio' => $precio,
            ':id_pub' => $idPub,
            ':id' => $id
        ]);
    }

        public function delete(int $id): bool
    {
        if ($id < 1) {
            throw new InvalidArgumentException(
                'El identificador del título no es válido.'
            );
        }

        $sql = "DELETE FROM titulos
                WHERE id_titulo = :id";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    

}
