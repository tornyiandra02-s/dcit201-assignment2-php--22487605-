<?php
declare(strict_types=1);
// Name: Sandra Tornyi | ID:22487605 | Question: Q4 (Abstraction)

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $dir = __DIR__ . '/output';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $path = $dir . '/' . $basename . '.' . $e->getFileExtension();
    file_put_contents($path, $e->export($rows) . PHP_EOL);

    return 'output/' . $basename . '.' . $e->getFileExtension();
}
