<?php
require_once __DIR__ . '/Interfaces/Transaction.php';
require_once __DIR__ . '/Components/BaseTransaction.php';
require_once __DIR__ . '/Decorators/TransactionDecorator.php';
require_once __DIR__ . '/Decorators/DiscountDecorator.php';
require_once __DIR__ . '/Decorators/PromoCodeDecorator.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = (float)$_POST['amount'];
    $promoCode = $_POST['promo_code'] ?? '';
    $applyDiscount = isset($_POST['apply_discount']);
    
    $transaction = new BaseTransaction("Product Purchase", $amount);
    
    if ($applyDiscount) {
        $transaction = new DiscountDecorator($transaction, 0.15);
    }
    
    if (!empty($promoCode)) {
        $transaction = new PromoCodeDecorator($transaction, $promoCode, 10.00);
    }
    
    $resultHtml = '<h2>Transaction Details:</h2>';
    $resultHtml .= '<p><b>Base Price:</b> $'.number_format($transaction->getAmount(), 2).'</p>';
    
    if ($applyDiscount) {
        $resultHtml .= '<p><b>Discount Applied:</b> 15%</p>';
    }
    
    if (!empty($promoCode)) {
        $resultHtml .= '<p><b>Promo Code Applied:</b> '.htmlspecialchars($promoCode).'</p>';
    }
    
    $resultHtml .= '<p><b>Final Total:</b> $'.number_format($transaction->getTotal(), 2).'</p>';
}
?>

<!DOCTYPE html>
<html>
<head>
    <title> Transaction System</title>
</head>
<body>
    <h1>Transaction</h1>
    
    <form method="post">
        <p>
            <b>Product Amount ($):</b><br>
            <input type="number" name="amount" step="0.01" min="0" required>
        </p>
        
        <p>
            <input type="checkbox" name="apply_discount" value="1">
            <b>Apply 15% Discount</b>
        </p>
        
        <p>
            <b>Promo Code (optional):</b><br>
            <input type="text" name="promo_code">
        </p>
        
        <p>
            <input type="submit" value="Show Total">
        </p>
    </form>

    <?php if (isset($resultHtml)) { echo $resultHtml; } ?>
</body>
</html>