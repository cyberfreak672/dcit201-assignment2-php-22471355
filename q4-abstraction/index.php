<?php
declare(strict_types=1);

// Name: Keith Annang Gogoh
// Student ID: 22471355
// Question 4: Abstraction

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {
    $directory = __DIR__ . '/output';

    if (!is_dir($directory)) {
        mkdir($directory, 0777, true);
    }

    $path = $directory . '/' . $basename
        . '.' . $e->getFileExtension();

    if (file_put_contents($path, $e->export($rows)) === false) {
        throw new RuntimeException("Unable to save report");
    }

    return $path;
}

$rows = [
    [
        "Student ID" => "22471355",
        "Name" => "Keith Annang Gogoh",
        "Score" => 85
    ],
    [
        "Student ID" => "22471356",
        "Name" => "Ama Mensah",
        "Score" => 78
    ],
    [
        "Student ID" => "22471357",
        "Name" => "Kwame Asare",
        "Score" => 92
    ]
];

$title = "Student Scores Report";
$date = "2026-12-28";

$csv = new CsvExporter($title, $date);
$markdown = new MarkdownExporter($title, $date);

echo "STUDENT REPORT EXPORT SYSTEM" . PHP_EOL;
echo "----------------------------" . PHP_EOL;

echo PHP_EOL . "CSV REPORT" . PHP_EOL;
echo $csv->export($rows) . PHP_EOL;

echo PHP_EOL . "MARKDOWN REPORT" . PHP_EOL;
echo $markdown->export($rows) . PHP_EOL;

echo PHP_EOL . "SAVING REPORTS" . PHP_EOL;

echo "CSV saved to: "
    . saveReport($csv, $rows, "student_scores")
    . PHP_EOL;

echo "Markdown saved to: "
    . saveReport($markdown, $rows, "student_scores")
    . PHP_EOL;

echo PHP_EOL . "ABSTRACTION TEST" . PHP_EOL;

try {
    $report = new ReportExporter($title, $date);
} catch (Error $e) {
    echo "Error caught: " . $e->getMessage() . PHP_EOL;
}