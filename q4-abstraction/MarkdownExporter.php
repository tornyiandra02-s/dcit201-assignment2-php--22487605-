<?php
declare(strict_types=1);
// Name: Sandra Tornyi | ID:22487605 | Question: Q4 (Abstraction)

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $heading = '# ' . $this->title;
        $headerRow = '| ' . implode(' | ', $columns) . ' |';
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';
        return $heading . PHP_EOL . PHP_EOL . $headerRow . PHP_EOL . $separator;
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_map(static fn($v): string => (string) $v, array_values($row))) . ' |';
    }
}
