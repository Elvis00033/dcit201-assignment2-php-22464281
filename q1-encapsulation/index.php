<?php
declare(strict_types=1);

// Osei Elvis Owusu, 22464281, Question 1

final class StudentRecord
{
    private string $name = "";
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        string $name
    ) {
        if (!preg_match('/^\d{8}$/', $studentId)) {
            throw new InvalidArgumentException("Student ID must be exactly 8 digits.");
        }
        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $trimmedName = trim($name);
        if ($trimmedName === "") {
            throw new InvalidArgumentException("Name cannot be empty.");
        }
        $this->name = $trimmedName;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} [0-9]{3}$/', $courseCode)) {
            return false;
        }
        if ($score < 0 || $score > 100) {
            return false;
        }
        if (array_key_exists($courseCode, $this->scores)) {
            return false;
        }

        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if ($this->scores === []) {
            return 0.0;
        }
        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        if (!array_key_exists($courseCode, $this->scores)) {
            return "N/A";
        }

        $score = $this->scores[$courseCode];
        return match (true) {
            $score >= 80 && $score <= 100 => "A",
            $score >= 75 && $score <= 79 => "B+",
            $score >= 70 && $score <= 74 => "B",
            $score >= 65 && $score <= 69 => "C+",
            $score >= 60 && $score <= 64 => "C",
            $score >= 55 && $score <= 59 => "D+",
            $score >= 50 && $score <= 54 => "D",
            $score >= 45 && $score <= 49 => "E",
            $score >= 0 && $score <= 44 => "F",
            default => "N/A",
        };
    }
}

try {
    $record = new StudentRecord("22464281", "  Osei Elvis Owusu  ");
    echo "Name: {$record->getName()}\n";
    echo "Student ID: {$record->studentId}\n";

    echo "DCIT 201 added: " . ($record->addScore("DCIT 201", 82.5) ? "yes" : "no") . "\n";
    echo "DCIT 202 added: " . ($record->addScore("DCIT 202", 68.0) ? "yes" : "no") . "\n";
    echo "Above 100 rejected: " . ($record->addScore("DCIT 203", 101.0) ? "added" : "yes") . "\n";
    echo "Duplicate rejected: " . ($record->addScore("DCIT 201", 90.0) ? "added" : "yes") . "\n";
    echo "Bad course code rejected: " . ($record->addScore("dcit 204", 75.0) ? "added" : "yes") . "\n";

    echo "Course count: {$record->getCourseCount()}\n";
    echo "Average: " . number_format($record->getAverage(), 2) . "\n";
    echo "DCIT 201 grade: {$record->getGrade('DCIT 201')}\n";
    echo "DCIT 202 grade: {$record->getGrade('DCIT 202')}\n";
    echo "Missing course grade: {$record->getGrade('DCIT 999')}\n";

    try {
        $record->setName("   ");
    } catch (InvalidArgumentException $error) {
        echo "Empty name rejected: {$error->getMessage()}\n";
    }

    try {
        echo $record->scores;
    } catch (Error $error) {
        echo "Private scores rejected: " . $error->getMessage() . "\n";
    }

    try {
        $record->studentId = "99999999";
    } catch (Error $error) {
        echo "Student ID change rejected: " . $error->getMessage() . "\n";
    }

    try {
        new StudentRecord("123", "Test Student");
    } catch (InvalidArgumentException $error) {
        echo "Invalid student ID rejected: {$error->getMessage()}\n";
    }
} catch (InvalidArgumentException $error) {
    echo "Record creation rejected: {$error->getMessage()}\n";
}
