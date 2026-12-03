<?php
require_once __DIR__ . '/../Decorators/TransactionDecorator.php';

class PromoCodeDecorator extends TransactionDecorator {
    private string $promoCode;
    private float $promoDiscount;
    
    public function __construct(Transaction $transaction, string $promoCode, float $promoDiscount) {
        parent::__construct($transaction);
        $this->promoCode = $promoCode;
        $this->promoDiscount = $promoDiscount;
    }
    
    public function getDescription(): string {
        return parent::getDescription() . " (promo code '{$this->promoCode}' applied)";
    }
    
    public function getTotal(): float {
        return $this->transaction->getTotal() - $this->promoDiscount;
    }
}