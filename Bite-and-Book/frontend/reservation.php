<!DOCTYPE html>
<html lang="en">
<head>
    <title>Reserve a Table - Bite & Book</title><!--Banan shatnawi-->
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&family=DM+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/ab-resvstyle.css">
    <link rel="stylesheet" href="css/navstyle.css">
    
     
</head>
<body class="resv-page">
    <!--Navigation section-->
  <header>
    <a href="home.php"><img src="image/logo2.jpg" alt="Logo" style="width:80px;height:80px"></a>
    <nav>
        <a href="home.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="build-meal.php">Build Meal</a>
        <a href="reservation.php" class="active">Reserve Table</a>
        <a href="subscription.php">Subscription</a>
        <a href="about.php">About</a>
        <a href="login.php">Login</a>
        <a href="account.php">My Account</a>
    </nav>
  </header>
  <main>
    <!--Intro Section -->
    <section style="text-align:center">
        <h1 >Reserve Your Table</h1>
        <p>Pick your preferred date, time, and guest count—then you can <mark class="olive-mark">pre-order from our menu.</mark></p>
    </section>
    <!--Form Section-->
    <section style="display:flex; justify-content: center; gap: 36px; flex-wrap: wrap; margin: 25px auto;">
        <form id="rev_form">
            <fieldset class="resv-fieldset">
                <legend><strong>Reservation Info:</strong></legend>
            
                <label for="rev_date"><strong>Reservation Date: </strong></label>
                <input type="date" id="rev_date" name="rev_date"  required><br><br>
                <label for="rev_time"><strong>Reservation Time: </strong></label>
                <input type="time" id="rev_time" name="rev_time"  max="23:59"  required><br><br>
                <label for="num_guest"><strong>Number of Guests: </strong></label>
                <input type="number" id="num_guest" name="num_guest" min="1" value="1" required><br><br>
            </fieldset>

            <fieldset class="resv-fieldset">
                        <legend><strong>Pre-order Food?</strong></legend>
                        <p>Would you like to choose your dishes from the menu first?</p>

                        <label for="preorder_yes">
                            <input type="radio" id="preorder_yes" name="preorder_choice" value="yes" checked>
                            Yes, take me to the <strong>Menu</strong> to pick my food first
                        </label><br><br>

                        <label for="preorder_no">
                            <input type="radio" id="preorder_no" name="preorder_choice" value="no">
                            No, take me to <strong>Login</strong> to complete my reservation
                        </label><br><br>
                        <button type="submit" style="background-color:#414B36; color:#F8F5EF; border:none; border-radius:8px; padding:8px 22px; font-family: sans-serif; font-size:15px; cursor:pointer;">Continue</button>
                        <p id="msg"></p>
            </fieldset>
        </form>
         <img src="image/table.jpg" alt="resturant photo"  style="max-width:450px;width:100%;height: 475px;margin-top: 20px; object-fit: cover; border-radius: 12px; border: 2px solid #414B36;">
    </section>
  </main>
 
  <!--Footer section-->
 <footer style="display:flex; justify-content:space-between; align-items:center;  padding:18px 40px; background:#414B36; color:#F8F5EF;">
  <span>Bite & Book</span>
  <span>Copyright © 2026 Bite & Book. All rights reserved.</span>
 </footer>

 <script src="js/b-reservation.js"></script>
</body>
</html>