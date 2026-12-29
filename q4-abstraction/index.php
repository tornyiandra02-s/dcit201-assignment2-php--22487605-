<?php
declare(strict_types=1);
// Name: Sandra Tornyi | ID:22487605 | Question: Q4 (Abstraction)

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['student' => 'Ama Mensah', 'id' => '10987654', 'score' => 88],
    ['student' => 'Kwame Boateng', 'id' => '10987655', 'score' => 76],
    ['student' => 'Esi Appiah', 'id' => '10987656', 'score' => 92],
];

$csv = new CsvExporter('DCIT 201 Lab 1', '2026-12-26');
$md = new MarkdownExporter('DCIT 201 Lab 1', '2026-12-26');

echo "--- CSV ---" . PHP_EOL . $csv->export($rows) . PHP_EOL;
echo "--- Markdown ---" . PHP_EOL . $md->export($rows) . PHP_EOL;

echo "Saved CSV: " . saveReport($csv, $rows, 'lab1') . PHP_EOL;
echo "Saved MD: " . saveReport($md, $rows, 'lab1') . PHP_EOL;

try {
    // @phpstan-ignore-next-line
    new ReportExporter('Test', '2026-12-26');
} catch (Error $e) {
    echo "Caught abstract instantiation: " . $e->getMessage() . PHP_EOL;
}
