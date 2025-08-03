<?php

$num1 = 5;
$num2 = 3;

// 
// sum
$sum = $num1 + $num2;

echo "The sum: $sum <br>";

$diff = $num1 - $num2;

echo "The difference is: $diff <br>";

$prod = $num1 * $num2;

echo "The product is: $prod <br>";

$div = $num1 / $num2;

echo "The quotient is: $div <br>";

$modulo = $num1 % $num2;

echo "The remaider is: $modulo <br>";

// assigment

$a = 10;
$b = 15;
$a += $b;

// or $a =$a + $b;
echo "$a<br>";
$c = 5;
$d = 7;
$c -= $d;
// or $c = $c - $d;
echo "$c <br>";

$x = 10;
$y = 8;
// or $x *=$x * $y
echo "$x<br>";

$o = 15;
$p = 5;
$o /=$p;
// or $o = $o / $p;
echo "$o<br>";

$i = 20;
$j = 8;
$i %= $j;
// or $i = $i % $j;
echo"$i<br>";

echo "<hr>";

// equal
var_dump(5 == 5);
// identical
var_dump(5 == 5.0);
// not equal
var_dump(5 !=5);
var_dump(10 <> 5);
// greater
var_dump(10 >= 5);

// lesser
var_dump(5 > 10);
//
echo"<hr>";
echo "increment <br>";

$num = 5;
echo ++$sum."<br>";

?>


<?php
echo "<br><br>";
// increment(++)-> Add 1(one) to avariable7s value
    $a = 2;
    $b =2;
  #preinvrement ==> add one (1) first before displaying the value
  echo "preincrement" . "<br>";
  echo ++$a;
  echo "<br>";
  echo ++$a;
  echo "<br><br>";

  #postincrement ==> display first the value before adding
  echo"postincrement" . "<br>";
  echo $b++;
  echo"<br>";
  echo $b++;
  echo "<br><br>";

// decrement(--) ==> subtracty 1(one) to a variable's value
    $c = 2;
    $d = 2;

    #predecrement ==> subtract one(1) first before displaying
    echo"predecrement" . "<br>";
    echo --$c;
    echo"<br>";
    echo --$c;
    echo "<br><br>";


    #postdcrement ==> display first before subtracting

    echo"postdecrement" . "<br>";
    echo $d--;
    echo "<br>";
    echo $d--;
    echo "<br><br>";

    // Logical Operators
    # && and
    # both conditions must be TRUE
    echo "&& operator<br>";
    if(2 > 1 && 6 < 10){
        echo "True" . "<br>";
        
    }

    echo "<br><br>";

    # || or
    #at least one condition that is TRUE
    echo "|| operator<br>";

    if(4 < 2 || 3 > 2){
        echo"True" . "<br>";
    }


?>

