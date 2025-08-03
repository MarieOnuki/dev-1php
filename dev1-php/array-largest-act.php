<?php

echo "Find the largest number <br>";

$numbers = [3, 0.9, 8, 1.9, 29, 102, 77, 111];
$largest = 0;
foreach ($numbers as $number) {
    if ($number > $largest) {
        $largest = $number;
    }
}
echo "The largest number is: " . $largest;
?>