<?php
$host="localhost";
$username="root";
$password="";
$dbName="BiteBook";
$con=mysqli_connect($host,$username,$password,$dbName);
if(!$con)
    die("Connection failed: " . mysqli_connect_error()."<br>");

?>
<!DOCTYPE html>
<html lang="en">
<head>
<style>
  table {
    border-collapse: collapse;
    width: 100%;
    border: 1px solid #542d29c4;
    font-family: 'Playfair Display', serif;
    color: #381d1a;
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
    font-size: 40px;margin-top:10px;margin-bottom:10px;">Welcome to the Admin Page</h2>
<div style="width:90%;min-height:300px;display:flex;flex-direction:column;justify-content:flex-start;align-items:center;background-color:white;border:2px solid rgba(84, 45, 41, 0.55);border-radius:10px;margin-top:20px;padding:24px;box-sizing:border-box;margin:20px auto;">
    <div style="width:90%;text-align:left;margin-bottom:16px;margin: top 5px;">
        <h4 style="font-family:'Playfair Display',serif;font-weight:bold;font-size:30px;color:#542D29;margin:0 0 5px 0;">Reservations for today</h4>
        <p style="font-family:'Playfair Display',serif;font-size:18px;color:#542D29;margin:0;opacity:0.85;">You can view all reservations for today in the table below.</p>
    </div>
<table style="width: 90%;height: 50%;text-align: center;">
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
<div style="display:flex; gap:20px; width:90%; align-items:stretch;margin:20px auto;">
    <div style="flex:1; background:#fff; border:2px solid rgba(84, 45, 41, 0.55); border-radius:10px; padding:20px;height:400px; margin-top:20px;">
        
    </div>

    <div style="flex:1; background:#fff; border:2px solid rgba(84, 45, 41, 0.55); border-radius:10px; padding:20px;height:400px;margin-top:20px">
    </div>
</div>
    
</table>
</div>
</body>
 </html>
