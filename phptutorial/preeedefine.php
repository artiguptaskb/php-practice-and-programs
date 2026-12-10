


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>


<!-- preedefine funtion  -->

    <!-- string function -->

     <!-- number function -->

    <!-- math function -->




<?php 



// string function



$abc="Arti  gupta";

// echo strlen($abc); 

// YE STRING K NUMBER KO COUNT KRK DETA H

// echo str_replace("i","W",$abc); 

    // ye value mo replace krta h capital hoga to capital se small h to small se
// means variable or echo mai jo value h dono same honi caiye

// echo str_ireplace("R","X",$abc);

//  ye  function capital ho ya variable name k under dono se kam krega


// echo strtoupper($abc);

// ye function all capital krta h



// echo strtolower($abc);


// ye funtion all word ko smalll mtlab lower case krta 



// echo ucwords($abc);


// to used for all  multiple word  k first  letter   ko capital krega 

// echo ucfirst($abc);


// to used for all  multiple  word  mai   first word k first letter  ko capital krega 


// $a="gopal arti gupta";


// echo strtoupper($a);




// number function


"<br><br>";





//  string
 

$x="arti";

var_dump (is_string($x));


 echo"<br><br>";

//  integer

$x=20;

var_dump (is_int($x));



echo"<br><br>";

//  float value


$x=20.30;

var_dump (is_float($x));


echo"<br><br>";




// math function



echo pi();
echo"<br><br>";
echo abs(-230);
echo"<br><br>";
echo sqrt(25);
echo"<br><br>";

echo rand(1,5);
echo"<br><br>";
echo round(30.49);








// math funtion end





echo"<br><br>";

$array=[

    ['laptop' ,'apple', 3000],
    ['phone', 'mi', 4000]
];

?>


<table border="3">

<tr>


<td>name</td>
<td>company</td>
<td>price</td>
</tr>



<tr>


<td> <?php    echo $array [0][0] ?></td>
<td> <?php    echo  $array[0][1] ?>  </td>
<td> <?php    echo  $array[0][2] ?>  </td>
</tr>



<tr>


<td> <?php    echo $array [1][0] ?></td>
<td> <?php    echo  $array[1][1] ?>  </td>
<td> <?php    echo  $array[1][2] ?>  </td>
</tr>
</table>
























    
</body>
</html>

