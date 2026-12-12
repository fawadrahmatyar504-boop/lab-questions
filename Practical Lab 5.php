<?php
$name = "";
$email = "";
$semester = "";

$errors = array();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $semester = $_POST["semester"];

    if ($name == "") {
        $errors[] = "Name is required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email is not valid.";
    }

    if (count($errors) == 0) {

        echo "<p>Registration successful!</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Lab 5 - Sticky Form</title>
</head>
<body>
<h2>Registration Form</h2>

<?php
if (count($errors) > 0) {
    foreach ($errors as $error) {
        echo "<p>" . htmlspecialchars($error) . "</p>";
    }
}
?>
<form method="POST">
  <label>Name:</label>
    <input type="text"
           name="name"
           value="<?php echo htmlspecialchars($name); ?>">
    <br><br>

    <label>Email:</label>
    <input type="email"
           name="email"
           value="<?php echo htmlspecialchars($email); ?>">
    <br><br>

    <label>Semester:</label>
    <select name="semester">
        <option value="">Select Semester</option>
        <option value="1"
            <?php if ($semester == "1") echo "selected"; ?>>
            Semester 1
        </option>
        <option value="2"
            <?php if ($semester == "2") echo "selected"; ?>>
            Semester 2
        </option>
        <option value="3"
            <?php if ($semester == "3") echo "selected"; ?>>
            Semester 3
        </option>
        <option value="4"
            <?php if ($semester == "4") echo "selected"; ?>>
            Semester 4
        </option>
    </select>
    <br><br>
    <button type="submit">Register</button>
</form>
</body>
</html>