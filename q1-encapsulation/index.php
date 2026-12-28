<?php
// Name: Anastasia Akwaako Sakyi | Student ID: 22482932 | Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

function show(string $label, bool $result): void
{
    echo $label . ': ' . ($result ? 'added' : 'rejected') . PHP_EOL;
}

$record = new StudentRecord('22482932', '  Ama Mensah  ');
echo 'Name: ' . $record->getName() . PHP_EOL;
echo 'Average with no scores: ' . $record->getAverage() . PHP_EOL;

show('DCIT 201 = 85', $record->addScore('DCIT 201', 85));
show('MATH 121 = 72', $record->addScore('MATH 121', 72));
show('STAT 111 = 64', $record->addScore('STAT 111', 64));
show('UGRC 110 = 105', $record->addScore('UGRC 110', 105));
show('UGRC 110 = -5', $record->addScore('UGRC 110', -5));
show('DCIT 201 again', $record->addScore('DCIT 201', 90));
show('dcit201 = 70', $record->addScore('dcit201', 70));

echo 'Score for DCIT 201: ' . $record->getScore('DCIT 201') . PHP_EOL;
echo 'Courses: ' . $record->getCourseCount() . PHP_EOL;
echo 'Average: ' . $record->getAverage() . PHP_EOL;
foreach (['DCIT 201', 'MATH 121', 'STAT 111', 'UGRC 110'] as $code) {
    echo "Grade for $code: " . $record->getGrade($code) . PHP_EOL;
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
try {
    new StudentRecord('123', 'Kofi');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
try {
    print_r($record->scores);
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
