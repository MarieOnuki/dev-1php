<!DOCTYPE html>
<html>
<head>
    <title>Sum Activity</title>
</head>
<body>

<h2>Sum Activity</h2>

<form action="" method="post">
    <label for="num1">Enter first number:</label>
    <input type="number" name="num1" id="num1" required>
    <br><br>

    <label for="num2">Enter second number:</label>
    <input type="number" name="num2" id="num2" required>
    <br><br>

    <button type="submit" name="submit">Calculate Sum</button>
</form>
<?php
if (isset($_POST['submit'])) {
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];

    if (is_numeric($num1) && is_numeric($num2)) {
        $sum = $num1 + $num2;
        echo "<h2>Result:</h2>";
        echo "<p>The sum of $num1 and $num2 is $sum.</p>";
    } else {
        echo "<p>Please enter valid numbers.</p>";
    }
} else {
    echo "<p>No data submitted.</p>";
}
?>


</body>
</html>