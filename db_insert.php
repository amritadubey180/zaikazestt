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

  <body> <div class="background-image1"></div>
  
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
$username=$_GET["username"];
$name=$_GET["name"];
$pass=$_GET["pass"];
$mono=$_GET["mono"];

$conn=mysqli_connect("localhost","root","");
mysqli_select_db($conn,"kunal_db");
$rs=mysqli_query($conn, "select name from login  where name='$name'");
$us=mysqli_query($conn, "select username from login  where username='$username'");
if ($row=mysqli_fetch_row($us))
{ 
    echo "<center><h1>Already exists username</h1>";
  
}
elseif
($rw=mysqli_fetch_row($rs))
{ 
    echo "<center><h1>Already exists an entry with this name</h1>";
}

else 
{
    $qry="insert into login(username,name,pass,mono) values('$username','$name', '$pass' ,$mono)";
    //echo $qry;
    mysqli_query($conn,$qry);
    ?>
  <center>
    <h1>Done!!</h1>
    <p>
   <big> <big>  Thanks for Registering in ZaikaZest </big> </big>
   <h4> write your recipe <a href="add.html" >here</a> </h4>
   <h4> Or go to <a href="index.html" >home</a> </h4>
<?php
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