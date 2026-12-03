<?php
require_once 'payment_provider.php';

class Gcash extends Payment {
    public function pay($amount) {
        echo "Paying ₱$amount with GCash<br>";
    }

    public function discount($amount) {
        echo "Your discount is ₱$amount if paying through GCash<br><br>";
    }
}
?>