<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php

// arithmetic operator

$a=20;
$b=40;

$total=$a%$b;
echo $total;

// asignment oprator

echo "<br><br>";

$x=1;
$y=$x;

$k=$x+60;

echo  $k;


// comparison operator

echo  "<br><br>";

$a=12;
$b=10;

$result= $a >= $b;

echo $result;




// string operator

echo  "<br><br>";



$b="ppp";
$c="java";

$abc=$b.$c;

echo $abc;

// increment decrement operator

echo  "<br><br>";


$w=20;
$y=10;

$w--;

echo $w;


// array operator

echo  "<br><br>";


$array=["arti","seeta"];

print_r ($array);



echo  "<br><br>";


$arti=["name"=>"arti","class"=>"12", "address"=>"jasarana"];

print_r($arti['class']);


echo  "<br><br>";



// conditional operator


$pk =(1 > 5)? "true":"false";

echo $pk;


// table


$mini=["name"=>"arti","class"=>"12"];
?>


<table border="2">

<tr>

<td>name</td>
<td>class</td>


</tr>


    <td> <?php  echo $mini ['name'] ?> </td>
    <td> <?php echo $mini ['class']?> </td>

    




</table>




<!-- // comparision operator -->


<?php


$abc=10;

if ($abc != 30){

    echo "this value is true" .$abc;

}

else {

    echo "this value is false".$abc;

}




// conditional operator






// logical operator

echo "<br><br>";

$a=8;
$b=3;
$c=7;

if ( $a == $b XOR $b == $c){

    echo "yes";

}
else{
    echo "ono";
}






?>


    
</body>
</html>