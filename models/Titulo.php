<?php

class Titulo
{
    private PDO $db;

    Private ?int $id_titulo = null;
    Private string $titulo = "";
    Private float $precio = 0;
    Private ?int $id_pub = null;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }
}