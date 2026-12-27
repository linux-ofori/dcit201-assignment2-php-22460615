
<?php

require_once "Product.php";

echo "===== PRODUCT INHERITANCE TEST =====" . PHP_EOL;

$food1 = new FoodItem(
    "Fresh Milk",
    35.00,
    "FD-001",
    "2026-12-20"
);

$food2 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-002",
    "2027-06-15"
);

$electronic = new ElectronicItem(
    "HP Laptop",
    4500.00,
    "EL-001",
    24
);

$phone = new SmartPhone(
    "Samsung Galaxy",
    6500.00,
    "EL-002",
    12,
    256
);

echo PHP_EOL . "PRODUCT SUMMARIES:" . PHP_EOL;

echo $food1->getSummary() . PHP_EOL;
echo $food2->getSummary() . PHP_EOL;
echo $electronic->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

echo PHP_EOL . "EXPIRY CHECKS:" . PHP_EOL;

echo "Fresh Milk expired? ";
var_dump($food1->isExpired("2026-12-27"));

echo "Jasmine Rice expired? ";
var_dump($food2->isExpired("2026-12-27"));

echo PHP_EOL . "SMARTPHONE AFTER DISCOUNT:" . PHP_EOL;

$phone->applyDiscount(10);

echo $phone->getSummary() . PHP_EOL;

echo PHP_EOL . "INHERITANCE CHECKS:" . PHP_EOL;

echo "Is SmartPhone an instance of Product? ";
var_dump($phone instanceof Product);

echo "Is SmartPhone an instance of ElectronicItem? ";
var_dump($phone instanceof ElectronicItem);

echo PHP_EOL . "PARENT CLASS CHECK:" . PHP_EOL;

echo "SmartPhone's direct parent class: "
    . get_parent_class($phone) . PHP_EOL;

echo "ElectronicItem's parent class: "
    . get_parent_class("ElectronicItem") . PHP_EOL;
