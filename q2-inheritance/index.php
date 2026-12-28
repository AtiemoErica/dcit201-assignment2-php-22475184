<?php
declare(strict_types=1);
// Name: Erica | Student ID: 22475184 | Question 2 Test

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$expiredMilk = new FoodItem('Fresh Milk', 25.0, 'FD-002', '2026-12-01');
$rice = new FoodItem('Jasmine Rice 5kg', 120.0, 'FD-001', '2027-06-30');
$router = new ElectronicItem('Campus Router', 350.0, 'EL-010', 12);
$phone = new SmartPhone('Pixel 9', 4500.0, 'SP-001', 24, 256);

$today = '2026-12-28';
echo $expiredMilk->getFoodSummary() . ' | Expired: ' . ($expiredMilk->isExpired($today) ? 'yes' : 'no') . PHP_EOL;
echo $rice->getFoodSummary() . ' | Expired: ' . ($rice->isExpired($today) ? 'yes' : 'no') . PHP_EOL;
echo $router->getElectronicSummary() . PHP_EOL;
echo $phone->getPhoneSummary() . PHP_EOL;

$phone->applyDiscount(10);
echo "After 10% discount: " . $phone->getPhoneSummary() . PHP_EOL;

echo "instanceof Product: " . ($phone instanceof Product ? 'yes' : 'no') . PHP_EOL;
echo "get_parent_class(SmartPhone): " . get_parent_class($phone) . PHP_EOL;
echo "get_parent_class(ElectronicItem): " . get_parent_class(ElectronicItem::class) . PHP_EOL;