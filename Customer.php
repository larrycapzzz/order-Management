<?php
class Customer {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        return $this->conn->query("SELECT * FROM customers");
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM customers WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($name, $email) {
        $stmt = $this->conn->prepare("INSERT INTO customers (name, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $email);
        return $stmt->execute();
    }

    public function update($id, $name, $email) {
        $stmt = $this->conn->prepare("UPDATE customers SET name=?, email=? WHERE id=?");
        $stmt->bind_param("ssi", $name, $email, $id);
        return $stmt->execute();
    }

    
    public function delete($id) {
    $stmt = $this->conn->prepare("DELETE FROM customers WHERE id=?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}
}
?>