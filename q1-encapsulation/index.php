<?php
declare(strict_types=1);
// Name: Sandra Tornyi | ID:22487605 | Question: Q1 (Encapsulation)

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('10987654', 'Ama Mensah');

echo "Add DCIT 201 (84): " . ($record->addScore('DCIT 201', 84.0) ? 'true' : 'false') . PHP_EOL;
echo "Add DCIT 203 (72.5): " . ($record->addScore('DCIT 203', 72.5) ? 'true' : 'false') . PHP_EOL;
echo "Add MATH 223 (58): " . ($record->addScore('MATH 223', 58.0) ? 'true' : 'false') . PHP_EOL;

// Invalid cases
echo "Reject >100: " . ($record->addScore('STAT 221', 105.0) ? 'true' : 'false') . PHP_EOL;
echo "Reject duplicate: " . ($record->addScore('DCIT 201', 90.0) ? 'true' : 'false') . PHP_EOL;
echo "Reject bad code: " . ($record->addScore('dcit201', 80.0) ? 'true' : 'false') . PHP_EOL;

echo "Courses: " . $record->getCourseCount() . PHP_EOL;
echo "Average: " . number_format($record->getAverage(), 2) . PHP_EOL;
echo "Grade DCIT 201: " . $record->getGrade('DCIT 201') . PHP_EOL;
echo "Grade MATH 223: " . $record->getGrade('MATH 223') . PHP_EOL;
echo "Grade STAT 221: " . $record->getGrade('STAT 221') . PHP_EOL;

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Caught empty name: " . $e->getMessage() . PHP_EOL;
}

try {
    // @phpstan-ignore-next-line
    $scores = $record->scores;
} catch (Error $e) {
    echo "Caught private \$scores access: " . $e->getMessage() . PHP_EOL;
}

try {
    // @phpstan-ignore-next-line
    $record->studentId = '99999999';
} catch (Error $e) {
    echo "Caught readonly \$studentId mutation: " . $e->getMessage() . PHP_EOL;
}
