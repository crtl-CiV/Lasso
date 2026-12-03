<?php
require_once __DIR__ . '/../Decorators/TransactionDecorator.php';

class TaxDecorator extends TransactionDecorator {
    private float $taxRate;
    
    public function __construct(Transaction $transaction, float $taxRate) {
        parent::__construct($transaction);
        $this->taxRate = $taxRate;
    }
    
    public function getDescription(): string {
        return parent::getDescription() . " (plus " . ($this->taxRate * 100) . "% tax)";
    }
    
    public function getTotal(): float {
        return $this->transaction->getTotal() * (1 + $this->taxRate);
    }
}