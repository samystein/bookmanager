
<?php

class Database
{
    private $host = "sql104.infinityfree.com";
    private $db_name = "if0_43555280_dblibreria";
    private $username = "if0_43555280";
    private $password = "ZjSKUgQbIbr190";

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
