<?php
// Name: Anastasia Akwaako Sakyi | Student ID: 22482932 | Question 2
declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2026-11-30');
$kettle = new ElectronicItem('Electric Kettle', 180, 'EL-001', 12);
$phone = new SmartPhone('Tecno Spark', 1500, 'PH-001', 12, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

$today = '2026-12-28';
foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . ' expired on ' . $today . '? ' . ($food->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;
}

$phone->applyDiscount(10);
echo 'After 10% discount: ' . $phone->getSummary() . PHP_EOL;
echo 'New price: ' . $phone->getPrice() . PHP_EOL;

echo 'Phone instanceof Product: ' . ($phone instanceof Product ? 'Yes' : 'No') . PHP_EOL;
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . PHP_EOL;
echo 'Parent of ElectronicItem: ' . get_parent_class(ElectronicItem::class) . PHP_EOL;
