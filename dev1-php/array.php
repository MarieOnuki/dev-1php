<?php
  // Indexed Array
  $fruits = ["Apple", "Banana","Orange"];

  $vegetables = array("cabbage", "Brococoli", "Lettuce");

  $colors = array();
  $colors [0] ="Blue";
  $colors [1] ="Red";
  $colors [2] ="white";
  $colors [3] ="yellow";
  
  echo "Print_r to display the fruits array: <br>";
  print_r($fruits);

  echo "<hr>";

  echo "Return the size of the colors array: <br>";
  echo count($colors);

  echo "<hr>";

  echo "Display the indivisual value: <br>";
  echo $vegetables[2];

  echo "<hr>";

  echo "Display all suing FOREACH: <br>";
  foreach($fruits as $fruit) { // 複数形　単数形
    echo "$fruit";
    echo "<br>";
  }
  echo "<hr>";

  echo "Find the smallest number: <br>";
  $numbers = [5, 0.1, 11];
  $smallest = [0];
  foreach ($numbers as $number) {
    if ($number < $smallest) {
        $smallest = $number;
    }
    
  }
  echo "The smallest number is: " . $smallest;

?>
