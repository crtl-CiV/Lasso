<?php 

require_once '../classes/gcash.php';

$gcash = new Gcash();
$gcash->pay(10000);
$gcash->discount(1000);

?>