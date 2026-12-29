<?php
declare(strict_types=1);
// Name: Sandra Tornyi | ID:22487605 | Question: Q2 (Inheritance)

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-26';

$expiredFood = new FoodItem('Fresh Milk 1L', 28.0, 'FD-010', '2026-11-01');
$freshFood = new FoodItem('Jasmine Rice 5kg', 120.0, 'FD-001', '2027-08-15');
$laptop = new ElectronicItem('USB-C Hub', 210.0, 'EL-204', 12);
$phone = new SmartPhone('Pixel 9a', 4800.0, 'SP-901', 24, 256);

foreach ([$expiredFood, $freshFood, $laptop, $phone] as $item) {
    echo $item->getSummary() . PHP_EOL;
}

echo 'Milk expired? ' . ($expiredFood->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;
echo 'Rice expired? ' . ($freshFood->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;

$phone->applyDiscount(10.0);
echo 'After 10% discount: ' . $phone->getSummary() . PHP_EOL;

echo 'SmartPhone instanceof Product? ' . ($phone instanceof Product ? 'Yes' : 'No') . PHP_EOL;
echo 'SmartPhone parent class: ' . get_parent_class($phone) . PHP_EOL;
