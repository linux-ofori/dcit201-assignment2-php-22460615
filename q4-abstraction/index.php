
<?php

require_once "CsvExporter.php";
require_once "MarkdownExporter.php";
require_once "saveReport.php";

$rows = [["Name" => "John Mensah", "Student ID" => "12345678", "Score" => 85],["Name" => "Mary Owusu", "Student ID" => "23456789", "Score" => 92],["Name" => "Peter Asare", "Student ID" => "34567890", "Score" => 78]
];

$csvExporter = new CsvExporter("Student Scores Report", "2026-12-27");

$markdownExporter = new MarkdownExporter("Student Scores Report", "2026-12-27");

echo "      CSV EXPORT      " . PHP_EOL;

echo $csvExporter->export($rows) . PHP_EOL;

echo PHP_EOL . "      MARKDOWN EXPORT      " . PHP_EOL;

echo $markdownExporter->export($rows) . PHP_EOL;

echo PHP_EOL . "      SAVING REPORTS      " . PHP_EOL;

$csvPath = saveReport($csvExporter, $rows, "student_scores");

$markdownPath = saveReport($markdownExporter, $rows, "student_scores");

echo "CSV file saved to: " . $csvPath . PHP_EOL;

echo "Markdown file saved to: " . $markdownPath . PHP_EOL;

echo PHP_EOL . "      ABSTRACT CLASS TEST      " . PHP_EOL;

try {
    $report = new ReportExporter("Test Report", "2026-12-27");
} catch (Error $e) {
    echo "Cannot instantiate ReportExporter: " . $e->getMessage() . PHP_EOL;
}
