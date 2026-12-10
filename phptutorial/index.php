<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php


// echo " <h1>hello</h1>"

$name="arti   "; //string
$age=30; //integer
$marks=31.34; //float
$married=true; //boolean


echo "my name is ". $name;


echo " <br> my age is ".$age;

echo " <br> my marks ".$marks;

echo " <br> my marks ".$married; 

echo "<br><br>";

var_dump($married) . "<br>";

?>


<?php
echo"<br> hello world "
?>

<?php

 include "about.php";

 $arti =" <h2>welcpme</h2>";

 print"$arti";




 $my=["arti","gopla","silha","fjkldjfl","jhsjkhjk"];

 print_r ($my);



 $arti=[" <br><br>arti","gopla","siljha","deriop","fguyfuyf"];

 print_r ($arti);



 $deepu=[". <br><br>arti","rikha","hyuip","erti","opioie","jhgjgj",];

 print_r($deepu);
 
?>
<!-- jgjgjgjgj -->


<!-- arithmetic perator -->

<?php

$hindi=3;
$arti=--$hindi;
$english=2;
$total=($hindi*$english);
echo"$arti";


?>


<!-- assignment operator -->

<?php


$arti=40;
$godi=30;

echo"<br> <br><br><br>";
echo$arti+=$godi;
?>

<!-- comperation operator -->

<?php

$add=30;
$akg=2;

echo$add==$akg;

?>














</body>
</html>