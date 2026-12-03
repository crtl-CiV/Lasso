<?php
require_once __DIR__ . '/../interfaces/payment_interface.php';

class Payment implements PaymentInterface {
    public function pay($amount) {
        echo "Paying ₱$amount using PaymentProvider<br>";
    }

    public function discount($amount) {
        echo "Your discount is ₱$amount<br>";
    }
}
?>