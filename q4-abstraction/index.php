<?php
declare(strict_types=1);

// Osei Elvis Owusu, 22464281, Question 4

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    protected string $title;
    protected string $date;

    public function __construct(string $title, string $date)
    {
        $this->title = $title;
        $this->date = $date;
    }

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    public function formatFooter(int $count): string
    {
        return "{$count} records | " . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        if ($rows === []) {
            return $this->formatFooter(0);
        }

        $columns = array_keys($rows[0]);
        $output = $this->formatHeader($columns);
        foreach ($rows as $row) {
            $output .= "\n" . $this->formatRow($row);
        }
        $output .= "\n" . $this->formatFooter(count($rows));
        return $output;
    }
}

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return "csv";
    }

    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(",", array_map(static fn ($value): string => (string) $value, array_values($row)));
    }
}

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return "md";
    }

    protected function formatHeader(array $columns): string
    {
        $header = "| " . implode(" | ", $columns) . " |";
        $separator = "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |";
        return "# {$this->title}\n{$header}\n{$separator}";
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", array_map(static fn ($value): string => (string) $value, array_values($row))) . " |";
    }

    public function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDirectory = __DIR__ . DIRECTORY_SEPARATOR . "output";
    if (!is_dir($outputDirectory)) {
        mkdir($outputDirectory, 0777, true);
    }

    $filePath = $outputDirectory . DIRECTORY_SEPARATOR
        . $basename . "." . $e->getFileExtension();
    file_put_contents($filePath, $e->export($rows));
    return $filePath;
}

$rows = [
    ["Student" => "Osei Elvis Owusu", "Course" => "DCIT 201", "Score" => 82.5, "Grade" => "A"],
    ["Student" => "Ama Mensah", "Course" => "DCIT 201", "Score" => 68.0, "Grade" => "C+"],
    ["Student" => "Kwame Boateng", "Course" => "DCIT 201", "Score" => 55.0, "Grade" => "D+"],
];

$csv = new CsvExporter("Lab Scores", "2026-12-27");
$markdown = new MarkdownExporter("Lab Scores", "2026-12-27");

$csvOutput = $csv->export($rows);
$markdownOutput = $markdown->export($rows);

echo "CSV export:\n{$csvOutput}\n\n";
echo "Markdown export:\n{$markdownOutput}\n\n";

echo "Saved CSV: " . saveReport($csv, $rows, "lab-scores") . "\n";
echo "Saved Markdown: " . saveReport($markdown, $rows, "lab-scores") . "\n";

try {
    new ReportExporter("Test", "2026-12-27");
} catch (Error $error) {
    echo "Abstract ReportExporter cannot be instantiated: {$error->getMessage()}\n";
}
