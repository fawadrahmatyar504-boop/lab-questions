<?php
$skills = array();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["skills"])) {
        $skills = $_POST["skills"];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Lab 8 - Checkbox</title>
</head>
<body>
<h2>Select Your Skills</h2>
<form method="POST">
    <input type="checkbox"
           name="skills[]"
           value="PHP">
    PHP
    <br><br>
    <input type="checkbox"
           name="skills[]"
           value="HTML">
    HTML
    <br><br>
<input type="checkbox"
           name="skills[]"
           value="CSS">
    CSS
    <br><br>
<input type="checkbox"
           name="skills[]"
           value="JavaScript">
    JavaScript
    <br><br>
    <button type="submit">Submit</button>
</form>
<?php
if (count($skills) > 0) {
    echo "<h3>Your Skills:</h3>";
    foreach ($skills as $skill) {
        echo htmlspecialchars($skill) . "<br>";
    }
} else {
    echo "<p>No skill selected.</p>";
}
?>
</body>
</html>