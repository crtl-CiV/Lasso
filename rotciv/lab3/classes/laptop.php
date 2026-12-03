<?php

Class Laptop {

    public $name = "Lenovo";
    private $color = "Pink";
    protected $price = "$45000";

    private function show_everything() {
        echo "<p> My laptop is {$this->name}</p>";
        echo "<p> It is color {$this->color}</p>";
        echo "<p> I bought this for {$this->price}, kinda cheap. 😂 </p>";
    
    }

    function show_private() {
        $this ->show_everything();
    }
}
?>