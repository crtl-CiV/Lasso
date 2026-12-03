<?php 
interface PaymentIF{
    public function transport($vehicle);
    public function fare($amount);
}
?>