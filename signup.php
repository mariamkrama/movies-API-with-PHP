<?php
if(isset($_COOKIE["usern"])){
    header("Location:welcome.php"); 
}
if(isset($_GET["user"])&& $_GET["user"] != null ){   
    setcookie("usern",$_GET["user"]); 
    header("Location:welcome.php");   
}
?>


<html>
    <head>
    <link rel="stylesheet" href="bootstrap.css">
        <style>
            input{
                width: 400px;
                height: 30;
                border-radius: 10px;
                font-style: bold;
                background-color: #0000002d;
                color: white;
                border:none ;
               
            }
            form { 
                margin-top: 140px;
                padding-top: 20px;
                background-color: #ffffff3d;
                width: 530px;
                height: 280px;
                border-radius: 20px;
            }
        
           body{
            background-color: #202020;
           }
           
        </style>
            </head>
<body><center>
<ul class="nav justify-content-center z-3" style="position: fixed;background-color: #20202077;width: 100%; ">
  <li class="nav-item"><a class="nav-link active" aria-current="page" href="index.php" style="color:#fff;">Home</a></li>
  <li class="nav-item"><a class="nav-link" href="#page"style="color:#fff;">movie</a></li>
  <li class="nav-item"><a class="nav-link" href="about.php" style="color:#fff;">About</a></li>
</ul>
<header>
<p><br></p>
    <h1 display-4  style="color:#fff;">MOVIES</h1> 
    </header>
    <form method="get" >
    
    <br><input name="user"  type="text" placeholder="username" required > <br><br>
    <input name="pass" type="email" placeholder="email" required><br><br> <br><br>
    <input name="button" type="submit" value="login" >
</form></center></body>
</html>
