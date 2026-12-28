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
        return 'Generated on ' . $date;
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

    protected function formatFooter(int $count): string
    {
        return 'Records: ' . $count . ' | ' . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        if ($rows === []) {
            return $this->formatFooter(0);
        }

        $columns = array_keys($rows[0]);
        $header = $this->formatHeader($columns);
        $rowLines = [];
        foreach ($rows as $row) {
            $rowLines[] = $this->formatRow($row);
        }

        return implode(PHP_EOL, array_merge([$header], $rowLines, [$this->formatFooter(count($rows))]));
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', array_map([$this, 'escapeCsv'], $columns));
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map([$this, 'escapeCsv'], array_values($row)));
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }

    private function escapeCsv(mixed $value): string
    {
        $text = (string) $value;
        return '"' . str_replace('"', '""', $text) . '"';
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = '| ' . implode(' | ', $columns) . ' |';
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';
        return '# ' . $this->title . PHP_EOL . $header . PHP_EOL . $separator;
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_map(static fn(mixed $value): string => (string) $value, array_values($row))) . ' |';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}

function saveReport(Exportable $exporter, array $rows, string $basename): string
{
    $outputDirectory = __DIR__ . DIRECTORY_SEPARATOR . 'output';
    if (!is_dir($outputDirectory)) {
        mkdir($outputDirectory, 0777, true);
    }

    $path = $outputDirectory . DIRECTORY_SEPARATOR . $basename . '.' . $exporter->getFileExtension();
    file_put_contents($path, $exporter->export($rows));
    return $path;
}

$rows = [
    ['Student ID' => '22464281', 'Name' => 'Osei Elvis Owusu', 'Score' => 82.5],
    ['Student ID' => '22464282', 'Name' => 'Ama Mensah', 'Score' => 74.0],
    ['Student ID' => '22464283', 'Name' => 'Kofi Asare', 'Score' => 91.0],
];

$csv = new CsvExporter('Lab Scores', '2026-12-28');
$markdown = new MarkdownExporter('Lab Scores', '2026-12-28');

echo "CSV Export:\n" . $csv->export($rows) . PHP_EOL . PHP_EOL;
echo "Markdown Export:\n" . $markdown->export($rows) . PHP_EOL . PHP_EOL;

echo 'Saved CSV: ' . saveReport($csv, $rows, 'lab-scores') . PHP_EOL;
echo 'Saved Markdown: ' . saveReport($markdown, $rows, 'lab-scores') . PHP_EOL;

try {
    new ReportExporter('Test', '2026-12-28');
} catch (Error $exception) {
    echo 'ReportExporter cannot be instantiated: ' . $exception->getMessage() . PHP_EOL;
}
