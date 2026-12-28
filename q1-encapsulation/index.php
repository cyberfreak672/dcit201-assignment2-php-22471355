<?php
declare(strict_types=1);

// Name: Keith Annang Gogoh
// Student ID: 22471355
// Question 1: Encapsulation

require_once __DIR__ . '/StudentRecord.php';

function showResult(string $label, bool $result): void
{
    echo $label . ": " . ($result ? "true" : "false") . PHP_EOL;
}

echo "STUDENT ACADEMIC RECORD" . PHP_EOL;
echo "-----------------------" . PHP_EOL;

$student = new StudentRecord("22471355", "Keith Annang Gogoh");

echo "Student ID: " . $student->studentId . PHP_EOL;
echo "Student Name: " . $student->getName() . PHP_EOL;
echo "Average before adding scores: " . $student->getAverage() . PHP_EOL;

echo PHP_EOL . "ADDING SCORES" . PHP_EOL;

showResult("Add DCIT 201", $student->addScore("DCIT 201", 85));
showResult("Add DCIT 203", $student->addScore("DCIT 203", 76));
showResult("Add DCIT 207", $student->addScore("DCIT 207", 68));
showResult("Add DCIT 211", $student->addScore("DCIT 211", 72));

echo PHP_EOL . "INVALID SCORE TESTS" . PHP_EOL;

showResult("Score above 100", $student->addScore("DCIT 209", 105));
showResult("Negative score", $student->addScore("DCIT 209", -5));
showResult("Duplicate course", $student->addScore("DCIT 201", 90));
showResult("Invalid course code", $student->addScore("dcit201", 80));

echo PHP_EOL . "ACADEMIC RESULTS" . PHP_EOL;

echo "Course count: " . $student->getCourseCount() . PHP_EOL;
echo "Average score: " . number_format($student->getAverage(), 2) . PHP_EOL;

$courses = ["DCIT 201", "DCIT 203", "DCIT 207", "DCIT 211"];

foreach ($courses as $course) {
    echo $course . " | Score: " . $student->getScore($course)
        . " | Grade: " . $student->getGrade($course) . PHP_EOL;
}

echo "Unknown course grade: " . $student->getGrade("DCIT 999") . PHP_EOL;

echo PHP_EOL . "NAME VALIDATION" . PHP_EOL;

$student->setName("  Keith Annang Gogoh  ");
echo "Trimmed name: [" . $student->getName() . "]" . PHP_EOL;

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Exception caught: " . $e->getMessage() . PHP_EOL;
}

echo PHP_EOL . "ENCAPSULATION TESTS" . PHP_EOL;

try {
    print_r($student->scores);
} catch (Error $e) {
    echo "Error caught: " . $e->getMessage() . PHP_EOL;
}

try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Error caught: " . $e->getMessage() . PHP_EOL;
}

try {
    $invalidStudent = new StudentRecord("12345", "Test Student");
} catch (InvalidArgumentException $e) {
    echo "Exception caught: " . $e->getMessage() . PHP_EOL;
}

echo PHP_EOL . "FINAL RECORD" . PHP_EOL;
echo "Student ID: " . $student->studentId . PHP_EOL;
echo "Student Name: " . $student->getName() . PHP_EOL;
echo "Course count: " . $student->getCourseCount() . PHP_EOL;
echo "Average: " . number_format($student->getAverage(), 2) . PHP_EOL;
