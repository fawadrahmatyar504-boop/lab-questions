<?php
$name = "";
$email = "";
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
if ($name == "") {

        $message = "Name is required.";

    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Email is not valid.";

    }
    else {

        $message = "Registration successful!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Lab 6 - Same Page</title>
</head>
<body>

<h2>Registration</h2>

<?php

if ($message != "") {
    echo "<p>" . htmlspecialchars($message) . "</p>";
}
?>
<form method="POST">
    <label>Name:</label>
    <input type="text"
           name="name"
           value="<?php echo htmlspecialchars($name); ?>">
    <br><br>
    <label>Email:</label>
    <input type="text"
           name="email"
           value="<?php echo htmlspecialchars($email); ?>">

    <br><br>
    <button type="submit">Register</button>
</form>
</body>
</html>