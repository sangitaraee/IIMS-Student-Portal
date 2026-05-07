<?php

class Database
{
    private $host = 'localhost';
    private $db_name = "iims";
    private $username = 'root';
    private $password = '';
    private $conn;

    public function __construct()
    {
        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name}",
                $this->username,
                $this->password
            );
            // echo "Connection Successful";
        } catch (\PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }
    public function getConnection()
    {
        return $this->conn;
    }
}
