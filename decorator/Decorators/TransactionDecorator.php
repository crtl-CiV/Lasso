<?php
require_once __DIR__ . '/../Interfaces/Transaction.php';

abstract class TransactionDecorator implements Transaction {
    protected Transaction $transaction;
    
    public function __construct(Transaction $transaction) {
        $this->transaction = $transaction;
    }
    
    public function getDescription(): string {
        return $this->transaction->getDescription();
    }
    
    public function getAmount(): float {
        return $this->transaction->getAmount();
    }
    
    abstract public function getTotal(): float;
}