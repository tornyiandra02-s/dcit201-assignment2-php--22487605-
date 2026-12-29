<?php
declare(strict_types=1);
// Name: Sandra Tornyi | ID:22487605 | Question: Q4 (Abstraction)

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map(
            static fn($v): string => '"' . str_replace('"', '""', (string) $v) . '"',
            array_values($row)
        ));
    }
}
