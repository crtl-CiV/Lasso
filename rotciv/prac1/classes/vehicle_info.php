<?php
require_once __DIR__ . '/../interface/payment_interface.php';

class VehicleI implements PaymentIF{
    public function transport($vehicle){
        echo "You are riding a $vehicle for transportation <br>";
    }

    public function fare($amount){
        echo "The minimum fare is P$amount <br><br>";
    }
}