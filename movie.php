<?php $url = file_get_contents("movies.json"); 
$movies = json_decode($url);
session_start();
if (isset($_POST["btn"])&&$_POST["search"]!=null){
  $name = $_POST["search"];

 } 
elseif(isset($_COOKIE["name"])&&$_COOKIE["name"]!=null ){   
    $name = $_COOKIE["name"];
     // echo $_COOKIE["mo"];
 }
 
 ?>

<html>
<head>
        <link rel="stylesheet" href="bootstrap.css">
        <style>
          span{
            color: #808099;
          }
        </style>
       
    </head>    
    <body style="background-color: #202020; color:#fff;" id="page">
    <center>          
      <!-- make option list -->
        <ul class="nav justify-content-center z-3" style="position: fixed;background-color: #20202077;width: 100%; ">
  <li class="nav-item"><a class="nav-link active" aria-current="page" href="index.php" style="color:#fff;">Home</a></li>
  <li class="nav-item"><a class="nav-link" href="movies.php"style="color:#fff;">movies</a></li>
  <li class="nav-item"><a class="nav-link" href="about.php" style="color:#fff;">My list</a></li>
</ul>
<p><br></p>
<!-- make search form  -->
 <form method="post">
  <input type="text" class="form-control" placeholder="Search ..." name="search" style="width:500px">
 <input type="submit" class="btn btn-secondary"  name="btn" value="Search" style="margin-top:-39px; margin-left:600px" >
 </form>
<br><br>
    
    <?php
    //display a movie...
    $found=0;
    foreach ($movies as $movie){
        if ($movie->title == $name){
          $found=1;
    ?>
<h1 display-4 ><?=$name?></h1> 
<br>
<form method="post" >
<table cellSpacing ="8" border="1" style="width: 1200px;text-align:left;">
 <td style="margin-right: 100px;width: 550px;">
<img src="<?= $movie->poster?>"  alt="..." style="height:600px;width:500px;"> 
 </td>
 <td>
 <p ><span>Genre:</span></p>
    <?php
     foreach ( $movie->genre as $genre ){
    ?>
     <p >-<small><?= $genre?></small></p>
     <?php
     }?>
        <p > <span>Country: </span><?= $movie->country?></p>
        <p > <span>Language: </span><?= $movie->language?></p>
       <p > <span>Year: </span><?= $movie->year?></p>
       <p > <span>Plot: </span><?= $movie->plot?></p>
       <p ><span>Actors:</span> </p>
    <?php
     foreach ( $movie->actors as $actor ){
    ?>
     <p >-<small><?= $actor?></small></p>
     <?php
     }?>
     <p  > <span>Director:</span> <?= $movie->director?></p>
     <p > <span>Production: </span><?= $movie->production?></p>
     <p > <span>Box Office: </span><?= $movie->boxOffice?></p>
     <p > <span>Awards: </span><?= $movie->awards?></p>
     <p > <span>Raiting:</span>  <?= $movie->rating?></p>
     <p > <span>Website: </span><a href="<?= $movie->website?>"> <?= $movie->website?></a></p>
     <input type="hidden" name= "name" value="<?=$movie->title?>">
     <a href="<?= $movie->trailer?>"><button type="button" class="btn btn-secondary" style="width: 100px;height: 40px;">PLAY</button></a>
  <input type="submit" name="favorite" class="btn btn-secondary" style="width: 100px;height: 40px;" value="Later">
</td> </table>
<br></form>
<?php
 }      
}
if(isset($_POST["favorite"])&& $_POST["name"]!= null){
  $found=0;
if(isset ($_SESSION["later"])){
$myList= $_SESSION["later"];
foreach ($myList as $list){
  if($list ==$_POST["name"]){
  $found++;
}
}if($found==0){
$myList[]=  $_POST["name"];} 
}else{
$myList=array($_POST["name"]);        
}    
$_SESSION["later"]=$myList;
var_dump($myList);
}
?>
<h1 display-4 ><?=$found==0?"Not found":"";?></h1> 
   
</center>
    </body>
</html>