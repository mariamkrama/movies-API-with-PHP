<?php

//echo "<h1> WELCOME</h1>";
if(isset($_GET["btn"])&& $_GET["btn"] != null ){   
    setcookie("usern",$_GET["user"],time()-1); 
    header("Location:index.php");   
}
?>

<html>
    <head>
    <link rel="stylesheet" href="bootstrap.css">
        <style>
            input{
                width: 100px;
                height: 30;
                border-radius: 10px;
                font-style: bold;
                background-color: #0000002d;
                color: white;
                border:none ;
                margin-right: -1000px;
                margin-top: 50px;
               
            }
            body{
                background-color: #202020;
            color: #fff;
           }
           h1{
            margin-top: 100px;
            font-size: 100px;
           }
        </style>
    </head>
<body><center>
<ul class="nav justify-content-center z-3" style="position: fixed;background-color: #20202077;width: 100%; ">
  <li class="nav-item"><a class="nav-link active" aria-current="page" href="#page" style="color:#fff;">Home</a></li>
  <li class="nav-item"><a class="nav-link" href="movies.php"style="color:#fff;">movies</a></li>
  <li class="nav-item"><a class="nav-link" href="movies.php"style="color:#fff;">Series</a></li>
  <li class="nav-item"><a class="nav-link" href="movies.php"style="color:#fff;">Plays</a></li>
  <li class="nav-item"><a class="nav-link" href="movies.php"style="color:#fff;">Trends</a></li>
  <li class="nav-item"><a class="nav-link" href="about.php" style="color:#fff;">About</a></li>
</ul>
<form method="get" >
    <input name="btn" type="submit" value="log out" >
</form>
<h1> WELCOME <?=$_COOKIE["usern"]?></h1>
<br><br>
<p class="card-text display-4">Now you can watch all moives by one click </p>
<p class="card-text display-5">In Movies Website </p>

</center></body>
</html>