<?php

    class Person{
        private $fname;
        private $lname;
        private $mi;

        

        function personInfo($lname){
            $this->Lname = $lname;
            echo "Hi! my last name is {$this->Lname}";
        }
    }

?>