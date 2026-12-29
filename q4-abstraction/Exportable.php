<?php
declare(strict_types=1);
// Name: Sandra Tornyi | ID:22487605 | Question: Q4 (Abstraction)

interface Exportable
{
    /** @param array<int, array<string, scalar>> $rows */
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
