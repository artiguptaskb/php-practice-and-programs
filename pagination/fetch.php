<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<?php
include "links.php";
include "config.php";
if(isset($_POST['pageno'])){
  $pageno=ceil($_POST['pageno']/15);
}
else{
  $pageno=1;
}
$pagelimit=5;
$start=($pageno-1)*5+15;
$endpage=14+($pagelimit*$pageno);
$sql="SELECT * FROM `card` WHERE  `id` BETWEEN $start AND $endpage";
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
  
        <input type='hidden' {$value["id"]}>
    <h5 class='card-title'>{$value["heading"]}</h5>
    <p class='card-text'>.{$value["desc"]}</p>
    <a href='#' class='btn btn-primary'>Go somewhere</a>
  </div>
</div>
    ";
}


$output.='<nav aria-label="Page navigation example" id="pagination">
<ul class="pagination">';

for($i=1;  $i<=$pageno;  $i++){
if($i == $pageno){
$class_name="active";
}else{
$class_name="";
}
$output .= "<li class='page-item {$class_name}'><a class='page-link' href='' id='{$i}'>{$i}</a></li>";


}
$output.='</ul>
</nav>';

$output.="</div>";




// $output.="<input class='btn btn-primary next' data-id='{$endpage}' value='Next'>";

echo $output;


?>