<?php
session_start();
$con=mysqli_connect("localhost","root","","BiteBook");
if(!$con)
    die("Connection failed: " . mysqli_connect_error());

if(!isset($_SESSION["account_id"]))
{
    header("Location: login.php");
    exit;
}
$res="";

if($_SERVER["REQUEST_METHOD"]=="POST" && !empty($_POST["grams"]))
{
    $account=(int)$_SESSION["account_id"];
    $type=$_POST["meal-type"];
    if($type!="Bowl" && $type!="Salad" && $type!="Sandwich")
        die("Wrong meal type");

    $weight=0;
    $total=0;
    foreach($_POST["grams"] as $id => $grams)     // احسبي الوزن والسعر
    {
        $id=(int)$id;
        $grams=(int)$grams;
        $result=mysqli_query($con,"SELECT price_per_100g FROM Ingredient WHERE ingredient_id=$id");
        $rows=mysqli_fetch_assoc($result);
        $weight=$weight+$grams;
        $total=$total+$rows["price_per_100g"]*$grams/100;
    }

    $q1="INSERT INTO Custom_Meal (account_id,meal_type,total_weight,total_price) VALUES ($account,'$type',$weight,$total)";
    if(!mysqli_query($con,$q1))
        die("error".mysqli_error($con));
    $meal_id=mysqli_insert_id($con);              // رقم الوجبة الجديدة

    foreach($_POST["grams"] as $id => $grams)     // احفظي مكوناتها
    {
        $id=(int)$id;
        $grams=(int)$grams;
        mysqli_query($con,"INSERT INTO Meal_Ingredient (meal_id,ingredient_id,weight_grams) VALUES ($meal_id,$id,$grams)");
    }

    mysqli_query($con,"INSERT INTO Orders (account_id,total_price) VALUES ($account,$total)");
    $order_id=mysqli_insert_id($con);
    mysqli_query($con,"INSERT INTO Order_Custom_Meal (order_id,meal_id,unit_price) VALUES ($order_id,$meal_id,$total)");
    $res="Your order was saved!";
}



$ingredientRows=[];
$result=mysqli_query($con,"SELECT * FROM Ingredient");
while($rows=mysqli_fetch_assoc($result))
{
    $ingredientRows[]=[$rows["name"], $rows["category"], $rows["price_per_100g"]*100,
        $rows["calories_per_100g"]*1, $rows["protein_per_100g"]*1,
        $rows["carbs_per_100g"]*1, $rows["fat_per_100g"]*1, $rows["ingredient_id"]*1];
}
?>


<!doctype html>
<html lang="en">
<head>
  
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Build Your Meal - Bite & Book</title><!--Noor Aiman-->
  <link rel="stylesheet" href="css/bite-pages.css">
  <link rel="stylesheet" href="css/bite-responsive.css">
  <link rel="stylesheet" href="css/navstyle.css">
  <script>const ingredientRows = <?php echo json_encode($ingredientRows); ?>;</script>
  <script src="js/build-meal.js" defer></script>
</head>
<body class="bite-pages">
  <!--Navigation section-->
  <header>
      <a href="home.php" ><img src="image/logo2.jpg" alt="Logo" style="width:80px;height:80px"></a>
      <nav>
        <a href="home.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="build-meal.php" class="active">Build Meal</a>
        <a href="reservation.php">Reserve Table</a>
        <a href="subscription.php">Subscription</a>
        <a href="about.php">About</a>
        <a href="login.php">Login</a>
        <a href="account.php">My Account</a>
      </nav>
  </header>
  <main class="bite-main">
    <div class="page-heading">
      <div><p class="eyebrow">Build Your Meal</p><h1>Make it exactly yours.</h1><p>Choose your ingredients, control every gram, and see the nutrition update as you build.</p></div>
      <ol class="steps"><li>Meal type</li><li>Ingredients</li><li>Review</li></ol>
    </div>
    <div class="builder-grid">
      <div class="builder-controls">
        <section class="panel"><div class="step-title"><span>1</span><div><h2>Choose your meal type</h2><p>Pick the foundation for your meal.</p></div></div>
          <fieldset class="meal-types" aria-label="Meal type">
            <label><input type="radio" name="meal-type" value="Bowl" checked><strong>Bowl</strong><small>Warm & hearty</small></label>
            <label><input type="radio" name="meal-type" value="Salad"><strong>Salad</strong><small>Fresh & crisp</small></label>
            <label><input type="radio" name="meal-type" value="Sandwich"><strong>Sandwich</strong><small>Handheld favorite</small></label>
          </fieldset>
        </section>
        <section class="panel"><div class="step-title"><span>2</span><div><h2>Choose your ingredients</h2><p>Select an ingredient, then adjust its weight.</p></div></div>
          <div id="categories" class="categories" aria-label="Ingredient categories"></div>
          <div id="ingredients"></div>
        </section>
      </div>
      <aside class="panel creation" aria-label="Your creation">
        <div class="card-heading"><div><p class="eyebrow">Your Creation</p><h2 id="meal-name">Custom Bowl</h2></div><button class="text-button" id="clear">Clear all</button></div>
        <div class="meal-preview"><div class="plate" id="plate" aria-hidden="true"></div><p id="weight">0 g total weight</p></div>
        <ul class="selection" id="selection"></ul>
        <h3>Nutrition estimate</h3>
        <dl class="nutrition"><div><dt>Calories</dt><dd id="calories">0 kcal</dd></div><div><dt>Protein</dt><dd id="protein">0 g</dd></div><div><dt>Carbs</dt><dd id="carbs">0 g</dd></div><div><dt>Fat</dt><dd id="fat">0 g</dd></div></dl>
        <div class="total"><span>Total</span><strong id="total" aria-live="polite">$0.00</strong></div>

    <form id="order-form" method="POST" action="build-meal.php">
    <div id="hidden-inputs"></div>
    <button type="submit" class="button add-cart" id="add-cart" disabled>Order meal</button>
    </form>
   <p><?php echo $res; ?></p>
  
        <p id="meal-status" role="status"></p>
        <a href="account.php#orders" id="view-bag" hidden>View your bag</a>
      </aside>
    </div>
  </main>
  <!--Footer section-->
  <footer style="display:flex; justify-content:space-between; align-items:center; padding:18px 40px; background:#414B36; color:#F8F5EF;">
    <span>Bite & Book</span>
    <span>Copyright © 2026 Bite & Book. All rights reserved.</span>
  </footer>
</body>
</html>
