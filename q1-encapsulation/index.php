<?php
declare(strict_types=1);
// Name: Erica | Student ID: 22475184 | Question 1 Test

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22475184', '  Erica Atiemo  ');
echo "Added DCIT 201: " . ($record->addScore('DCIT 201', 85) ? 'true' : 'false') . PHP_EOL;
echo "Added DCIT 203: " . ($record->addScore('DCIT 203', 72.5) ? 'true' : 'false') . PHP_EOL;
echo "Reject >100: " . ($record->addScore('DCIT 205', 105) ? 'true' : 'false') . PHP_EOL;
echo "Reject duplicate: " . ($record->addScore('DCIT 201', 90) ? 'true' : 'false') . PHP_EOL;
echo "Reject bad code: " . ($record->addScore('dcit201', 80) ? 'true' : 'false') . PHP_EOL;

echo "Name: " . $record->getName() . " | Courses: " . $record->getCourseCount() . " | Avg: " . $record->getAverage() . PHP_EOL;
echo "DCIT 201 Grade: " . $record->getGrade('DCIT 201') . " | Missing Grade: " . $record->getGrade('STAT 112') . PHP_EOL;

try {
    $record->setName('   ');
} catch (Throwable $e) {
    echo "Empty name caught: " . $e->getMessage() . PHP_EOL;
}

try {
    /** @phpstan-ignore-next-line */
    var_dump($record->scores);
} catch (Throwable $e) {
    echo "Private \$scores caught: " . $e->getMessage() . PHP_EOL;
}

try {
    /** @phpstan-ignore-next-line */
    $record->studentId = '99999999';
} catch (Throwable $e) {
    echo "Readonly \$studentId caught: " . $e->getMessage() . PHP_EOL;
}