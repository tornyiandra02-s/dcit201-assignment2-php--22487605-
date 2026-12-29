<?php
declare(strict_types=1);
// Name: Sandra Tornyi | ID:22487605 | Question: Q3 (Polymorphism)

interface PaymentMethod

{
    public function getName(): string;

    public function getFee(float $amount): float;
}
