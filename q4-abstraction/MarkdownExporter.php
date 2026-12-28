<?php
declare(strict_types=1);

// Name: Keith Annang Gogoh
// Student ID: 22471355
// Question 4: Abstraction

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $heading = "# " . $this->title;

        $header = "| " . implode(" | ", $columns) . " |";

        $separator = "| "
            . implode(" | ", array_fill(0, count($columns), "---"))
            . " |";

        return $heading . PHP_EOL . PHP_EOL
            . $header . PHP_EOL . $separator;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}