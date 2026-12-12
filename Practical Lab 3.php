<?php
$category = "";
$sort = "";

if ($_SERVER["REQUEST_METHOD"] == "GET") {

    if (isset($_GET["category"])) {
        $category = $_GET["category"];
    }

    if (isset($_GET["sort"])) {
        $sort = $_GET["sort"];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Lab 3 - Filters</title>
</head>
<body>

<h2>Product Filters</h2>

<form method="GET">
    <label>Category:</label>
    <select name="category">
        <option value="">Select Category</option>
        <option value="books"
            <?php if ($category == "books") 
                echo "selected"; ?>>
            Books
        </option>
        <option value="clothes"
            <?php if ($category == "clothes") echo "selected"; ?>>
            Clothes
        </option>
        <option value="electronics"
            <?php if ($category == "electronics") echo "selected"; ?>>
            Electronics
        </option>
    </select>
    <br><br>

    <label>Sort:</label>

    <select name="sort">

        <option value="">Select Sort</option>

        <option value="price"
            <?php if ($sort == "price") echo "selected"; ?>>
            Price
        </option>

        <option value="name"
            <?php if ($sort == "name") echo "selected"; ?>>
            Name
        </option>
    </select>
    <br><br>
    <button type="submit">Apply Filters</button>

</form>

<?php

if ($category != "" || $sort != "") {
    echo "<h3>Selected Filters</h3>";
    echo "Category: " . htmlspecialchars($category) . "<br>";
    echo "Sort: " . htmlspecialchars($sort) . "<br>";
}
?>
</body>
</html>