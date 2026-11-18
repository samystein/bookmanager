<?php

class Tienda
{
    private $conn;
    private $table = "tiendas";

    public function __construct($db)
    {
        $this->conn = $db;
    }


public function getAll()
{
    $sql = "SELECT * FROM " . $this->table;

    $stmt = $this->conn->prepare($sql);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function getById($id)
{
    $sql = "SELECT * FROM " . $this->table . " WHERE id = :id";

    $stmt = $this->conn->prepare($sql);

    $stmt->execute([
        ':id' => $id
    ]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

public function create($datos)
{
    $sql = "INSERT INTO " . $this->table . "
            (nombre, direccion, telefono, correo)
            VALUES
            (:nombre, :direccion, :telefono, :correo)";

    $stmt = $this->conn->prepare($sql);

    return $stmt->execute([
        ':nombre' => $datos['nombre'],
        ':direccion' => $datos['direccion'],
        ':telefono' => $datos['telefono'],
        ':correo' => $datos['correo']
    ]);
}

public function update($id, $datos)
{
    $sql = "UPDATE " . $this->table . "
            SET nombre = :nombre,
                direccion = :direccion,
                telefono = :telefono,
                correo = :correo
            WHERE id = :id";

    $stmt = $this->conn->prepare($sql);

    return $stmt->execute([
        ':nombre' => $datos['nombre'],
        ':direccion' => $datos['direccion'],
        ':telefono' => $datos['telefono'],
        ':correo' => $datos['correo'],
        ':id' => $id
    ]);
}
public function delete($id)
{
    $sql = "DELETE FROM " . $this->table . " WHERE id = :id";

    $stmt = $this->conn->prepare($sql);

    return $stmt->execute([
        ':id' => $id
    ]);
}
}
