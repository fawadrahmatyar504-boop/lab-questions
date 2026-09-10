```php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Lecture Exercises</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h1 {
            text-align: center;
        }

        h2 {
            margin-top: 40px;
            border-bottom: 2px solid #ddd;
            padding-bottom: 10px;
        }

        .result {
            background: #f0f0f0;
            padding: 15px;
            border-radius: 5px;
            margin-top: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #999;
            padding: 10px;
            text-align: center;
        }

        th {
            background: #ddd;
        }

        ul {
            line-height: 2;
        }

        .success {
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>PHP Lecture Exercises</h1>


    <!-- ========================================= -->
    <!-- 1. LOOPS -->
    <!-- ========================================= -->

    <h2>1. Loops</h2>

    <h3>Numbers 1–20 using while</h3>

    <div class="result">
        <?php

        $i = 1;

        while ($i <= 20) {
            echo $i . " ";
            $i++;
        }

        ?>
    </div>


    <h3>Numbers 20–1 using for</h3>

    <div class="result">
        <?php

        for ($i = 20; $i >= 1; $i--) {
            echo $i . " ";
        }

        ?>
    </div>


    <h3>Even Numbers</h3>

    <div class="result">
        <?php

        for ($i = 1; $i <= 20; $i++) {

            if ($i % 2 == 0) {
                echo $i . " ";
            }

        }

        ?>
    </div>


    <h3>Odd Numbers</h3>

    <div class="result">
        <?php

        for ($i = 1; $i <= 20; $i++) {

            if ($i % 2 != 0) {
                echo $i . " ";
            }

        }

        ?>
    </div>


    <h3>Sum of Numbers 1–100</h3>

    <div class="result">

        <?php

        $sum = 0;

        for ($i = 1; $i <= 100; $i++) {
            $sum += $i;
        }

        echo "Sum of numbers 1–100 = " . $sum;

        ?>

    </div>


    <!-- ========================================= -->
    <!-- 2. MULTIPLICATION TABLE -->
    <!-- ========================================= -->

    <h2>2. Multiplication Table</h2>

    <?php

    $number = 7;

    ?>

    <h3>Multiplication Table of <?php echo $number; ?></h3>

    <table>

        <tr>
            <th>Number</th>
            <th>×</th>
            <th>Multiplier</th>
            <th>Result</th>
        </tr>

        <?php

        for ($i = 1; $i <= 10; $i++) {

            $result = $number * $i;

            echo "<tr>";
            echo "<td>$number</td>";
            echo "<td>×</td>";
            echo "<td>$i</td>";
            echo "<td>$result</td>";
            echo "</tr>";

        }

        ?>

    </table>


    <!-- ========================================= -->
    <!-- 3. STUDENT ARRAY -->
    <!-- ========================================= -->

    <h2>3. Student Array and Foreach</h2>

    <?php

    $students = [
        "Ahmad",
        "Fawad",
        "Rahmat",
        "Mahmood",
        "Hamid"
    ];

    ?>

    <h3>Student List</h3>

    <ul>

        <?php

        $number = 1;

        foreach ($students as $student) {

            echo "<li>$number. $student</li>";

            $number++;
        }

        ?>

    </ul>

    <div class="result">

        Total Students:
        <strong>
            <?php echo count($students); ?>
        </strong>

    </div>


    <!-- ========================================= -->
    <!-- 4. CALCULATION FUNCTIONS -->
    <!-- ========================================= -->

    <h2>4. Calculation Functions</h2>

    <?php

    function calculateTotal($price, $quantity)
    {
        return $price * $quantity;
    }


    function calculateDiscount($total, $rate)
    {
        return $total * ($rate / 100);
    }


    function calculatePayable($total, $discount)
    {
        return $total - $discount;
    }


    $price = 100;

    $quantity = 5;

    $discountRate = 10;


    $total = calculateTotal($price, $quantity);

    $discount = calculateDiscount($total, $discountRate);

    $payable = calculatePayable($total, $discount);

    ?>

    <table>

        <tr>
            <th>Description</th>
            <th>Value</th>
        </tr>

        <tr>
            <td>Price</td>
            <td><?php echo $price; ?></td>
        </tr>

        <tr>
            <td>Quantity</td>
            <td><?php echo $quantity; ?></td>
        </tr>

        <tr>
            <td>Total</td>
            <td><?php echo $total; ?></td>
        </tr>

        <tr>
            <td>Discount Rate</td>
            <td><?php echo $discountRate; ?>%</td>
        </tr>

        <tr>
            <td>Discount</td>
            <td><?php echo $discount; ?></td>
        </tr>

        <tr>
            <td><strong>Final Payable</strong></td>
            <td><strong><?php echo $payable; ?></strong></td>
        </tr>

    </table>


    <!-- ========================================= -->
    <!-- 5. GRADE FUNCTIONS -->
    <!-- ========================================= -->

    <h2>5. Student Grade System</h2>

    <?php

    function getGrade($marks)
    {
        if ($marks >= 90) {

            return "A";

        } elseif ($marks >= 80) {

            return "B";

        } elseif ($marks >= 70) {

            return "C";

        } elseif ($marks >= 60) {

            return "D";

        } else {

            return "F";
        }
    }


    function isPassed($marks)
    {
        if ($marks >= 60) {

            return "Passed";

        } else {

            return "Failed";
        }
    }


    $studentResults = [

        [
            "name" => "Ahmad",
            "marks" => 95
        ],

        [
            "name" => "Fawad",
            "marks" => 85
        ],

        [
            "name" => "Rahmat",
            "marks" => 75
        ],

        [
            "name" => "Hamid",
            "marks" => 65
        ],

        [
            "name" => "Mahmood",
            "marks" => 45
        ]

    ];

    ?>


    <table>

        <tr>
            <th>No</th>
            <th>Name</th>
            <th>Marks</th>
            <th>Grade</th>
            <th>Status</th>
        </tr>

        <?php

        $number = 1;

        foreach ($studentResults as $student) {

            $grade = getGrade($student["marks"]);

            $status = isPassed($student["marks"]);

            echo "<tr>";

            echo "<td>$number</td>";

            echo "<td>{$student["name"]}</td>";

            echo "<td>{$student["marks"]}</td>";

            echo "<td>$grade</td>";

            echo "<td>$status</td>";

            echo "</tr>";

            $number++;
        }

        ?>

    </table>


    <!-- ========================================= -->
    <!-- 6. GLOBAL VARIABLE -->
    <!-- ========================================= -->

    <h2>6. Global Variable</h2>

    <?php

    $globalName = "Fawad";


    // Accessing global variable using global keyword
    function showNameUsingGlobal()
    {
        global $globalName;

        return $globalName;
    }


    // Passing variable as parameter
    function showNameUsingParameter($name)
    {
        return $name;
    }

    ?>


    <h3>Using global</h3>

    <div class="result">

        <?php

        echo showNameUsingGlobal();

        ?>

    </div>


    <h3>Using Parameter</h3>

    <div class="result">

        <?php

        echo showNameUsingParameter($globalName);

        ?>

    </div>


    <h3>Which design is clearer?</h3>

    <div class="result">

        Passing a variable as a parameter is usually clearer because
        the function clearly shows which data it needs.

    </div>


    <!-- ========================================= -->
    <!-- 7. NORMAL COUNTER -->
    <!-- ========================================= -->

    <h2>7. Normal Local Counter</h2>

    <?php

    function normalCounter()
    {
        $counter = 0;

        $counter++;

        return $counter;
    }

    ?>

    <table>

        <tr>
            <th>Call</th>
            <th>Result</th>
        </tr>

        <tr>
            <td>Call 1</td>
            <td><?php echo normalCounter(); ?></td>
        </tr>

        <tr>
            <td>Call 2</td>
            <td><?php echo normalCounter(); ?></td>
        </tr>

        <tr>
            <td>Call 3</td>
            <td><?php echo normalCounter(); ?></td>
        </tr>

    </table>


    <!-- ========================================= -->
    <!-- 8. STATIC COUNTER -->
    <!-- ========================================= -->

    <h2>8. Static Counter</h2>

    <?php

    function staticCounter()
    {
        static $counter = 0;

        $counter++;

        return $counter;
    }

    ?>

    <table>

        <tr>
            <th>Call</th>
            <th>Result</th>
        </tr>

        <tr>
            <td>Call 1</td>
            <td><?php echo staticCounter(); ?></td>
        </tr>

        <tr>
            <td>Call 2</td>
            <td><?php echo staticCounter(); ?></td>
        </tr>

        <tr>
            <td>Call 3</td>
            <td><?php echo staticCounter(); ?></td>
        </tr>

    </table>


    <!-- ========================================= -->
    <!-- 9. EXPLANATION -->
    <!-- ========================================= -->

    <h2>9. Difference Between Normal and Static</h2>

    <div class="result">

        <p>
            <strong>Normal Local Counter:</strong>
            The variable starts from 0 every time the function is called.
        </p>

        <p>
            Result:
            1 → 1 → 1
        </p>


        <p>
            <strong>Static Counter:</strong>
            The variable remembers its previous value when the function
            is called again.
        </p>

        <p>
            Result:
            1 → 2 → 3
        </p>

    </div>


    <!-- ========================================= -->
    <!-- END -->
    <!-- ========================================= -->

    <h2>Complete</h2>

    <div class="result">

        All PHP exercises have been completed successfully.

    </div>

</div>

</body>
</html>
```
