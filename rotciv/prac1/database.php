<?php
require_once 'connection.php';

class Register {
    private $conn;

    public function __construct() {
        $db = new Connection();
        $this ->conn = $db->conn;
    }

    public function registerV($brand, $mileage, $gas, $password) {
        $hashedPassword = $password;
        $stmt = $this->conn->prepare("INSERT INTO vehicleinfo(brand, mileage, gas, password) VALUES (?, ?, ?, ?)");
        $stmt -> bind_param("ssss", $brand, $mileage, $gas, $hashedPassword);
        return $stmt->execute();
    }
}