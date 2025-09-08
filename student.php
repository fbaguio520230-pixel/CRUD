<?php
// student.php

require_once 'database.php';

class Student {
    private $conn;
    private $table_name = "student"; 

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect(); 
    }

    public function create($first_name, $email) {
        $sql = "INSERT INTO " . $this->table_name . " (first_name, email) VALUES (:first_name, :email)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':first_name' => $first_name,
            ':email' => $email
        ]);
    }

    public function readAll() {
        $sql = "SELECT * FROM " . $this->table_name;
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $sql = "SELECT * FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $first_name, $email) {
        $sql = "UPDATE " . $this->table_name . " 
                SET first_name = :first_name, email = :email 
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':first_name' => $first_name,
            ':email' => $email
        ]);
    }

    public function delete($id) {
        $sql = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
?>
