<?php
require_once __DIR__ . '/../Interfaces/Transaction.php';

class BaseTransaction implements Transaction {
    private string $description;
    private float $amount;
    
    public function __construct(string $description, float $amount) {
        $this->description = $description;
        $this->amount = $amount;
    }
    
    public function getDescription(): string {
        return $this->description;
    }
    
    public function getAmount(): float {
        return $this->amount;
    }
    
    public function getTotal(): float {
        return $this->amount;
    }
}