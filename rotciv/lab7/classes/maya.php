<?php
require_once 'payment_provider.php';

class Maya extends Payment {
    public function pay($amount) {
        echo "Paying ₱$amount with Maya<br>";
    }

    public function discount($amount) {
        echo "Your discount is ₱$amount if paying through Maya<br><br>";
    }
}
?>