<?php
$host="localhost";
$username="root";
$password="";
$dbName="BiteBook";
$con=mysqli_connect($host,$username,$password);
if(!$con)
    die("Connection failed: " . mysqli_connect_error()."<br>");

$db="CREATE DATABASE IF NOT EXISTS BiteBook";
if(mysqli_query($con,$db))
    echo("DataBase Created successfully<br>");
else
    echo("DataBase failed".mysqli_error($con)."<br>");
mysqli_close($con);
$con=mysqli_connect($host,$username,$password,$dbName);
if(!$con)
    die("Connection failed: " . mysqli_connect_error()."<br>");
$t1="CREATE TABLE IF NOT EXISTS Account (
    account_id INT AUTO_INCREMENT PRIMARY KEY,
    fname VARCHAR(20) NOT NULL,
    lname VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('customer', 'admin') NOT NULL DEFAULT 'customer'
)";
if( !mysqli_query($con,$t1))
 echo("error".mysqli_error($con));
//Admin
//mysqli_query($con,"INSERT INTO ACCOUNT(fname,lname,email,password,role) VALUES('Laith','Ahmad','laith@admin.com','1234','admin')");
$t2="CREATE TABLE IF NOT EXISTS Menu (
menu_id INT AUTO_INCREMENT PRIMARY KEY,
name varchar(50) NOT NULL,
category varchar(50) NOT NULL,
price DECIMAL(10,2) NOT NULL DEFAULT 0,
calories INT ,
protien DECIMAL(10,1),
carbs DECIMAL(10,1),
fat DECIMAL(10,1),
image VARCHAR(255),
description TEXT
)";
if( !mysqli_query($con,$t2))
 echo("error".mysqli_error($con));
$t3 = "CREATE TABLE IF NOT EXISTS Ingredient(
    ingredient_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price_per_100g DECIMAL(10,2) NOT NULL DEFAULT 0,
    protein_per_100g DECIMAL(10,1),
    calories_per_100g DECIMAL(10,1),
    carbs_per_100g DECIMAL(10,1),
    fat_per_100g DECIMAL(10,1)
)";
if(!mysqli_query($con,$t3))
    echo("ERROR".mysqli_error($con));

?>