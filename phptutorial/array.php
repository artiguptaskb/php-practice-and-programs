<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>


<?php

// boolean data type
$gender="male";

var_dump($gender=="maledf");



// assocative array

$array=["name"=>"arti","course"=>"webdesign","roll"=>"30"];
print_r($array["name"]);


// indext array

$arti=["arti","shivani"];
echo "<br> <br>";
print_r ($arti);

$a=10;
$b=30;
$a.=$b;


echo $a;



// multi diemencial arrray


echo "<br><br>";


$xyz=[

    ['mobile','iphone',15000],
    ['juice','mango',100],
    ['company','shift',200000],
]

?>


<table border="3">

<tr>

<td>name</td>
<td>company</td>
<td>price</td>
</tr>



<tr>


<td> <?php   echo $xyz[0][0]?> </td>

<td> <?php   echo $xyz[0][1]?> </td>

<td> <?php   echo $xyz[0][2]?> </td>
</tr>






<tr>


<td> <?php   echo $xyz[1][0]?> </td>

<td> <?php   echo $xyz[1][1]?> </td>

<td> <?php   echo $xyz[1][2]?> </td>
</tr>


<tr>


<td> <?php   echo $xyz[2][0]?> </td>

<td> <?php   echo $xyz[2][1]?> </td>

<td> <?php   echo $xyz[2][2]?> </td>
</tr>
</table>



<!-- index array -->


<!-- ko index number se print krbana -->


<?php 

echo "<br><br>";


$array=["name", "12"];


?>


<table border="2">

<tr>
    <td>name</td>
    <td>class</td>
</tr>


<tr>
    <td><?php  echo $array [0]?></td>
    <td><?php  echo $array [1]?></td>
    
   
</tr>


</table>










    
</body>
</html>