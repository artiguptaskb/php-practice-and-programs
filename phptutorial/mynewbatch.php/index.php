<?php


if($_POST['username']!= "and" $_POST['password']!=""){

    echo "mynewbatch.php";
    echo $_POST['username'];
    echo $_POST['password'];

}

else{
    header("location:index.php");
}




?>