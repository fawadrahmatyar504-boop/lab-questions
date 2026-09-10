<?php

// ======================================================
// 1. Student Information
// ======================================================

$studentName = "Fawad";
$age = 20;
$semester = 4;
$department = "Computer Science";


// ======================================================
// 2. Arithmetic Operations
// ======================================================

$num1 = 20;
$num2 = 6;

$sum = $num1 + $num2;
$difference = $num1 - $num2;
$multiplication = $num1 * $num2;
$division = $num1 / $num2;
$remainder = $num1 % $num2;


// ======================================================
// 3. Marks - if / elseif / else
// ======================================================

$marks = 80;

if ($marks >= 80) {
    $grade = "Excellent";
} elseif ($marks >= 60) {
    $grade = "Good";
} elseif ($marks >= 50) {
    $grade = "Passed";
} else {
    $grade = "Failed";
}


// ======================================================
// 4. Role - switch
// ======================================================

$role = "admin";

switch ($role) {
    case "admin":
        $dashboard = "Welcome Admin! You have full access to the system.";
        break;

    case "teacher":
        $dashboard = "Welcome Teacher! You can manage courses and students.";
        break;

    case "student":
        $dashboard = "Welcome Student! You can view courses and grades.";
        break;

    case "guest":
        $dashboard = "Welcome Guest! You have limited access.";
        break;

    default:
        $dashboard = "Unknown role! Access denied.";
}


// ======================================================
// 5. Salary and Bonus
// ======================================================

$salary = 50000;
$bonus = 5000;
$threshold = 40000;

if ($salary >= $threshold) {
    $appliedBonus = $bonus;
} else {
    $appliedBonus = 0;
}

$finalSalary = $salary + $appliedBonus;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Web Development II - Lecture 1</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        h1 {
            text-align: center;
            background-color: #333;
            color: white;
            padding: 20px;
            border-radius: 10px;
        }

        .box {
            background-color: white;
            margin: 20px 0;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px #ccc;
        }

        h2 {
            color: #333;
            border-bottom: 2px solid #ddd;
            padding-bottom: 10px;
        }

        p {
            font-size: 18px;
            line-height: 1.7;
        }

        .result {
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Web Development II — Lecture 1</h1>


    <!-- ==================================================
         Student Information
         ================================================== -->

    <div class="box">

        <h2>1. Student Information</h2>

        <?php

        echo "<p>Student Name: " . $studentName . "</p>";
        echo "<p>Age: " . $age . "</p>";
        echo "<p>Semester: " . $semester . "</p>";
        echo "<p>Department: " . $department . "</p>";

        ?>

    </div>


    <!-- ==================================================
         Arithmetic Operations
         ================================================== -->

    <div class="box">

        <h2>2. Arithmetic Operations</h2>

        <p>First Number: <?php echo $num1; ?></p>
        <p>Second Number: <?php echo $num2; ?></p>

        <p class="result">
            Sum:
            <?php echo $sum; ?>
        </p>

        <p class="result">
            Difference:
            <?php echo $difference; ?>
        </p>

        <p class="result">
            Multiplication:
            <?php echo $multiplication; ?>
        </p>

        <p class="result">
            Division:
            <?php echo $division; ?>
        </p>

        <p class="result">
            Remainder:
            <?php echo $remainder; ?>
        </p>

    </div>


    <!-- ==================================================
         Marks
         ================================================== -->

    <div class="box">

        <h2>3. Marks Result</h2>

        <p>
            Marks:
            <strong><?php echo $marks; ?></strong>
        </p>

        <p>
            Result:
            <strong><?php echo $grade; ?></strong>
        </p>

    </div>


    <!-- ==================================================
         Role
         ================================================== -->

    <div class="box">

        <h2>4. User Role</h2>

        <p>
            Current Role:
            <strong><?php echo $role; ?></strong>
        </p>

        <p>
            <?php echo $dashboard; ?>
        </p>

    </div>


    <!-- ==================================================
         Salary and Bonus
         ================================================== -->

    <div class="box">

        <h2>5. Salary and Bonus</h2>

        <p>
            Original Salary:
            <strong><?php echo $salary; ?></strong>
        </p>

        <p>
            Bonus:
            <strong><?php echo $appliedBonus; ?></strong>
        </p>

        <p>
            Final Salary:
            <strong><?php echo $finalSalary; ?></strong>
        </p>

    </div>

</div>

</body>
</html>