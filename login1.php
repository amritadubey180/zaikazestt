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

  <body>
  <div class="background-image2"></div>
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
        <div class="background-image"></div>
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
<p>&nbsp;
<p>&nbsp;
<center>
    
    <div class="background-image1"></div>
<?php
if (isset($_GET["abc"]))
{
$s=$_GET["abc"];
if (strcmp($s,"")!=0)
{
if(strcmp($s, "inv")==0)
 {
echo "<font color=red>Invalid login credentials!!</font><br><br>";
 }

if (strcmp($s, "bahar")==0)
{
echo "<font color=blue>Thank You</font><br><br>";
}
}
}
?>
<form method=get action=login2.php> 
<h1> Welcome to ZaikaZest</h1>
    <table border=1 width=32% bordercolor=#000055 style='border-collapse:collapse'>

<tr>

<th bgcolor=#918151><font color=white> LOGIN HERE


<tr>

<td>

<table border=0 align=center width=82%>

<tr><td>&nbsp;

<tr>

<td>Username <td><input type=text name=username>

<tr>

<td>Password: <td><input type=password name=pass>

<tr><td>&nbsp; 

<tr>

<td align=center colspan=2><input type=submit value=Login>

<tr><td>&nbsp;

</table>
<h4> <center> Not Registered?  <a href="signup.html"> create an account </a></h4>
</table>
<!-- Footer Section -->
<section id="footer">
      <div class="container">
        
        <div class="footer_2 text-center clearfix">
          <p> <center> &copy; 2024 Zaikazest. All Rights Reserved | Design by Kunal Amrita Aasma</p>
        </div>
      </div>
    </section>