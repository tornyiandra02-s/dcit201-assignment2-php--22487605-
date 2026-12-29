<?php
declare(strict_types=1);
// Name: Sandra Tornyi | ID:22487605 | Question: Q3 (Polymorphism)

require_once __DIR__ . '/PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}
