
<?php

class Database
{
    private $host = "localhost";
    private $db_name = "dblibreria";
    private $username = "manuel";
    private $password = "dbpass123";

    public function getConnection()
    {
        $conn = null;

        try {
            $conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password
            );

            $conn->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

        } catch (PDOException $exception) {
            die("Error de conexión: " . $exception->getMessage());
        }

        return $conn;
    }
}
