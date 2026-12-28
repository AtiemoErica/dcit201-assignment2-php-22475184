<?php
declare(strict_types=1);
// Name: Erica | Student ID: 22475184 | Question 3 Test

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111222233334444'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200.0;
$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . PHP_EOL;
    $totalFees += $method->getFee($amount);
}

echo sprintf('Total Fees: GHS %.2f', $totalFees) . PHP_EOL;

try {
    new MobileMoney(Network::Telecel, '12345');
} catch (Throwable $e) {
    echo 'Invalid MoMo rejected: ' . $e->getMessage() . PHP_EOL;
}