<?php

class BasicPayment implements PaymentProcessor {
    public function process(float $amount): float {
        echo "Base Payment: $amount\n";
        return $amount;
    }
}