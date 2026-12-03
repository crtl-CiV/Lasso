<?php

include 'classes/Person.php';
include 'classes/Phone.php';

$person = new Person();
$phone = new Phone();

$person->personInfo("Corvera");
$phone->phoneInfo("OPPO", "Android", "******");
$phone->getPass("******");
$phone->getSpecs("128GB", "8GB", "Snapdragon");
?>