<?php
declare(strict_types=1);

require_once "StudentRecord.php";

echo "QUESTION 1: ENCAPSULATION\n";
echo "==========================\n";

try {
    $student = new StudentRecord("22489871", "Shadrack Kintoh");

    echo "Student ID: " . $student->studentId . "\n";
    echo "Student Name: " . $student->getName() . "\n\n";

    $student->addScore("DCIT 201", 85);
    $student->addScore("MATH 122", 76);
    $student->addScore("STAT 112", 68);

    echo "DCIT 201 Score: " . $student->getScore("DCIT 201") . "\n";
    echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . "\n";
    echo "Total Courses: " . $student->getCourseCount() . "\n";
    echo "Average Score: " . $student->getAverage() . "\n\n";

    echo "Testing invalid score: ";
    var_export($student->addScore("DCIT 103", 120));
    echo "\n";

    echo "Testing duplicate course: ";
    var_export($student->addScore("DCIT 201", 90));
    echo "\n";

    echo "Testing malformed course code: ";
    var_export($student->addScore("dcit201", 70));
    echo "\n";

    echo "Testing missing course grade: ";
    echo $student->getGrade("TESS 101") . "\n";

    echo "\nTesting empty name:\n";
    try {
        $student->setName("   ");
    } catch (InvalidArgumentException $e) {
        echo $e->getMessage() . "\n";
    }

} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
