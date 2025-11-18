<?php
session_start();
include_once("dbconn.inc");

$username=$_GET["username"];

$pass=$_GET["pass"];

$rs=mysqli_query($conn, "select * from login where username='$username' and pass='$pass'");

if($rw=mysqli_fetch_row($rs))

{

$_SESSION["username"]=$username;

$_SESSION["cnm"]=$rw[1];

header("Location: login3.php");
}

else

{

//Query String 
header("Location: login1.php?abc=inv");

}



?>