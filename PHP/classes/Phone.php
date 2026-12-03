<?php 
    class Phone extends Person{
        public $brand;
        public $OS;
        private $password;
        private $storage;
        private $ram;
        private $processor;
        

        function phoneInfo($brand, $OS){
            echo "<p> $brand is the brand and $OS is the operating system</p>";
        }

        function getPass($password){
            $this->pass = $password;
            echo "<p> <br>The password is:{$this->pass} </p>";
        }

        function getSpecs($storage, $ram, $processor){
            $this->ROM = $storage;
            $this->RAM = $ram;
            $this->CPU = $processor;

            echo "<p> Specs:<br>ROM: {$this->ROM}</p>";
            echo "<p><br>RAM: {$this->RAM}</p>";
            echo "<p><br>CPU: {$this->CPU}</p>";
        }
}
?>
 