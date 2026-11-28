<?php

class Tienda
{
    private PDO $conn;
    private string $table = "tiendas";

    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }

    public function getAll(): array
    {
        $stmt = $this->conn->prepare(
            "SELECT id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos FROM {$this->table} ORDER BY id_tienda"
        );
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(string $id): array|false
    {
        $stmt = $this->conn->prepare(
            "SELECT id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos FROM {$this->table} WHERE id_tienda = :id"
        );
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create(array $datos): bool
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO {$this->table} (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos) VALUES (:id, :nombre, :direccion, :ciudad, :estado, :pais, :cod_postal, :terminos)"
        );

        return $stmt->execute($this->parametros($datos) + [':id' => $datos['id_tienda']]);
    }

    public function update(string $id, array $datos): bool
    {
        $stmt = $this->conn->prepare(
            "UPDATE {$this->table} SET nombre_tienda = :nombre, direcc_tienda = :direccion, ciudad = :ciudad, estado = :estado, pais = :pais, cod_postal = :cod_postal, terminos = :terminos WHERE id_tienda = :id"
        );

        return $stmt->execute($this->parametros($datos) + [':id' => $id]);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id_tienda = :id");

        return $stmt->execute([':id' => $id]);
    }

    private function parametros(array $datos): array
    {
        return [
            ':nombre' => $datos['nombre_tienda'],
            ':direccion' => $datos['direcc_tienda'],
            ':ciudad' => $datos['ciudad'],
            ':estado' => $datos['estado'],
            ':pais' => $datos['pais'],
            ':cod_postal' => $datos['cod_postal'],
            ':terminos' => $datos['terminos'],
        ];
    }
}
