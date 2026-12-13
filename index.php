<?php

require_once "functions.php";


// Student information

$studentName = "Ahmad Khan";

$studentID = "STU-1001";

$subject = "Web Development";

$marks = 85;

$attendance = 80;


// Calculate grade

$grade = calculateGrade($marks);


// Determine Passed or Failed

$status = calculateStatus($marks, $attendance);


// Attendance message

$attendanceMessage = getAttendanceMessage($attendance);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Result Card</title>

    <link rel="stylesheet" href="css/style.css">

</head>


<body>


<div class="result-card">


    <div class="card-header">

        <h1>Student Result Card</h1>

        <p>Dynamic PHP Student Result</p>

    </div>



    <div class="student-info">

        <div class="info-row">

            <span>Student Name:</span>

            <strong>
                <?php echo $studentName; ?>
            </strong>

        </div>


        <div class="info-row">

            <span>Student ID:</span>

            <strong>
                <?php echo $studentID; ?>
            </strong>

        </div>


        <div class="info-row">

            <span>Subject:</span>

            <strong>
                <?php echo $subject; ?>
            </strong>

        </div>

    </div>



    <div class="result-info">


        <div class="result-box">

            <h3>Marks</h3>

            <p>
                <?php echo $marks; ?>
            </p>

        </div>



        <div class="result-box">

            <h3>Grade</h3>

            <p>
                <?php echo $grade; ?>
            </p>

        </div>



        <div class="result-box">

            <h3>Attendance</h3>

            <p>
                <?php echo $attendance; ?>%
            </p>

        </div>


    </div>



    <?php if ($status === "Passed"): ?>

        <div class="status passed">

            Congratulations! You Passed.

        </div>

    <?php else: ?>

        <div class="status failed">

            Sorry! You Failed.

        </div>

    <?php endif; ?>



    <?php if ($attendance < 75): ?>

        <div class="attendance-warning">

            <?php echo $attendanceMessage; ?>

        </div>

    <?php else: ?>

        <div class="attendance-good">

            <?php echo $attendanceMessage; ?>

        </div>

    <?php endif; ?>


</div>


</body>

</html>