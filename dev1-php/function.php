<?php

    //   built in functions
    # abs() ===> Returns the absolute(positive)value
    echo "abs()" . "<br>";
    echo abs(-3) . "<br>";
    echo abs(3) . "<br>";

    #max() ===> Find highest value
    echo "max()" . "<br>";
    echo max(2,4,6,8,10) . "<br>";

    #min() ===> Find lowest value
    echo "min()" . "<br>";
    echo min(2,4,6,8,10) . "<br>";

    #strolower() - String to lower will convert all characters to lowercase
    $greetings = 'HELLO WORLD';
    echo "strtolower()" . "<br>";
    echo strtolower($greetings) . "<br>";
    echo"<br><br>";

    #stroupper() - String to upper will convert all characters to uppercase
    $name = 'john';
    echo "strtoupper()" . "<br>";
    echo strtoupper($name) . "<br>";
    echo "<br><br>";

    // User-defined Functions
    # $num1 & $num2 inside of the function are called arguments
    function add($num1,$num2) { //function
        $sum =$num1 + $num2;
        echo "The sum is: " . $sum . "<br>";
    }

    add(10, 5);  // function call
    add(20, 10);
    add($firstNum, $SecondNum);

    $firstNum = 12; // $_POST['first-num']
    $secondNum = 6; // $_POST['second-num']
    add($firstNum, $secondNum);
?>