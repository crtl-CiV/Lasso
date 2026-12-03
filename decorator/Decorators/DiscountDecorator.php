<?php
require_once __DIR__ . '/../Decorators/TransactionDecorator.php';

class DiscountDecorator extends TransactionDecorator {
    private float $discountRate;
    
    public function __construct(Transaction $transaction, float $discountRate) {
        parent::__construct($transaction);
        $this->discountRate = $discountRate;
    }
    
    public function getDescription(): string {
        return parent::getDescription() . " (minus " . ($this->discountRate * 100) . "% discount)";
    }
    
    public function getTotal(): float {
        return $this->transaction->getTotal() * (1 - $this->discountRate);
    }
}