<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>


<?php

// array operator

// index array
$arti=[ "gopal","arti","shivani","durga"];

print_r ($arti);

echo"<br><br>";


// assosative array


$array=["name"=>"sikha","address"=>"giror","roollno"=>"3455"];
print_r ($array);








// arithmetic operator

echo"<br><br>";

$x=60;
$y=40;

$total= $x+$y;

echo $total;

// assignment operatir

echo"<br><br>";

$a=30;
$b=$a;

echo $b;


// increment operator / decrement operator

 echo "<br><br>";

$x1=30;
$x2=30;

$x1--;

echo $x1;



// comperison operator

echo "<br><br>";

$b=90;
$c=90;

var_dump($b==$c);






// STRING OPERATOR

echo "<br><br>";

$e="php";
$f="java";

$e.=$f;

echo $e;


// function  var_dump() kisi bhi value ko pehcanne k liye string,float, boolean, integer/ h ya nhi 

 echo"<br><br>";
$n=20.89;
$m=30;

var_dump($n);




// kisi bhi other page ko create krna

echo"<br><br>";

include"about.php";


?>
    
</body>
</html>