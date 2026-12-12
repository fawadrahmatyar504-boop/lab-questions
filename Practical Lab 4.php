<?php
$errors = array();
$name = "";
$email = "";
$age = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $age = $_POST["age"];

    // بررسی Name

    if ($name == "") {
        $errors[] = "Name is required.";
    }

    // بررسی Email

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email.";
    }

    // بررسی Age

    if (!filter_var($age, FILTER_VALIDATE_INT)) {
        $errors[] = "Age must be an integer.";
    }

    // اگر هیچ خطایی وجود نداشت

    if (count($errors) == 0) {

        echo "<p>Form submitted successfully!</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Lab 4 - Validation</title>
</head>
<body>

<h2>Registration Form</h2>

<?php

// نمایش تمام خطاها
if (count($errors) > 0) {

    echo "<h3>Please fix these errors:</h3>";

    foreach ($errors as $error) {

        echo "<p>" . htmlspecialchars($error) . "</p>";
    }
}

?>

<form method="POST">

    <label>Name:</label>

    <input type="text" name="name"
           value="<?php echo htmlspecialchars($name); ?>">
           <br><br>
    <label>Email:</label>

    <input type="text" name="email"
           value="<?php echo htmlspecialchars($email); ?>">
    <br><br>
    <label>Age:</label>
    <input type="text" name="age"
           value="<?php echo htmlspecialchars($age); ?>">
    <br><br>
    <button type="submit">Submit</button>
</form>
</body>
</html>