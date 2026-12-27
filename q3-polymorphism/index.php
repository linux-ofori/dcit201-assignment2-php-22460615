<?php
declare(strict_types=1);

require_once "Network.php";
require_once "PaymentMethod.php";
require_once "MobileMoney.php";
require_once "CardPayment.php";
require_once "CashPayment.php";
require_once "BankTransfer.php";
require_once "Checkout.php";

$payments = [new MobileMoney(Network::MTN, "0241234567"),new CardPayment("1234567812345678"),new CashPayment(), new BankTransfer("GCB")];

$totalFees = 0.0;

echo "   PAYMENT CHECKOUT   " . PHP_EOL;

foreach ($payments as $payment) {
    echo checkout($payment, 200.00) . PHP_EOL;

    $totalFees += $payment->getFee(200.00);
}

echo PHP_EOL . "Total fees: GHS "
    . number_format($totalFees, 2) . PHP_EOL;

echo PHP_EOL . "  INVALID MOBILE MONEY TEST   " . PHP_EOL;

try {
    $invalidPayment = new MobileMoney(Network::MTN, "12345");

    echo "Payment created successfully." . PHP_EOL;

} catch (InvalidArgumentException $e) {
    echo "Invalid mobile money number rejected: "
        . $e->getMessage() . PHP_EOL;
}
