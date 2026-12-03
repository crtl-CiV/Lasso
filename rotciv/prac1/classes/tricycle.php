<?php
require_once 'vehicle_info.php';

class Tricycle extends VehicleI {
    public function transport($vehicle){
        echo "You are riding a $vehicle for transportation <br>";
    }

    public function fare($amount){
        echo "The minimum fare is P$amount <br><br>";
    }
}