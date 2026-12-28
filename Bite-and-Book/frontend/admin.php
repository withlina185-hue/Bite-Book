<?php
$host="localhost";
$username="root";
$password="";
$dbName="BiteBook";
$con=mysqli_connect($host,$username,$password,$dbName);
if(!$con)
    die("Connection failed: " . mysqli_connect_error()."<br>");
$ingredientMsg = "";
$dishMsg = "";
if($_SERVER['REQUEST_METHOD'] == 'POST') 
    {
        $actType = $_POST['action_type'];
        if ($actType == 'add_ingredient')
        {
            $name = $_POST['name'];
            $category = $_POST['category'];
            $price_per_100g = $_POST['price_per_100g'];
            $protein_per_100g = $_POST['protein_per_100g'];
            $Carbs_per_100g = $_POST['Carbs_per_100g'];
            $calories_per_100g = $_POST['calories_per_100g'];
            $fat_per_100g = $_POST['fat_per_100g'];
            $q0="SELECT name FROM ingredient WHERE name='$name'";
            $result=mysqli_query($con,$q0);
            if(!$result) 
                {
                    echo "Error: " . mysqli_error($con);
                } 
            else 
                {
                    if(mysqli_num_rows($result) > 0) 
                        {
                            $ingredientMsg = "Ingredient already exists!";
                        } 
                    else 
                        {
                            $q1 = "INSERT INTO ingredient (name, category, price_per_100g, protein_per_100g, Carbs_per_100g, calories_per_100g, fat_per_100g) VALUES ('$name', '$category', '$price_per_100g', '$protein_per_100g', '$Carbs_per_100g', '$calories_per_100g', '$fat_per_100g')";
                            if (!mysqli_query($con, $q1)) 
                                {
                                    echo "Error: " . mysqli_error($con);
                                }
                            else 
                                {
                                    $ingredientMsg = "Ingredient added successfully!";
                                }
                        }
                }

           
        } 
        else if ($actType == 'add_dish') 
        {
            $dish = $_POST['dish'];
            $category = $_POST['category'];
            $price = $_POST['price'];
            $Protein = $_POST['Protein'];
            $Carbs = $_POST['Carbs'];
            $calories = $_POST['calories'];
            $fat = $_POST['fat'];
            $Description = $_POST['Description'];
            $dish_image = $_POST['dish_image'];
            $q0="SELECT name FROM menu WHERE name='$dish'";
            $result=mysqli_query($con,$q0);
            if(!$result)
                {
                    echo "Error: " . mysqli_error($con);
                }
            else
                {
                    if(mysqli_num_rows($result) > 0) 
                        {
                            $dishMsg = "Dish already exists!";
                        } 
                    else 
                        {

                    $q1 = "INSERT INTO menu (name, category, price, protein, Carbs,fat,calories, description, image) VALUES ('$dish', '$category', '$price', '$Protein', '$Carbs', '$fat', '$calories', '$Description', '$dish_image')";
                    if (!mysqli_query($con, $q1)) 
                        {
                            echo "Error: " . mysqli_error($con);
                        } 
                    else 
                        {
                            $dishMsg = "Dish added successfully!";
                        }
                    
                        }
                   
                }
        }
    }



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
        
        <th >ID</th>
        <th >Time</th>
        <th >Number of Guests</th>
        <th>Status</th>
        <th>Pre-Choice</th>
    </tr>
    <?php
    $q1="SELECT res_id,res_time,status,guest_number,pre_choice FROM Reservation WHERE res_date = CURDATE()";
    $result=mysqli_query($con,$q1);
    while($row=mysqli_fetch_assoc($result)){
        echo "<tr>";
        echo "<td>".$row['res_id']."</td>";
        echo "<td>".$row['res_time']."</td>";
        echo "<td>".$row['guest_number']."</td>";
        echo "<td>".$row['status']."</td>";
        echo "<td>".$row['pre_choice']."</td>";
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
                <label for="name" style="font-size:16px; margin-bottom:6px;">Ingredient Name</label>
                <input type="text" id="name" name="name" required style="width:100%; height:36px; border-radius:6px; border:1px solid rgba(84, 45, 41, 0.55); background-color:#FAF8F3; font-family:'DM Sans', sans-serif; font-size:14px; padding:0 10px; box-sizing:border-box;">
            </div>

            <div style="flex:1; display:flex; flex-direction:column;">
                <label for="category" style="font-size:16px; margin-bottom:6px;">Category</label>
                <select id="category" name="category" required style="width:100%; height:36px; border-radius:6px; border:1px solid rgba(84, 45, 41, 0.55); background-color:#FAF8F3; font-family:'DM Sans', sans-serif; font-size:14px; padding:0 10px; color:rgba(84, 45, 41, 0.95); box-sizing:border-box;">
                    <option value="" disabled selected>Select category</option>
                    <option value="protein">Protein</option>
                    <option value="Carbohydrates">Carbohydrates</option>
                    <option value="Vegetables">Vegetables</option>
                    <option value="Extras">Extras</option>
                    <option value="sauces">Sauces & Spices</option>
                </select>
            </div>
        </div>

        <div style="display:flex; gap:14px; margin-bottom:14px;">
            <div style="flex:1; display:flex; flex-direction:column;">
                <label for="price_per_100g" style="font-size:16px; margin-bottom:6px;">Price per 100g (JOD)</label>
                <input type="number" step="0.01" min="0" id="price_per_100g" name="price_per_100g" required style="width:100%; height:36px; border-radius:6px; border:1px solid rgba(84, 45, 41, 0.55); background-color:#FAF8F3; font-family:'DM Sans', sans-serif; font-size:14px; padding:0 10px; box-sizing:border-box;">
            </div>

            <div style="flex:1; display:flex; flex-direction:column;">
                <label for="protein_per_100g" style="font-size:16px; margin-bottom:6px;">Protein / 100g (g)</label>
                <input type="number" step="0.01" min="0" id="protein_per_100g" name="protein_per_100g" required style="width:100%; height:36px; border-radius:6px; border:1px solid rgba(84, 45, 41, 0.55); background-color:#FAF8F3; font-family:'DM Sans', sans-serif; font-size:14px; padding:0 10px; box-sizing:border-box;">
            </div>
        </div>

        <div style="display:flex; gap:14px; margin-bottom:14px;">
            <div style="flex:1; display:flex; flex-direction:column;">
                <label for="Carbs_per_100g" style="font-size:16px; margin-bottom:6px;">Carbs / 100g (g)</label>
                <input type="number" step="0.01" min="0" id="Carbs_per_100g" name="Carbs_per_100g" required style="width:100%; height:36px; border-radius:6px; border:1px solid rgba(84, 45, 41, 0.55); background-color:#FAF8F3; font-family:'DM Sans', sans-serif; font-size:14px; padding:0 10px; box-sizing:border-box;">
            </div>

            <div style="flex:1; display:flex; flex-direction:column;">
                <label for="calories_per_100g" style="font-size:16px; margin-bottom:6px;">Calories / 100g (kcal)</label>
                <input type="number" step="0.01" min="0" id="calories_per_100g" name="calories_per_100g" required style="width:100%; height:36px; border-radius:6px; border:1px solid rgba(84, 45, 41, 0.55); background-color:#FAF8F3; font-family:'DM Sans', sans-serif; font-size:14px; padding:0 10px; box-sizing:border-box;">
            </div>
        </div>

        <div style="display:flex; gap:14px; margin-bottom:18px;">
            <div style="flex:1; display:flex; flex-direction:column;">
                <label for="fat_per_100g" style="font-size:16px; margin-bottom:6px;">Fat / 100g (g)</label>
                <input type="number" step="0.01" min="0" id="fat_per_100g" name="fat_per_100g" required style="width:100%; height:36px; border-radius:6px; border:1px solid rgba(84, 45, 41, 0.55); background-color:#FAF8F3; font-family:'DM Sans', sans-serif; font-size:14px; padding:0 10px; box-sizing:border-box;">
            </div>

            <div style="flex:1;"></div>
        </div>
        <p id="ingredient-status" style="margin-bottom:10px; font-size:15px; font-weight:bold;"></p>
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
                    <label for="Protein" style="font-size:16px; margin-bottom:6px;">Protein Content (g)</label>
                    <input type="number" step="0.01" id="Protein" name="Protein" style="width:100%; height:36px; border-radius:6px; border:1px solid rgba(84, 45, 41, 0.55); background-color:#FAF8F3; font-family:'DM Sans', sans-serif; font-size:14px; padding:0 10px; box-sizing:border-box;">
                </div>
            </div>
            <div style="display:flex; gap:14px; margin-bottom:16px;">
                <div style="flex:1; display:flex; flex-direction:column;">
                    <label for="Carbs" style="font-size:16px; margin-bottom:6px;">Carbohydrates Content (g)</label>
                    <input type="number" step="0.01" id="Carbs" name="Carbs" style="width:100%; height:36px; border-radius:6px; border:1px solid rgba(84, 45, 41, 0.55); background-color:#FAF8F3; font-family:'DM Sans', sans-serif; font-size:14px; padding:0 10px; box-sizing:border-box;">
                </div>
                <div style="flex:1; display:flex; flex-direction:column;">
                <label for="calories" style="font-size:16px; margin-bottom:6px;">Calories (kcal)</label>
                <input type="number" step="0.01" id="calories" name="calories" style="width:100%; height:36px; border-radius:6px; border:1px solid rgba(84, 45, 41, 0.55); background-color:#FAF8F3; font-family:'DM Sans', sans-serif; font-size:14px; padding:0 10px; box-sizing:border-box;">
            </div>
                </div>
            <div style="display:flex; gap:14px; margin-bottom:16px;">
                <div style="flex:1; display:flex; flex-direction:column;">
                <label for="fat" style="font-size:16px; margin-bottom:6px;">Fat Content (g)</label>
                <input type="number" step="0.01" id="fat" name="fat" style="width:100%; height:36px; border-radius:6px; border:1px solid rgba(84, 45, 41, 0.55); background-color:#FAF8F3; font-family:'DM Sans', sans-serif; font-size:14px; padding:0 10px; box-sizing:border-box;">
            </div>
                <div style="flex:1; display:flex; flex-direction:column;">
                    <label for="Description" style="font-size:16px; margin-bottom:6px;">Description</label>
                    <input type="text" id="Description" name="Description" style="width:100%; height:36px; border-radius:6px; border:1px solid rgba(84, 45, 41, 0.55); background-color:#FAF8F3; font-family:'DM Sans', sans-serif; font-size:14px; padding:0 10px; box-sizing:border-box;">
                </div>
            </div>
            <div style="display:flex; flex-direction:column; margin-bottom:18px;">
            <label for="dish_image" style="font-size:16px; margin-bottom:6px;">Dish Image</label>
            <input type="text" id="dish_image" name="dish_image" style="width:100%; border-radius:6px; border:1px solid rgba(84, 45, 41, 0.55); background-color:#FAF8F3; font-family:'DM Sans', sans-serif; font-size:14px; padding:7px 10px; box-sizing:border-box; color:rgba(84, 45, 41, 0.95);">
        </div>
            <p id="dish-status" style="margin-bottom:10px; font-size:15px; font-weight:bold;"></p>
            <button type="submit" style="background-color:rgba(84, 45, 41, 0.92); color:#FAF8F3; border:none; border-radius:8px; padding:10px 20px; font-family:'DM Sans', sans-serif; font-size:14px; font-weight:bold; cursor:pointer;">Add Dish</button>
        </form>
    </div>
</div>

</div>
<div style="display:flex; gap:20px; width:90%; align-items:stretch; margin:20px auto;">
    <div style="flex:1; background:#fff; border:2px solid rgba(84, 45, 41, 0.55); border-radius:10px; padding:20px; min-height:260px; box-sizing:border-box;">
        <table style="width: 90%;height: 50%;text-align: center;">
    <tr>
        
        <th >Name</th>
        <th >Category</th>
        <th >Price per 100g</th>
        <th >Protein per 100g</th>
        <th >Carbs per 100g</th>
        <th >Calories per 100g</th>
        <th >Fat per 100g</th>
    </tr>
    <?php
    $q1="SELECT name,category,price_per_100g,protein_per_100g,Carbs_per_100g,calories_per_100g,fat_per_100g FROM ingredient";
    $result=mysqli_query($con,$q1);
    while($row=mysqli_fetch_assoc($result)){
        echo "<tr>";
        echo "<td>".$row['name']."</td>";
        echo "<td>".$row['category']."</td>";
        echo "<td>".$row['price_per_100g']."</td>";
        echo "<td>".$row['protein_per_100g']."</td>";
        echo "<td>".$row['Carbs_per_100g']."</td>";
        echo "<td>".$row['calories_per_100g']."</td>";
        echo "<td>".$row['fat_per_100g']."</td>";
        echo "</tr>";
    }
    ?>
    </table>
    </div>
    

    <div style="flex:1; background:#fff; border:2px solid rgba(84, 45, 41, 0.55); border-radius:10px; padding:20px; min-height:260px; box-sizing:border-box;">
        <table style="width: 90%;height: 50%;text-align: center;">
    <tr>
        
        <th >Name</th>
        <th >Category</th>
        <th >Price</th>
        <th >Protein</th>
        <th >Carbs</th>
        <th >Calories</th>
        <th >Fat</th>
        <th >Image url</th>
        <th >Description</th>
    </tr>
    <?php
    $q1="SELECT name,category,price,protein,Carbs,calories,fat,image,description FROM menu";
    $result=mysqli_query($con,$q1);
    while($row=mysqli_fetch_assoc($result)){
        echo "<tr>";
        echo "<td>".$row['name']."</td>";
        echo "<td>".$row['category']."</td>";
        echo "<td>".$row['price']."</td>";
        echo "<td>".$row['protein']."</td>";
        echo "<td>".$row['Carbs']."</td>";
        echo "<td>".$row['calories']."</td>";
        echo "<td>".$row['fat']."</td>";
        echo "<td>".$row['image']."</td>";
        echo "<td>".$row['description']."</td>";
        echo "</tr>";
    }
    ?>
    </table>
    </div>
</div>
<script>
    const ingredientStatus = "<?php echo $ingredientMsg; ?>";
    const dishStatus = "<?php echo $dishMsg; ?>";
    if(ingredientStatus) {
        document.getElementById('ingredient-status').textContent = ingredientStatus;
    }
    if(dishStatus) {
        document.getElementById('dish-status').textContent = dishStatus;
    }
</script>
</body>
 </html>
