<?php
$name = "";
$email = "";
$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    if ($name == "") {
        $error = "Name is required.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email is not valid.";
    }
    else {
        header("Location: plab7Success.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>
<h2>Registration</h2>
<?php
if ($error != "") {
    echo "<p>" . htmlspecialchars($error) . "</p>";
}
?>
<form method="POST">
    <label>Name:</label>
    <input type="text" name="name">
    <br><br>
    <label>Email:</label>
    <input type="text" name="email">
    <br><br>
    <button type="submit">Register</button>
</form>
</body>
</html>