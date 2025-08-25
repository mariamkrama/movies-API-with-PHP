<?php $url = file_get_contents("movies.json"); $movies = json_decode($url);
session_start();
if(isset($_POST["btn"])&& $_POST["btn"] != null ){   
  session_destroy();
 // header("Location:index.php");   
} ?>

<html>
<head>
        <link rel="stylesheet" href="bootstrap.css">
        <style>
          .img:hover{transform: scale(1.2);}
          input{
                width: 100px;
                height: 30;
                border-radius: 10px;
                font-style: bold;
                background-color: #0000002d;
                color: white;
                border:none ;
                margin-right: -1000px;
                /* margin-top: 50px; */
               
            }
        </style>
       
    </head>    
    <body style="background-color: #202020; color:#fff;" id="page">
        <center>
        <ul class="nav justify-content-center z-3" style="position: fixed;background-color: #20202077;width: 100%; ">
  <li class="nav-item"><a class="nav-link active" aria-current="page" href="index.php" style="color:#fff;">Home</a></li>
  <li class="nav-item"><a class="nav-link" href="movies.php"style="color:#fff;">movie</a></li>
  <li class="nav-item"><a class="nav-link" href="#page" style="color:#fff;">My list</a></li>
</ul><br>
<hr/>
    <p class="card-text display-6">MY LIST </p>
    <!-- <a href="signup.php"> Click here</a> -->
    <hr/>
    <form method="post" >
    <input name="btn" type="submit" value="Remove list" >
</form>
    <br><br>
     <div style="margin-left:20px; width:1190px">
     <div class="row">
  <?php
  if(isset($_SESSION["later"])){
    $titles=$_SESSION["later"];
   // var_dump($movies);
  foreach($titles as $title){ 
    //echo $title; 
foreach($movies as $movie){
  
  if($movie->title == $title){
  ?>
 
<div class=" col-3" style="width: 230px;height: 250px; margin:4px; ">
  <a href="<?=$movie->trailer?>"><img src="<?=$movie->poster?>" class="card-img-top img" alt="..." style="width: 230px;height: 250px;"> </a> 
</div>
<?php 
}}}}else{
  echo "<h1>No favorites</h1>";
} 
 ?>

</div></div>    
</body>
</html>