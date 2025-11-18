<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Zaikazest</title>
    <link rel="stylesheet" href="a.css">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/global.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="css/font-awesome.min.css" />
    <link href="https://fonts.googleapis.com/css?family=Concert+One&display=swap" rel="stylesheet">
    
  </head>

  <body><div class="background-image2"></div>
  
    <!-- Navbar Section -->
    <nav class="navbar navbar-default">
      <div class="container-fluid">
        <div class="navbar-header page-scroll">
          <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
          <a class="navbar-brand" href="index.html">Zaikazest</a>
        </div>
        
        <!-- Navbar Links and Search -->
        <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
          <ul class="nav navbar-nav navbar-right">
            <li><a class="tag_m " href="index.html">Home</a></li>
            <li><a class="tag_m" href="breakfast.php">Breakfast</a></li>
            <li><a class="tag_m" href="lunch.php">Lunch</a></li>
            <li><a class="tag_m" href="dinner.php">Dinner</a></li>
            <li><a class="tag_m" href="snacks.php">Snacks</a></li>
            <li><a class="tag_m" href="add.html">Create Recipe</a></li>
          </ul>
          <form action="search.php" method="get" class="navbar-form navbar-right">
            <div class="input-group">
              <input type="search" id="form1" class="form-control" name="rnm" placeholder="Search">
              <span class="input-group-btn">
                <button type="submit" class="btn btn-primary">
                  <i class="fa fa-search"></i>
                </button>
              </span>
            </div>
          </form>
        </div>
      </div>
    </nav>
</body>
<?php

session_start();

$username="";

if(!isset($_SESSION["username"]))

{

echo "<center>Please do login first";

}

else

{

$username=$_SESSION ["username"];

$cnm=$_SESSION["cnm"]; echo "<h1><center>Welcome CHEF <b>$cnm</b> ($username)</h1>";
echo "<p><center><a href=add.html ><big>Create your recipe <big></a>";
echo "<p><center><a href=logout.php>SIGN OUT</a>";

}
?>
<!-- Footer Section -->
<section id="footer">
      <div class="container">
        
        <div class="footer_2 text-center clearfix">
          <p> <center> &copy; 2024 Zaikazest. All Rights Reserved | Design by Kunal Amrita Aasma</p>
        </div>
      </div>
    </section>