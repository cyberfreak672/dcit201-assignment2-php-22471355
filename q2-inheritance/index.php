<?php
declare(strict_types=1);

// Name: Keith Annang Gogoh
// Student ID: 22471355
// Question 2: Inheritance

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

echo "CAMPUS SHOP PRODUCTS" . PHP_EOL;
echo "--------------------" . PHP_EOL;

$food1 = new FoodItem(
    "Jasmine Rice 5kg", 120, "FD-001", "2027-06-30"
);

$food2 = new FoodItem(
    "Fresh Milk", 25, "FD-002", "2026-12-20"
);

$electronic = new ElectronicItem(
    "Wireless Headphones", 350, "EL-001", 12
);

$phone = new SmartPhone(
    "Samsung Galaxy A17", 2500, "SP-001", 24, 128
);

echo PHP_EOL . "PRODUCT SUMMARIES" . PHP_EOL;

echo $food1->getSummary() . PHP_EOL;
echo $food2->getSummary() . PHP_EOL;
echo $electronic->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

echo PHP_EOL . "EXPIRY TESTS" . PHP_EOL;

$today = "2026-12-28";

echo "Date: " . $today . PHP_EOL;

echo "Rice expired: "
    . ($food1->isExpired($today) ? "Yes" : "No") . PHP_EOL;

echo "Milk expired: "
    . ($food2->isExpired($today) ? "Yes" : "No") . PHP_EOL;

echo PHP_EOL . "DISCOUNT TEST" . PHP_EOL;

echo "Original price: GHS "
    . number_format($phone->getPrice(), 2) . PHP_EOL;

$phone->applyDiscount(10);

echo "After 10% discount:" . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

echo "Discounted price: GHS "
    . number_format($phone->getPrice(), 2) . PHP_EOL;

echo PHP_EOL . "INHERITANCE TESTS" . PHP_EOL;

echo "SmartPhone is a Product: "
    . ($phone instanceof Product ? "true" : "false") . PHP_EOL;

echo "SmartPhone is an ElectronicItem: "
    . ($phone instanceof ElectronicItem ? "true" : "false") . PHP_EOL;

echo "Parent of SmartPhone: "
    . get_parent_class($phone) . PHP_EOL;

echo "Parent of ElectronicItem: "
    . get_parent_class(ElectronicItem::class) . PHP_EOL;

echo "Phone SKU: " . $phone->getSku() . PHP_EOL;

echo PHP_EOL . "INVALID DISCOUNT TEST" . PHP_EOL;

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo "Exception caught: " . $e->getMessage() . PHP_EOL;
}
