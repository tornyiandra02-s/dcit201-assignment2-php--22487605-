<?php
declare(strict_types=1);
// Name: Sandra Tornyi | ID:22487605 | Question: Q4 (Abstraction)

trait Timestampable

{
    public function stamp(string $date): string
    {
        return 'Generated on '. $date;
    }
}
