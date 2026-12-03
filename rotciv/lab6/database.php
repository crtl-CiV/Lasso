<?php
require_once 'connection.php';

class Register {
    private $conn;

    public function __construct() {
        $db = new Connection();
        $this->conn = $db->conn;
    }

    public function registerUser($firstName, $lastName, $email, $password) {
        $hashedPassword = $password; 
        $stmt = $this->conn->prepare("INSERT INTO accountdb (firstname, lastname, email, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $firstName, $lastName, $email, $hashedPassword);
        return $stmt->execute();
    }
}
?>
