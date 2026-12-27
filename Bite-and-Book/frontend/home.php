<!DOCTYPE html>
<html lang="en">
<head>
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
    <a href="home.php" class="active">Home</a>
    <a href="menu.php">Menu</a>
    <a href="build-meal.php">Build Meal</a>
    <a href="reservation.php">Reserve Table</a>
    <a href="subscription.php">Subscription</a>
    <a href="about.php">About</a>
    <a href="login.php">Login</a> 
    <a href="account.php">My Account</a>
  </nav>
 </header>

 <div style="background-image:url(image/mainback.png); width:100%; height:550px; background-size:cover; background-position:center; background-repeat:no-repeat;border-bottom:3px solid #414B36;border-top:3px solid #414B36;">
    <div >
        <h4 style="margin-top:0px;padding-left:50px;padding-top:100px;">Good Food.Good Mood!</h4>
        <h1 style="margin-top:0px;padding-left:50px;">Bite&Book!</h1>
        <h3 style="margin-top:0px;padding-left:60px;">Create your perfect meal, calculate your <br>calories, and enjoy a healthy lifestyle!</h3>
        <form action="build-meal.php">
            <button style="margin-left:160px;border-radius:20px;background-color:#59634A;color:#e5e0d7;font-family:Roboto Slab; font-size:20px;font-weight:bold;padding:10px 20px;">Build Your Meal!</button>

        </form>
    </div>
    


 </div>
 <div style="margin-bottom: 80px; text-align: center;">
    <h4 style="margin-top: 40px; margin-bottom: 80px; font-family: 'Playfair Display'; font-size: 30px; color: #493629;font-weight: bold;">
        Recommended Meals
    </h4>

    <div style="display: inline-block; width: 220px; vertical-align: top; margin: 0 70px;">
        <a href="menu.php" style="text-decoration: none;">
            <img src="image/r1.jpg" alt="Recommended Meal 1" style="width: 200px; height: 200px; border-radius: 10px; border: 2px solid #414B36;">
            <p style="margin-top: 15px; font-family: sans-serif; font-size: 15px; color: #493629;">
                Grilled Beef Medallions with Potato Purée <br> (50g protein, 460 calories)
            </p>
        </a>
    </div>

    <div style="display: inline-block; width: 220px; vertical-align: top; margin: 0 70px;">
        <a href="menu.php" style="text-decoration: none;">
            <img src="image/r2.jpg" alt="Recommended Meal 2" style="width: 200px; height: 200px; border-radius: 10px; border: 2px solid #414B36;">
            <p style="margin-top: 15px; font-family: sans-serif; font-size: 15px; color: #493629;">
                Creamy Soup with Seared Scallop, Rosemary & Ciabatta (22g protein, 380 calories)
            </p>
        </a>
    </div>

    <div style="display: inline-block; width: 220px; vertical-align: top; margin: 0 70px;">
        <a href="menu.php" style="text-decoration: none;">
            <img src="image/r3.jpg" alt="Recommended Meal 3" style="width: 200px; height: 200px; border-radius: 10px; border: 2px solid #414B36;">
            <p style="margin-top: 15px; font-family: sans-serif; font-size: 15px; color: #493629;">
                Creamy Spaghetti Carbonara (25g protein, 450 calories)
            </p>
        </a>
    </div>

 </div>
 <div style="width:80%;height:400px;margin-bottom: 120px;margin-left:150px;margin-right:80px;background-color:rgba(245, 230, 213, 0.6);border:3px solid #414B36;border-radius:20px;">
 <div style="width:50%;height:100%;background-image: url('image/home3.png'); background-size: cover; background-position: center;border-radius:20px;border-right:3px solid #414B36;float:left">
 </div>
 <div style="width:45%;height:100%;float:right;top:-400px;">
    <h2 style="font-family: 'Playfair Display', serif; font-size: 24px;padding-top: 15px;">
        Easy Booking, Honest Food
    </h2>
    <p style="font-family: 'Playfair Display', sans-serif; font-size: 20px; line-height: 1.5; padding-top: 14px;">
        Reserve in seconds at your own pace, and enjoy meals with transparent calories and protein crafted to keep your day balanced and light.
    </p>
    <h2 style="font-family: 'Playfair Display', serif; font-size: 24px;padding-top: 20px;">
        No Rush, No Guesswork</h2>
    <p style="font-family: 'Playfair Display', sans-serif; font-size: 20px; line-height: 1.5; padding-top: 14px;">
        A relaxed spot to book ahead, pick what suits you, and enjoy thoughtful food that feels as good as it tastes.
    </p>

 </div>
 </div>


 <!--Footer section-->
 <footer style="display:flex; justify-content:space-between; align-items:center; padding:18px 40px; background:#414B36; color:#F8F5EF;">
  <span>Bite & Book</span>
  <span>Copyright © 2026 Bite & Book. All rights reserved.</span>
 </footer>

</body>
</html>