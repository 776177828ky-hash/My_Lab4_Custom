<?php
// Lab 4 - PHP basics

echo "Welcome to my PHP Lab 4" . "<br>";
echo '<div style="color:#1565c0;">PHP and HTML Example</div>';
echo "Learning PHP" . " - " . "Student Records" . "<hr>";

// Variables and data types
$studentNumber = 25;          // Integer
$averageMark = 87.5;           // Float
$studentName = "Sara Ahmed";  // String
$isRegistered = true;         // Boolean
$optionalValue = null;        // NULL

$firstPart = "Web";
$secondPart = " Development";
$courseName = $firstPart . $secondPart;

echo "Student: " . $studentName . "<br>";
echo "Number: " . $studentNumber . "<br>";
echo "Average: " . $averageMark . "<br>";
echo "Course: " . $courseName . "<br>";
echo "Registered: " . ($isRegistered ? "Yes" : "No") . "<br><hr>";

// Arithmetic operations
$numberA = 18;
$numberB = 4;
echo "Addition: " . ($numberA + $numberB) . "<br>";
echo "Subtraction: " . ($numberA - $numberB) . "<br>";
echo "Multiplication: " . ($numberA * $numberB) . "<br>";
echo "Division: " . ($numberA / $numberB) . "<br>";
echo "Remainder: " . ($numberA % $numberB) . "<br><hr>";

// Boolean and NULL values in arithmetic expressions
$baseValue = 30;
$trueValue = true;
$falseValue = false;
$emptyValue = null;
echo "30 + true = " . ($baseValue + (int)$trueValue) . "<br>";
echo "30 + false = " . ($baseValue + (int)$falseValue) . "<br>";
echo "30 + null = " . ($baseValue + (int)$emptyValue) . "<br><hr>";

// Constants
const LAB_TITLE = "My Lab 4";
define("DEPARTMENT_NAME", "Information Technology");
echo "Constant: " . LAB_TITLE . "<br>";
echo "Department: " . DEPARTMENT_NAME . "<br><hr>";

// if statement
$finalMark = 87;
if ($finalMark >= 50) {
    echo '<span style="color:green;">Result: Pass</span>';
} else {
    echo '<span style="color:red;">Result: Fail</span>';
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>My Lab 4 - Student Table</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f3f6fa; margin: 30px; }
        h2 { text-align: center; color: #243b53; }
        table { width: 80%; margin: 20px auto; border-collapse: collapse; background: white; }
        th, td { border: 1px solid #aab7c4; padding: 11px; text-align: center; }
        th { background: #245b75; color: white; }
        tr:nth-child(even) { background: #edf3f7; }
    </style>
</head>
<body>
    <h2>Student Information</h2>
    <?php
    $students = [
        ["id" => 201, "name" => "Sara Ahmed", "course" => "Web Development", "grade" => "92%"],
        ["id" => 202, "name" => "Omar Khaled", "course" => "Database", "grade" => "85%"],
        ["id" => 203, "name" => "Mona Ali", "course" => "Software Engineering", "grade" => "89%"],
        ["id" => 204, "name" => "Yousef Salem", "course" => "Computer Networks", "grade" => "81%"]
    ];
    ?>
    <table>
        <thead>
            <tr><th>Student ID</th><th>Student Name</th><th>Course</th><th>Grade</th></tr>
        </thead>
        <tbody>
            <?php foreach ($students as $student): ?>
                <tr>
                    <td><?= htmlspecialchars((string)$student["id"]) ?></td>
                    <td><?= htmlspecialchars($student["name"]) ?></td>
                    <td><?= htmlspecialchars($student["course"]) ?></td>
                    <td><?= htmlspecialchars($student["grade"]) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
