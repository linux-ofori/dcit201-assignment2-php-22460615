
<?php

require_once "StudentRecord.php";

$student = new StudentRecord("12345678", "John Mensah");

echo "   STUDENT RECORD TEST   " . PHP_EOL;

// Adding valid scores
echo PHP_EOL . "Adding valid scores:" . PHP_EOL;

var_dump($student->addScore("DCIT 201", 85.0));
var_dump($student->addScore("DCIT 203", 78.0));
var_dump($student->addScore("DCIT 205", 92.0));

// Testing invalid scores
echo PHP_EOL . "Testing rejected scores:" . PHP_EOL;


var_dump($student->addScore("DCIT 207", 105.0));


var_dump($student->addScore("DCIT 201", 90.0));


var_dump($student->addScore("dcit201", 80.0));


echo PHP_EOL .  "Student average:" . PHP_EOL;
echo "Average: " . number_format($student->getAverage(), 2) . PHP_EOL;

echo PHP_EOL . "Student grades:" . PHP_EOL;

echo "DCIT 201: " . $student->getGrade("DCIT 201") . PHP_EOL;
echo "DCIT 203: " . $student->getGrade("DCIT 203") . PHP_EOL;
echo "DCIT 205: " . $student->getGrade("DCIT 205") . PHP_EOL;
echo "DCIT 207: " . $student->getGrade("DCIT 207") . PHP_EOL;

// Testing empty name rejection
echo PHP_EOL . "Testing empty name:" . PHP_EOL;

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " . $e->getMessage() . PHP_EOL;
}

// Testing private scores property
echo PHP_EOL . "Testing private scores:" . PHP_EOL;

try {
    print_r($student->scores);
} catch (Error $e) {
    echo "Cannot access scores: " . $e->getMessage() . PHP_EOL;
}

// Testing readonly student ID
echo PHP_EOL . "Testing readonly student ID:" . PHP_EOL;

try {
    $student->studentId = "87654321";
} catch (Error $e) {
    echo "Cannot change student ID: " . $e->getMessage() . PHP_EOL;
}



