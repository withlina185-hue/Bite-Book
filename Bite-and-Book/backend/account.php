<?php
$host="localhost";
$username="root";
$pass="";
$dbName="BiteBook";
$actType=$_POST["action-type"];
if($actType=="login")
    {
        $uemail=$_POST["username"];
        $password=$_POST["password"];  
    }
else if($actType=="signup")
    {
        $fname=$_POST["fname"];
        $lname=$_POST["lname"];
        $email=$_POST["email"];
        $password=$_POST["password"];
    }
$con=mysqli_connect($host,$username,$pass,$dbName);
if(!$con)
        die("Connection failed: " . mysqli_connect_error()."<br>");

?>