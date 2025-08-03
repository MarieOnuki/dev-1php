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
