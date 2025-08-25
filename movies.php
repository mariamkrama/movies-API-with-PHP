<?php $url = file_get_contents("movies.json");
$movies = json_decode($url);
session_start(); //session_destroy(); ?>

<html>

<head>
  <link rel="stylesheet" href="bootstrap.css">
  <style>
    .img:hover {
      transform: scale(1.2);
    }

    /* .movie:hover{transform: scale(0.9);} */
    span {
      color: #808099;
    }
  </style>

</head>

<body style="background-color: #202020; color:#fff;" id="page">
  <center>
    <!-- make option list -->
    <ul class="nav justify-content-center z-3" style="position: fixed;background-color: #20202077;width: 100%; ">
      <li class="nav-item"><a class="nav-link active" aria-current="page" href="index.php" style="color:#fff;">Home</a>
      </li>
      <li class="nav-item"><a class="nav-link" href="#page" style="color:#fff;">movie</a></li>
      <li class="nav-item"><a class="nav-link" href="about.php" style="color:#fff;">My list</a></li>
    </ul>
    <header>
      <p><br></p>
      <!-- <h1 display-4 >MOVIES</h1>  -->
      <div><img src="movies.jpg" class="card-img-top" alt="..." style="height:390px ;opacity: 0.7;"></div>
      <br>
      <hr />
    </header><br><br>

    <div style="background-color:#ffffff2c;margin-left:20px; width:1190px">
      <div class="row">
        <?php
        $x = rand(0, 15);
        for ($i = $x; $i < $x + 5; $i++) {
          ?>
          <div class=" col-3" style="width: 230px;height: 250px; margin:4px; ">
            <a href="<?= $movies[$i]->trailer ?>"><img src="<?= $movies[$i]->poster ?>" class="card-img-top img" alt="..."
                style="width: 230px;height: 250px;"> </a>
          </div>
        <?php
        } ?>

      </div>
    </div><br><br>
    <!-- make search form  -->
    <input type="text" class="form-control" placeholder="Search ..." id="search" style="width:500px" onkeyup="search()">

    <br><br>
    <main style="margin-left:50px;">
      <div class=" row ms-3 gap-3">
        <?php
        foreach ($movies as $movie) {
          ?>
          <div class="card col-3 movie" style="width: 17rem; height:43rem;background-color:#ffffff2c;color:#fff;">
            <img src="<?= $movie->poster ?>" class="card-img-top mt-3" alt="..." style="height:250px ;">
            <div class="card-body">
              <h5 class="card-title" style="color: #808099;"><?= $movie->title ?></h5>
              <p class="card-text"><span>Genre:</span></p>
              <p class="card-text">
                <?php
                foreach ($movie->genre as $genre) {
                  ?>
                  <small><?= $genre . ", "; ?></small>
                  <?php
                }
                ?>
              </p>
              <p class="card-text"><span>Actors:</span></p>
              <p class="card-text">
                <?php
                foreach ($movie->actors as $actor) {
                  ?>
                  <small><?= $actor . ", " ?></small>
                  <?php
                }
                ?>
              </p>
              <p class="card-text"><span> Director:</span> <?= $movie->director ?></p>
              <p class="card-text"> <span>Box Office: </span><?= $movie->boxOffice ?></p>
              <p class="card-text"> <span>Raiting: </span><?= $movie->rating ?></p>
              <form method="post">
                <input type="hidden" name="name" value="<?= $movie->title ?>">
                <input type="submit" name="ok" class="btn btn-secondary" value="More">
                <input type="submit" name="favorite" class="btn btn-secondary" value="Later">
              </form>
              <?php
              if (isset($_POST["ok"])) {
                setcookie("name", $_POST["name"]);
                header("Location:movie.php");
              }


              ?>
            </div>
          </div>
          <br>
          <?php
        }
        if (isset($_POST["favorite"]) && $_POST["name"] != null) {
          $found = 0;
          if (isset($_SESSION["later"])) {
            $myList = $_SESSION["later"];
            foreach ($myList as $list) {
              if ($list == $_POST["name"]) {
                $found++;
              }
            }
            if ($found == 0) {
              $myList[] = $_POST["name"];
            }
          } else {
            $myList = array($_POST["name"]);
          }
          $_SESSION["later"] = $myList;
          var_dump($myList);
        }
        ?>
      </div>
    </main>
    <br><br>
  </center>
  <script>
    function search() {
      let filter = document.getElementById('search').value.toUpperCase();
      let item = document.querySelectorAll('.card');
      let show = document.getElementsByTagName('h5');
      for (var i = 0; i < show.length; i++) {
        let a = item[i].getElementsByTagName('h5')[0];
        let value = a.innerHTML || a.innerText || a.textContent;
        if (value.toUpperCase().indexOf(filter) > -1) {
          item[i].style.display = "";
        } else {
          item[i].style.display = "none";
        }
      }
    }
  </script>
</body>

</html>