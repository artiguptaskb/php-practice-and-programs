<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</head>
<style>
    @import url(style.css);
</style>
<body>
    <?php
    include "config.php";
    ?>


<div class="show">

</div>

<!-- card form -->
<div class="">
  <h2> CARD FORM</h2>
  <form class="" method="post">
    <div class="user-box">
      <input type="text" name="tittle" id="tittle" required="">
      <label>Tittle</label>
    </div>
    <div class="user-box">
      <input type="text" name="desc" id="desc" required="">
      <label>Description</label>
    </div>

      <input type="submit" name="submit" id="submit" class="btn btn-danger">
  </form>
</div>
<!-- card form -->

<script>

    $("#submit").on("click",function(e){
       e.preventDefault();
       var tittle=$("#tittle").val();
       var desc=$("#desc").val();
       $.ajax({
        url:"insert.php",
        type:"post",
        data:{tittle:tittle,desc:desc},
        success:function(data){
        if(data="true"){
            $(".enform").trigger("reset");
            alert("data has been insert");
            abc();
        }
        else{
            alert("enter correct details");
        }
    }
    
        
       })
       

    })
    $(document).on("click",".next",function(){
    var id=$(this).data('id');
    $.ajax({
        url:"fetch.php",
        type:"POST",
        data:{pageno:id},
        success:function(nextpage){
            $(".show").html(nextpage);

        }
    })
});
$("#submit").on("click",function(){
    $.ajax({
        url:"fetch.php",
        type:"POST",
        success:function(data){
            $(".show").html(data);
        }
    })
})
function abc(){
    $.ajax({
        url:"fetch.php",
        type:"POST",
        success:function(data){
            $(".show").html(data);
        }
    })
}
abc();



</script>








    
</body>
</html>