<?php
interface PaymentInterface {
    
    public function pay($amount);
    public function discount($amount);
}
?>