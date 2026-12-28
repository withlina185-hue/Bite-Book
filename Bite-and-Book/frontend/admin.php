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

    <title> Home - Bite & Book</title><!--Ghazal Radideh-->
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&family=DM+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/navstyle.css">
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
p{
    font-family:'Playfair Display',serif;
    font-size:18px;
    color:#542D29;
    margin:0;
    opacity:0.85;
}
h4{
    font-family:'Playfair Display',serif;
    font-weight:bold;
    font-size:30px;
    color:#542D29;
    margin:0 0 5px 0;
    opacity:1;
}
label{
    font-family:'Playfair Display',serif;
    font-weight:bold;
    font-size:18px;
    color:#542D29;
    margin:0 0 5px 0;
}
  </style>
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
    font-weight: bold;
    font-size: 40px;margin-top:10px;margin-bottom:10px;">Welcome to the Admin Page</h2>
<div style="width:90%;min-height:300px;display:flex;flex-direction:column;justify-content:flex-start;align-items:center;background-color:white;border:2px solid rgba(84, 45, 41, 0.55);border-radius:10px;margin-top:20px;padding:24px;box-sizing:border-box;margin:20px auto;">
    <div style="width:90%;text-align:left;margin-bottom:16px;margin: top 5px;">
        <h4 >Reservations for today</h4>
        <p >You can view all reservations for today in the table below.</p>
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
<div style="display:flex; gap:20px; width:90%; align-items:stretch; margin:20px auto;">
    <div style="flex:1; background:#fff; border:2px solid rgba(84, 45, 41, 0.55); border-radius:10px; padding:20px; min-height:400px; margin-top:20px; box-sizing:border-box;">
        <h4>Adding new ingredients</h4>
        <p style="margin-bottom:18px;">Manage and add new ingredients to the inventory.</p>

        <form action="admin.php" method="POST">
            <input type="hidden" name="action_type" value="add_ingredient">

            <div style="display:flex; gap:14px; margin-bottom:14px;">
                <div style="flex:1; display:flex; flex-direction:column;">
                    <label for="ingredient" style="font-size:16px; margin-bottom:6px;">Ingredient Name</label>
                    <input type="text" id="ingredient" name="ingredient" style="width:100%; height:36px; border-radius:6px; border:1px solid rgba(84, 45, 41, 0.55); background-color:#FAF8F3; font-family:'DM Sans', sans-serif; font-size:14px; padding:0 10px; box-sizing:border-box;">
                </div>

                <div style="flex:1; display:flex; flex-direction:column;">
                    <label for="ingredient_unit" style="font-size:16px; margin-bottom:6px;">Unit / Quantity</label>
                    <input type="text" id="ingredient_unit" name="ingredient_unit" style="width:100%; height:36px; border-radius:6px; border:1px solid rgba(84, 45, 41, 0.55); background-color:#FAF8F3; font-family:'DM Sans', sans-serif; font-size:14px; padding:0 10px; box-sizing:border-box;">
                </div>
            </div>

            <button type="submit" style="background-color:rgba(84, 45, 41, 0.92); color:#FAF8F3; border:none; border-radius:8px; padding:10px 20px; font-family:'DM Sans', sans-serif; font-size:14px; font-weight:bold; cursor:pointer;">Add Ingredient</button>
        </form>
    </div>

    <div style="flex:1; background:#fff; border:2px solid rgba(84, 45, 41, 0.55); border-radius:10px; padding:20px; min-height:400px; margin-top:20px; box-sizing:border-box;">
        <h4>Adding new dishes to the menu</h4>
        <p style="margin-bottom:18px;">Create and add new dishes to the restaurant menu.</p>

        <form action="admin.php" method="POST">
            <input type="hidden" name="action_type" value="add_dish">

            <div style="display:flex; gap:14px; margin-bottom:14px;">
                <div style="flex:1; display:flex; flex-direction:column;">
                    <label for="dish" style="font-size:16px; margin-bottom:6px;">Dish Name</label>
                    <input type="text" id="dish" name="dish" style="width:100%; height:36px; border-radius:6px; border:1px solid rgba(84, 45, 41, 0.55); background-color:#FAF8F3; font-family:'DM Sans', sans-serif; font-size:14px; padding:0 10px; box-sizing:border-box;">
                </div>

                <div style="flex:1; display:flex; flex-direction:column;">
                    <label for="category" style="font-size:16px; margin-bottom:6px;">Category</label>
                    <select id="category" name="category" required style="width:100%; height:36px; border-radius:6px; border:1px solid rgba(84, 45, 41, 0.55); background-color:#FAF8F3; font-family:'DM Sans', sans-serif; font-size:14px; padding:0 10px; color:rgba(84, 45, 41, 0.95); box-sizing:border-box;">
                    <option value="" disabled selected>Select category</option>
                    <option value="main">Main Courses</option>
                    <option value="salad">Salads</option>
                    <option value="drinks">Drinks</option>
                    <option value="bowl">Bowls</option>
                    </select>                
                </div>
            </div>

            <div style="display:flex; gap:14px; margin-bottom:16px;">
                <div style="flex:1; display:flex; flex-direction:column;">
                    <label for="price" style="font-size:16px; margin-bottom:6px;">Price per 100g JOD</label>
                    <input type="number" step="0.01" id="price" name="price" style="width:100%; height:36px; border-radius:6px; border:1px solid rgba(84, 45, 41, 0.55); background-color:#FAF8F3; font-family:'DM Sans', sans-serif; font-size:14px; padding:0 10px; box-sizing:border-box;">
                </div>

                <div style="flex:1; display:flex; flex-direction:column;">
                    <label for="Protien" style="font-size:16px; margin-bottom:6px;">Protein Content (g)</label>
                    <input type="number" step="0.01" id="Protien" name="Protien" style="width:100%; height:36px; border-radius:6px; border:1px solid rgba(84, 45, 41, 0.55); background-color:#FAF8F3; font-family:'DM Sans', sans-serif; font-size:14px; padding:0 10px; box-sizing:border-box;">
                </div>
            </div>
            <div style="display:flex; gap:14px; margin-bottom:16px;">
                <div style="flex:1; display:flex; flex-direction:column;">
                    <label for="Carbs" style="font-size:16px; margin-bottom:6px;">Carbohydrates Content (g)</label>
                    <input type="number" step="0.01" id="Carbs" name="Carbs" style="width:100%; height:36px; border-radius:6px; border:1px solid rgba(84, 45, 41, 0.55); background-color:#FAF8F3; font-family:'DM Sans', sans-serif; font-size:14px; padding:0 10px; box-sizing:border-box;">
                </div>

                <div style="flex:1; display:flex; flex-direction:column;">
                    <label for="Description" style="font-size:16px; margin-bottom:6px;">Description</label>
                    <input type="text" id="Description" name="Description" style="width:100%; height:36px; border-radius:6px; border:1px solid rgba(84, 45, 41, 0.55); background-color:#FAF8F3; font-family:'DM Sans', sans-serif; font-size:14px; padding:0 10px; box-sizing:border-box;">
                </div>
            </div>
            <button type="submit" style="background-color:rgba(84, 45, 41, 0.92); color:#FAF8F3; border:none; border-radius:8px; padding:10px 20px; font-family:'DM Sans', sans-serif; font-size:14px; font-weight:bold; cursor:pointer;">Add Dish</button>
        </form>
    </div>
</div>

</div>
</body>
 </html>
