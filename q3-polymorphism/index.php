<?php
declare(strict_types=1);

// Name: Keith Annang Gogoh
// Student ID: 22471355
// Question 3: Polymorphism

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f",
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}

echo "CHECKOUT PAYMENT SYSTEM" . PHP_EOL;
echo "-----------------------" . PHP_EOL;

$methods = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("4111111111111111"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$amount = 200.00;
$totalFees = 0.0;

echo PHP_EOL . "PAYMENT METHODS" . PHP_EOL;

foreach ($methods as $method) {
    echo checkout($method, $amount) . PHP_EOL;
    $totalFees += $method->getFee($amount);
}

echo PHP_EOL;
echo "Total fees: GHS " . number_format($totalFees, 2) . PHP_EOL;

echo PHP_EOL . "INVALID MOBILE MONEY TESTS" . PHP_EOL;

try {
    $invalid = new MobileMoney(Network::MTN, "12345");
} catch (InvalidArgumentException $e) {
    echo "Exception caught: " . $e->getMessage() . PHP_EOL;
}

try {
    $invalid = new MobileMoney(Network::Telecel, "1234567890");
} catch (InvalidArgumentException $e) {
    echo "Exception caught: " . $e->getMessage() . PHP_EOL;
}

echo PHP_EOL . "ADDITIONAL NETWORK TESTS" . PHP_EOL;

echo checkout(
    new MobileMoney(Network::Telecel, "0201234567"),
    $amount
) . PHP_EOL;

echo checkout(
    new MobileMoney(Network::AirtelTigo, "0271234567"),
    $amount
) . PHP_EOL;
