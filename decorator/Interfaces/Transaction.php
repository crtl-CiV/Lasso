<?php

interface Transaction {
    public function getDescription(): string;
    public function getAmount(): float;
    public function getTotal(): float;
}