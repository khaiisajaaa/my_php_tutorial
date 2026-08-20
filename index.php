<?php

//#4
define('NAME', 'Yoshi');

// $name = 'Yoshi';
$age = 30;

// $name = 'Mario';

//#5
$stringOne = 'My name is ';
$stringTwo = 'khaiisajaaa@gmail.com';

//echo $stringOne . $stringTwo;

$name = 'Mario';

//echo 'YOWWW, Nama aku adalah ' . $name;
//echo "YOWWW, Nama aku adalah $name";

//echo "The turtle screamed \"Help\"";
//echo 'The turtle screamed "Help"';

//echo $name[1];

//echo sterlen($name);
//echo strtoupper($name);
//echo strtolower($name);

//echo str_replace('M', 'W', $name);

#6
$radius = 25;
$pi = 3.14;

// basic - *, /, +, -, ^

//echo $pi * $radius^2;

//order of operations ( B I D M A S )

//echo 2 * (4 + 9) / 3;

//increment / decrement operators

//echo $radius--;
//echo $radius;

//shorthand operators

$age = 20;

//$age -= 10;
//$age *= 2;
//echo $age;

//number functions

//echo floor($pi);
//echo ceil($pi);
//echo pi();

#7
// indexed arrays

$peopleOne = ['shaun', 'crystal', 'ryu'];

//echo $peopleOne[1];

$peopleTwo = array('amad', 'icad', 'nish');

//echo $peopleTwo[1];

$ages = [21, 19, 23];
//print_r($ages);

$ages[1] = 25;
//print_r($ages);

$ages[] = 31;
//print_r($ages);

array_push($ages, 70);
//print_r($ages);

//echo count($ages);

$peopleThree = array_merge($peopleOne, $peopleTwo);
//print_r($peopleThree);

// associative arrays (key & value pairs)

$ninjasOne = ['shaun' => 'black', 'crystal' => 'orange', 'muxxy' => 'brown'];
//echo $ninjasOne['crystal'];
print_r($ninjasOne);

// comparisons booleans (true or false)

//echo true; "1"
//echo false; ""

// numbers 

//echo 5 < 10;
//echo 5 > 10;
//echo 5 == 10;
//echo 10 == 10;
echo 5 != 10;

?>

<!DOCTYPE html>
<html>

<head>
    <title>PHP Tutorials</title>
</head>

<body>

</body>

</html>