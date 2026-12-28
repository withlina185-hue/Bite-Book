<?php
$host="localhost";
$username="root";
$password="";
$dbName="BiteBook";
$con=mysqli_connect($host,$username,$password,$dbName);
if(!$con)
    die("Connection failed: " . mysqli_connect_error()."<br>");
$q1="SELECT * FROM ";

?>
<!DOCTYPE html>
<html lang="en">
<head>
<style>
  table {
    border-collapse: collapse;
    width: 100%;
    border: 1px solid #542D29;
    border-radius: 10px;
}
th, td {
    border: 1px solid #542D29;
    padding: 10px;
    text-align: left;
}
  </style>
    <title> Home - Bite & Book</title><!--Ghazal Radideh-->
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&family=DM+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/navstyle.css">
</head>
<body>
    <!--Navigation section-->
 <header>
  <a href="home.php"><img src="image/logo2.jpg" alt="Logo" style="width:80px;height:80px"></a>
 
  <nav>
    <a href="login.php">Logout</a> 
    <a href="admin.php" class="active">Admin</a>
  </nav>
 </header>
<h2 style="margin-left: 20px;color:#542D29;
    font-family: 'Playfair Display', serif;
    font-weight: 20px;
    font-size: 40px;">Welcome to the Admin Page</h2>
<div style="width:100%;height: 250px;display: flex;justify-content: center;align-items: center;background-color:white;border:2px solid #542D29;border-radius: 10px;margin-top: 20px;">
<table style="width: 90%;height: 80%;text-align: center;">
    <tr>
        
        <th >First Name</th>
        <th >Last Name</th>
        <th >Email</th>
        <th>Action</th>
    </tr>
    <?php
    $q1="SELECT * FROM Account";
    $result=mysqli_query($con,$q1);
    while($row=mysqli_fetch_assoc($result)){
        echo "<tr>";
        echo "<td>".$row['fname']."</td>";
        echo "<td>".$row['lname']."</td>";
        echo "<td>".$row['email']."</td>";
        echo "</tr>";
    }
    ?>
</table>
</div>
</body>
 </html>
