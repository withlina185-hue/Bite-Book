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

$id=(int)$_SESSION["account_id"];

$result=mysqli_query($con,"SELECT fname,lname,email FROM Account WHERE account_id=$id");
$user=mysqli_fetch_assoc($result);
$name=$user["fname"]." ".$user["lname"];

if(isset($_POST["meal_id"]))     // زر المفضلة
{
    $meal_id=(int)$_POST["meal_id"];
    mysqli_query($con,"UPDATE Custom_Meal SET is_favorite=1-is_favorite WHERE meal_id=$meal_id AND account_id=$id");
}

$orders="";
$recent="<p>No orders yet.</p>";
$favorites="";
$q0="SELECT m.meal_id,m.meal_type,m.total_weight,m.total_price,m.is_favorite,o.order_date,o.status
     FROM Orders o, Order_Custom_Meal c, Custom_Meal m
     WHERE o.order_id=c.order_id AND c.meal_id=m.meal_id AND o.account_id=$id
     ORDER BY o.order_id DESC";
$result=mysqli_query($con,$q0);
while($rows=mysqli_fetch_assoc($result))
{
    $meal="Custom ".$rows["meal_type"]." · ".$rows["total_weight"]." g";
    if($orders=="")
        $recent="<h3>$meal</h3><p>".$rows["order_date"]."</p><strong>".$rows["total_price"]." JOD</strong>";
    $orders.="<p>$meal · ".$rows["total_price"]." JOD · ".$rows["status"]."</p>"
        ."<form method='post' action='account.php#orders'><button class='text-button' name='meal_id' value='".$rows["meal_id"]."'>"
        .($rows["is_favorite"]==1 ? "★ Remove favorite" : "☆ Add to favorites")."</button></form>";
    if($rows["is_favorite"]==1)
        $favorites.="<a href='build-meal.php?type=".$rows["meal_type"]."'>$meal →</a>";
}
if($orders=="")
    $orders="<p>No orders yet.</p>";
if($favorites=="")
    $favorites="<p>No favorite meals yet.</p>";

$reservations="";
$next="No upcoming reservation";
$result=mysqli_query($con,"SELECT res_date,res_time,guest_number FROM Reservation WHERE account_id=$id AND res_date>=CURDATE() AND status<>'cancelled' ORDER BY res_date,res_time");
while($rows=mysqli_fetch_assoc($result))
{
    $text=$rows["res_date"]." at ".$rows["res_time"]." · Table for ".$rows["guest_number"];
    if($reservations=="")
        $next=$text;
    $reservations.="<p>$text</p>";
}
if($reservations=="")
    $reservations="<p>No upcoming reservation.</p>";

$plan="<p>No active plan.</p>";
$result=mysqli_query($con,"SELECT plan_type,meals_total,meals_remaining FROM Subscription WHERE account_id=$id AND end_date>=CURDATE()");
if($rows=mysqli_fetch_assoc($result))
    $plan="<span class='plan'>".htmlspecialchars($rows["plan_type"])."</span><p><strong class='large'>".$rows["meals_remaining"]."</strong> meals remaining</p><progress value='".$rows["meals_remaining"]."' max='".$rows["meals_total"]."'></progress>";
?>


<!doctype html>
<html lang="en">
<head>
  
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>My Account - Bite & Book</title><!--Leena Nofal-->
  <link rel="stylesheet" href="css/bite-pages.css">
  <link rel="stylesheet" href="css/bite-responsive.css">
  <link rel="stylesheet" href="css/navstyle.css">
  <script src="js/account.js" defer></script>
</head>
<body class="bite-pages">
  <!--Navigation section-->
  <header>
    <a href="home.php"><img src="image/logo2.jpg" alt="Logo" style="width:80px;height:80px"></a>
    <nav>
      <a href="home.php">Home</a>
      <a href="menu.php">Menu</a>
      <a href="build-meal.php">Build Meal</a>
      <a href="reservation.php">Reserve Table</a>
      <a href="subscription.php">Subscription</a>
      <a href="about.php">About</a>
      <a href="login.php">Login</a>
      <a href="account.php" class="active">My Account</a>
    </nav>
  </header>
  <main class="bite-main">
    <div class="page-heading">
      <div><p class="eyebrow">My Account</p><h1>Welcome back, <?php echo htmlspecialchars($user["fname"]); ?>.</h1><p>Here’s what’s happening with your meals.</p></div>
      <a class="button" href="build-meal.php">Build a meal ＋</a>
    </div>
    <div class="account-grid">
      <aside class="panel profile">
        <div class="avatar"><?php echo htmlspecialchars(substr($user["fname"],0,1)); ?></div><strong><?php echo htmlspecialchars($name); ?></strong><small><?php echo htmlspecialchars($user["email"]); ?></small>
        <nav aria-label="Account sections">
          <button data-panel="overview" aria-pressed="true">Overview</button>
          <button data-panel="orders" aria-pressed="false">Orders</button>
          <button data-panel="reservations" aria-pressed="false">Reservations</button>
          <button data-panel="favorites" aria-pressed="false">Favorite meals</button>
          <button data-panel="settings" aria-pressed="false">Profile settings</button>
        </nav>
      </aside>
        <div class="account-content">
        <section id="overview">
          <div class="reservation panel">
            <div><p class="eyebrow">Next reservation</p><h2><?php echo $next; ?></h2></div>
            <div class="inline-actions"><a class="outline" href="build-meal.php">Choose meals</a></div>
          </div>
          <div class="account-cards">
            <section class="panel"><div class="card-heading"><h2>Current plan</h2></div><?php echo $plan; ?></section>
            <section class="panel"><div class="card-heading"><h2>Recent order</h2><button class="text-button" data-panel="orders">View all</button></div><?php echo $recent; ?></section>
          </div>
          <section class="panel"><div class="card-heading"><h2>Favorite meals</h2><button class="text-button" data-panel="favorites">View all</button></div><div class="favorites"><?php echo $favorites; ?></div></section>
        </section>
        <section class="panel" id="orders" hidden><h2>Orders</h2><?php echo $orders; ?><a href="build-meal.php">Build a meal</a></section>
        <section class="panel" id="reservations" hidden><h2>Reservations</h2><?php echo $reservations; ?></section>
        <section class="panel" id="favorites" hidden><h2>Favorite meals</h2><div class="favorites"><?php echo $favorites; ?></div></section>
        <section class="panel" id="settings" hidden><h2>Profile settings</h2><dl><dt>Name</dt><dd><?php echo htmlspecialchars($name); ?></dd><dt>Email</dt><dd><?php echo htmlspecialchars($user["email"]); ?></dd></dl></section>
      </div>
    </div>
  </main>
  <!--Footer section-->
  <footer style="display:flex; justify-content:space-between; align-items:center; padding:18px 40px; background:#414B36; color:#F8F5EF;">
  <span>Bite & Book</span>
  <span>Copyright © 2026 Bite & Book. All rights reserved.</span>
</footer>
</body>
</html>
