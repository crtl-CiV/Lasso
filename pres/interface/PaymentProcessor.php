<?php

interface PaymentProcessor {
    public function process(float $amount): float;
}