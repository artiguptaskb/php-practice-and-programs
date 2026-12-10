<?php
include "config.php";

$tittle=$_POST['tittle'];
$desc=$_POST['desc'];
 $sql="INSERT INTO `card`(`id`, `heading`, `desc`) VALUES (NULL,'$tittle','$desc')";
if($result=mysqli_query($con,$sql)){
    echo "true";
}
else{
    echo "false";
}
// echo "<script>alert('data has been insert successfully');.winodw.href='index.php'</script>";

?>