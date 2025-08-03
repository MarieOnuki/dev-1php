<?php
// $a = 5;
// $b = 10;
// if ($a > $b){
//     echo "Display if condition is true";
// }

// if ($b > $a){
//     echo "The first condition is false";
// }


// if condition

echo "<br><br>";

$num1 = 7;
$num2 = 7;
if($num1 == $num2){
    echo "$num1 and $num2 are equal in value";
}

echo "<br><br>";

$x = 6;
$y = 4;
$z = 2;

#let's check if the $x is the greatest numnber
if($x > $y && $x > $z){
    echo "Greatest Number: " . $x;
}

ç
    // if...else...
    $score = 74;

    if($score >= 75){
        echo $score . " Passed!";
    } else{
        echo $score . " Failed!";
    }

    √

    //  if ...elseif...else
    $grade = 64;

    if($grade >= 75 && $grade <= 100){
        echo $grade . " Pass! ";
    }elseif($grade >= 65 && $grade <= 74){
        echo $grade . " Fail! ";
    } else {
        echo $grade . "Invalid!";
    }
    
    
?>