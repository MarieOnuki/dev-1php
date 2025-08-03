<?php

// 
// Data types example
// 

#string
$residence_address="Cebu, Phillipines";
$fullname_of_person="Ti, Watson";
$email_address="tim.watson@gmail";

echo "Hi, my name is $fullname_of_person. And I live in $residence_address. You can reach me at $email_address.";

"<br>";

var_dump($residence_address);
var_dump($email_address);

echo"<br>";

// 
// inter example
// 
$game_score = 20;
$total_votes = 55;

echo "The total score is $game_score, and the votes are $total_votes";
"<br>";
var_dump($game_score)."<br>";
var_dump($total_votes);

echo"<br>";

// 
// Fravtional / float data type
// 
$weight = 55.2; //kilograms
$total_bill = 98.2; //bills

// 
// Boolean ? bool data type
// 
$room_temperture_cold = true;
$time_of_day = 22; //10:00PM

echo "The weight is $weight.";
echo"<br>";
echo"Total bill to pay: $total_bill.";
echo"<br>";

if ($time_of_day > 12) { // is it true? or false}
echo "Good evening";
}

echo"<br>";

if ($room_temperture_cold) {
    echo "yes,it is cold";
}
?>