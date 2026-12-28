<?php
declare(strict_types=1);
// Name: Sandra Tornyi | ID:22487605 | Question: Q3 (Polymorphism)

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    private string $last4;

    public function __construct(string $cardNumber)
    {
        $digits = preg_replace('/\D/', '', $cardNumber) ?? '';
        $this->last4 = substr($digits, -4);
    }

    public function getName(): string
    {
        return 'Card ending in ' . $this->last4;
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2);
    }
}