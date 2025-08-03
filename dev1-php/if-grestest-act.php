<?php

$x = 10;
$y = 5000;
$z = 1000;

if ($x > $y && $x > $z){
    echo "Greatest Number: " . $x;

}
if($y > $z && $y > $x){
    echo "Greatest Number: " . $y;

}
if($z > $y && $z > $x){
    echo "Greatest Number: " . $z;

}

?>