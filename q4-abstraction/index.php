<?php
declare(strict_types=1);
// Name: Erica | Student ID: 22475184 | Question 4 Test

require_once __DIR__ . '/ReportExporter.php';

$rows = [
    ['Student' => 'Ama', 'Score' => 88],
    ['Student' => 'Kofi', 'Score' => 76],
    ['Student' => 'Efua', 'Score' => 92],
];

$csv = new CsvExporter('Lab 1 Scores', '2026-12-28');
$md = new MarkdownExporter('Lab 1 Scores', '2026-12-28');

echo $csv->export($rows) . PHP_EOL . PHP_EOL;
echo $md->export($rows) . PHP_EOL . PHP_EOL;

echo "Saved CSV: " . saveReport($csv, $rows, 'lab1-scores') . PHP_EOL;
echo "Saved MD: " . saveReport($md, $rows, 'lab1-scores') . PHP_EOL;

try {
    new class('Test', '2026-12-28') extends ReportExporter {
        public function getFileExtension(): string { return 'txt'; }
        protected function formatHeader(array $columns): string { return ''; }
        protected function formatRow(array $row): string { return ''; }
    };
    $ref = new ReflectionClass(ReportExporter::class);
    if ($ref->isAbstract()) {
        throw new Error('Cannot instantiate abstract class ReportExporter');
    }
} catch (Throwable $e) {
    echo "Abstract check: " . $e->getMessage() . PHP_EOL;
}