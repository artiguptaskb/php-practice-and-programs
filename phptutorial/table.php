<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<?php


$arti=["name" =>"shivani", "adress" =>"jasraa" ,"class" => "12"];

?>



<table border="2">

<tr>

<td>name</td>
<td>class</td>
<td>address</td>
</tr>

<td> <?php  echo $arti  ['name']  ?></td>

<td> <?php  echo $arti ['adress']?> </td>


<td> <?php   echo  $arti['class']?> </td>



</table>
    
</body>
</html>