<?php

abstract class PaymentDecorator implements PaymentProcessor {
    protected PaymentProcessor $processor;

    public function __construct(PaymentProcessor $processor) {
        $this->processor = $processor;
    }
}