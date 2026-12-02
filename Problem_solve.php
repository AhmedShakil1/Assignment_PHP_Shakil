<?php 



$unit = 250;
$bill = 0;

if ($unit <= 50) {
    $bill = $unit * 3.5;
}
elseif ($unit <= 150) {
    $bill = (50 * 3.5) + (($unit - 50) * 4);
}
elseif ($unit <= 250) {
    $bill = (50 * 3.5) + (100 * 4) + (($unit - 150) * 5.20);
}
else {
    $bill = (50 * 3.5) + (100 * 4 ) + (100 * 5.20) + (($unit - 250) * 6.50);
}

echo "Total E-Bill:" .$bill . "TK";

$num1 = 25;
$num2 = 10;
$Operator = "/";

switch ($Operator) {
    case "+":
    echo $num1 + $num2;
    break;
    
    case "-":
    echo $num1 - $num2;
    break; 

    case "*":
    echo $num1 * $num2;
    break;

    case "/":
        if ($num2 != 0) {
            echo $num1 / $num2;
        } else {
            echo "Cannot divide by zero";
        }
        break;

    default: 
    echo "invalid";

};



$age = 15;

if ($age <= 18) {
    echo "You are not eligible to vote by age";
}
else {
    echo "You are eligible to vote by age";
};



$age = 18;
$gender = "male";

if ($gender == "male" && $age >= 21) {
    echo "You are eligible for marriage in BD by gender male.";
}elseif ($gender == "female" && $age >= 18) {
    echo "You are eligible for marriage in BD by gender female.";
}
else {
    echo "You are not eligible for marriage in BD by gender";
};


$number = 5 ;

if (0 <= $number) {
    echo "The number is positive";
} else {
    echo "Yhe number is negetive";
};




$num = 2;

if ($num % 2 == 0) {
    echo "Even Number";
}else {
    echo "Odd Number";
};



$data = "46464";

if (gettype($data) == "integer") {
    echo "Data is Integer";
} elseif (gettype($data) == "string") {
    echo "Data is String";
} else {
    echo "Others data type";
};

?>