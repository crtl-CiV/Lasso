<?php
require_once __DIR__ . '/../Decorators/TransactionDecorator.php';

class FeeDecorator extends TransactionDecorator {
    private float $fixedFee;
    
    public function __construct(Transaction $transaction, float $fixedFee) {
        parent::__construct($transaction);
        $this->fixedFee = $fixedFee;
    }
    
    public function getDescription(): string {
        return parent::getDescription() . " (plus $" . number_format($this->fixedFee, 2) . " fee)";
    }
    
    public function getTotal(): float {
        return $this->transaction->getTotal() + $this->fixedFee;
    }
}