<?php
declare(strict_types=1);

// Name: Shadrack Kintoh | Student ID: 22489871 | Question: 4

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    abstract protected function formatFooter(int $count): string;

    final public function export(array $rows): string
    {
        if (empty($rows)) {
            $columns = [];
        } else {
            $columns = array_keys($rows[0]);
        }

        $output = $this->formatHeader($columns);

        foreach ($rows as $row) {
            $output .= $this->formatRow($row);
        }

        $output .= $this->formatFooter(count($rows));

        return $output;
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns) . PHP_EOL;
    }

    protected function formatRow(array $row): string
    {
        return implode(",", array_map("strval", $row)) . PHP_EOL;
    }

    protected function formatFooter(int $count): string
    {
        return "Total Records: " . $count . PHP_EOL
            . $this->stamp($this->date) . PHP_EOL;
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $output = "# " . $this->title . PHP_EOL . PHP_EOL;
        $output .= "| " . implode(" | ", $columns) . " |" . PHP_EOL;
        $output .= "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |" . PHP_EOL;

        return $output;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", array_map("strval", $row)) . " |" . PHP_EOL;
    }

    protected function formatFooter(int $count): string
    {
        return PHP_EOL . "**Total Records:** " . $count . PHP_EOL
            . $this->stamp($this->date) . PHP_EOL;
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}

function saveReport(
    Exportable $exporter,
    array $rows,
    string $basename
): string {
    $outputDirectory = __DIR__ . "/output";

    if (!is_dir($outputDirectory)) {
        mkdir($outputDirectory, 0777, true);
    }

    $filePath = $outputDirectory . "/" . $basename . "." .
        $exporter->getFileExtension();

    file_put_contents($filePath, $exporter->export($rows));

    return $filePath;
}

// Test records
$students = [
    ["StudentID" => "12345678", "Name" => "Ama", "Score" => 85],
    ["StudentID" => "23456789", "Name" => "Kojo", "Score" => 72],
    ["StudentID" => "34567890", "Name" => "Akosua", "Score" => 90]
];

$csv = new CsvExporter("Student Report", "2026-12-28");
$markdown = new MarkdownExporter("Student Report", "2026-12-28");

echo "CSV REPORT\n";
echo $csv->export($students);

echo "\nMARKDOWN REPORT\n";
echo $markdown->export($students);

echo "\nSAVED FILES\n";
echo saveReport($csv, $students, "student_report") . PHP_EOL;
echo saveReport($markdown, $students, "student_report") . PHP_EOL;

// Testing that an abstract class cannot be instantiated
echo "\nABSTRACT CLASS TEST\n";

try {
    $report = new ReportExporter("Test", "2026-12-28");
} catch (Error $error) {
    echo "Error: " . $error->getMessage() . PHP_EOL;
}
