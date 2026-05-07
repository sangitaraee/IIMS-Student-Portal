<?php
class Crud {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function Create($query, $params = []) {
        $conn = $this->db->getConnection();
        $stmt = $conn->prepare($query);
        $result = $stmt->execute($params);
        if ($result) {
            return $conn->lastInsertId();
        }
        return false;
    }

    public function Get($query, $params = []) {
        $conn = $this->db->getConnection();
        $stmt = $conn->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function Update($query, $params = []) {
        $conn = $this->db->getConnection();
        $stmt = $conn->prepare($query);
        return $stmt->execute($params);
    }

    public function Delete($query, $params = []) {
        $conn = $this->db->getConnection();
        $stmt = $conn->prepare($query);
        return $stmt->execute($params);
    }

    public function countRows($query, $params = []) {
        $conn = $this->db->getConnection();
        $stmt = $conn->prepare($query);
        $stmt->execute($params);
        return $stmt->rowCount();
    }
}


