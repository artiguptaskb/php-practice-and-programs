<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    

  
    date_default_timezone_set("asia/calcutta");

    echo date("d-m-Y  H:i:s");




    // function

    // echo "<br><br>";


    // $abc="abcd12345";

    // echo str_replace("abc","",$abc);  


    // es funtion ka use value ko replce krne k liye krte h


   

    // $arti="aai00001";
    // $a=str_replace("sim","",$arti);
    // $a++;

    // $simran= str_replace($a,0,5, STR_PAD_LEFT);

    // echo $simran;



//     $abc="hellow world seeta ram";
// echo substr($abc,7,-4);

//  es ka use becch mai se kisi bhi chractor ko uthane k liye hota 

    echo "<br><br>";



    $mobile=7571808631;
    $name="arti";

    $x= substr($mobile,4);
    $y= substr($name,0,4);

    $google =$y.$x;

    echo $google;

    ?>
</body>
</html>