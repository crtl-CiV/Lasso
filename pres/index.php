<?php

interface PaymentProcessor {
    public function process(float $amount): float;
}

class BasicPayment implements PaymentProcessor {
    public function process(float $amount): float {
        echo "Base Payment: $amount\n";
        return $amount;
    }
}

abstract class PaymentDecorator implements PaymentProcessor {
    protected PaymentProcessor $processor;

    public function __construct(PaymentProcessor $processor) {
        $this->processor = $processor;
    }
}

class Tax extends PaymentDecorator {
    public function process(float $amount): float {
        $amount = $this->processor->process($amount);
        $tax = $amount * 0.1;
        $amount += $tax;
        echo "Tax (10%): +$tax\n";
        return $amount;
    }
}

class Discount extends PaymentDecorator {
    public function process(float $amount): float {
        $amount = $this->processor->process($amount);
        $discount = 5;
        $amount -= $discount;
        echo "Discount: -$discount\n";
        return $amount;
    }
}

// --- Usage ---
$payment = new BasicPayment();
$payment = new Tax($payment);
$payment = new Discount($payment);

echo "\n--- Final Calculation ---\n";
$final = $payment->process(100);
echo "Final Amount: $final\n";

?>