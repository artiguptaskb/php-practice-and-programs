<?php
include "links.php";
include "config.php";


$id=$_POST["id"];
$id++;
$end=$id+3;
$sql="SELECT * FROM `card` WHERE  `id` BETWEEN  $id AND $end";
$result=mysqli_query($con,$sql);
$output="";

$output.="<div class='row g-0 ms-5 p-3'>";

$id=0;
while($value=mysqli_fetch_assoc($result)){
    $id++;
    $output.="
    <div class='card mt-4' style='width: 18rem;'>
        <img class='card-img-top' src='https://avatars.mds.yandex.net/i?id=6961b87a265e8225a026f868c3071242f778f2da-4568513-images-thumbs&n=13' alt='Card image cap'>
        <div class='card-body'>
            <input type='hidden' value='{$value["id"]}'>
            <h5 class='card-title'>{$value["heading"]}</h5>
            <p class='card-text'>{$value["desc"]}</p>
            <a href='#' class='btn btn-primary'>Go somewhere</a>
        </div>
    </div>
    ";
}

$output.="</div>"; // Changed </row> to </div>

$output.="<input class='btn btn-primary next' data-id='{$end}' value='Next'>";

echo $output;
?>
