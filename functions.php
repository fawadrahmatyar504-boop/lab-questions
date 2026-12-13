<?php

// Calculate the student's grade
function calculateGrade($marks)
{
    if ($marks >= 90) {
        return "A+";
    } elseif ($marks >= 80) {
        return "A";
    } elseif ($marks >= 70) {
        return "B";
    } elseif ($marks >= 60) {
        return "C";
    } elseif ($marks >= 50) {
        return "D";
    } else {
        return "F";
    }
}


// Determine whether the student passed or failed
function calculateStatus($marks, $attendance)
{
    if ($marks >= 50 && $attendance >= 75) {
        return "Passed";
    } else {
        return "Failed";
    }
}


// Get a message based on attendance
function getAttendanceMessage($attendance)
{
    if ($attendance < 75) {
        return "Warning: Attendance is insufficient. Minimum attendance is 75%.";
    }

    return "Attendance requirement is satisfied.";
}

?>