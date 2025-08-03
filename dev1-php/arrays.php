<?php
#Associative Array
$market = ["fruit" => "Banana" , "vegetable" => "Lettuce"];

// Using named keys, unlike index in which we are using numbers, use names associates the value.

echo $market["fruit"];
echo"<br>";

#To display all values, use foreach

foreach($market as $products => $product )
{
    echo "$products: $product" . "<br>";
}

echo "<hr>";

$goods = array(
             "round"  => array("fruit1" => "Orange", "fruit2" => "Grapes"),
             "yellow" => array( "fruit3" => "Banana" , "fruit4" => "Mango"));

echo $goods[ "yellow"]["fruit3"];

echo"<br>";

foreach($goods as $shape => $fruits){
    echo "Category: $shape<br>";
    foreach($fruits as $key => $fruit){
        echo "$key: $fruit<br>";

    }
    echo "<br>";
}


?>