<?php
require_once 'database.php';

class Product {
    private $conn;
    private $table = 'tbl_products';

    public function __construct(){
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function create($name, $price, $quantity){
        $sql = "INSERT INTO $this->table (name, price, quantity)
                VALUES (:name, :price, :quantity)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'name' => $name,
            'price' => $price,
            'quantity' => $quantity
        ]);
    }

    public function readAll(){
        $sql = "SELECT * FROM $this->table ORDER BY id DESC";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id){
        $sql = "SELECT * FROM $this->table WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $name, $price, $quantity){
        $sql = "UPDATE $this->table SET name = :name, price = :price, quantity = :quantity WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'name' => $name,
            'price' => $price,
            'quantity' => $quantity,
            'id' => $id
        ]);
    }

    public function delete($id){
        $sql = "DELETE FROM $this->table WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}
?>
