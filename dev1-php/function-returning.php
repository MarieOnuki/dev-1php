<?php
// create function
function computeSum($n1, $n2){
  $sum = $n1 + $n2;
  displaySum($sum); //return
}

function DisplaySum($s){
    echo"Sum is:".$s. "<br>";
}

// initial
$num1 =10;
$num2 =20;
computeSum($num1,$num2);




?>