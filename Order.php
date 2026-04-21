<?php
class Order {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($customer_id, $product, $quantity, $user_id) {
        $stmt = $this->conn->prepare(
            "INSERT INTO orders (customer_id, product, quantity, user_id)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("isii", $customer_id, $product, $quantity, $user_id);
        return $stmt->execute();
    }

    public function getAll() {
        return $this->conn->query("
            SELECT orders.id,
                   customers.name AS customer,
                   orders.product,
                   orders.quantity,
                   users.username
            FROM orders
            JOIN customers ON customers.id = orders.customer_id
            JOIN users ON users.id = orders.user_id
        ");
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM orders WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function update($id, $customer_id, $product, $quantity) {
        $stmt = $this->conn->prepare(
            "UPDATE orders SET customer_id=?, product=?, quantity=? WHERE id=?"
        );
        $stmt->bind_param("isii", $customer_id, $product, $quantity, $id);
        return $stmt->execute();
    }

    public function delete($id) {
    $stmt = $this->conn->prepare("DELETE FROM orders WHERE id=?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}
}
?>