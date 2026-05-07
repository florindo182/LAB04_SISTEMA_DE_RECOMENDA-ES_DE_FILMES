<?php

class Database
{
    private $host = "localhost:3307";
    private $dbname = "sistema_filmes";
    private $username = "root";
    private $password = "";
    public $conn;

    public function connect()
    {
        $this->conn = null;
        try {
            
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";

            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

        } catch (PDOException $e) {
            // Em produção, evita-se mostrar o erro detalhado ao utilizador
            // Por agora, o die é útil para o teu desenvolvimento
            die("Erro de ligação: " . $e->getMessage());
        }

        return $this->conn;
    }
}