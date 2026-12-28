<?php
$con = mysqli_connect("localhost", "root", "", "BiteBook");

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

$query = "SELECT * FROM Menu";
$result = mysqli_query($con, $query);

if (!$result) {
    die("Query failed: " . mysqli_error($con));
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
   
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Menu - Bite & Book</title><!--Noor Aiman-->

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/menu.css">

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&family=DM+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/navstyle.css">
</head>

<body class="menu-page">


    
    <header>
        <a href="home.php">
            <img src="image/logo2.jpg" alt="Bite & Book Logo" style="width:80px;height:80px">
        </a>


        <nav>
            <a href="home.php">Home</a>
            <a href="menu.php" class="active">Menu</a>
            <a href="build-meal.php">Build Meal</a>
            <a href="reservation.php">Reserve Table</a>
            <a href="subscription.php">Subscription</a>
            <a href="about.php">About</a>
            <a href="login.php">Login</a>
            <a href="account.php">My Account</a>
        </nav>
    </header>

    <section class="menu-hero">

        <div class="menu-hero-content">
            <h1>Our Menu</h1>

            <p>
                Fresh ingredients, delicious meals, and healthy choices.
                Discover your favorite meal and enjoy every bite!
            </p>
        </div>

        <img
            class="menu-hero-image"
            src="image/Picture11.png"
            alt="Fresh pasta"
>

    </section>

    <section class="menu-section" id="menu">

        <h2>Explore Our Menu</h2>

        <p class="menu-subtitle">
            Choose from our delicious selection of meals.
        </p>

        <!-- Categories -->
        <div class="menu-categories">

            <button class="category-btn active" onclick="filterMeals('all', this)">
                All Items
            </button>

            <button class="category-btn" onclick="filterMeals('main', this)">
                Main Dishes
            </button>

            <button class="category-btn" onclick="filterMeals('salad', this)">
                Salads
            </button>

            <button class="category-btn" onclick="filterMeals('bowl', this)">
                Healthy Bowls
            </button>

            <button class="category-btn" onclick="filterMeals('drinks', this)">
                Drinks
            </button>

        </div>

        <div class="menu-grid">

             <?php
              while ($meal = mysqli_fetch_assoc($result)) {
              ?>

               <article class="menu-card" data-category="<?php echo $meal['category']; ?>">

         <img src="<?php echo htmlspecialchars($meal['image']); ?>"
         alt="<?php echo htmlspecialchars($meal['name']); ?>">

    <div class="menu-card-content">

        <h3><?php echo htmlspecialchars($meal['name']); ?></h3>

        <p>
            <?php echo htmlspecialchars($meal['description']); ?>
        </p>

        <div class="meal-price">
            <?php echo number_format($meal['price'], 2); ?> JD
        </div>

        <div class="meal-nutrition">
            <span><strong><?php echo $meal['calories']; ?></strong>Calories</span>
            <span><strong><?php echo $meal['protein']; ?>g</strong>Protein</span>
            <span><strong><?php echo $meal['carbs']; ?>g</strong>Carbs</span>
            <span><strong><?php echo $meal['fat']; ?>g</strong>Fat</span>
        </div>

    </div>
</article>

<?php
}
?>

        </div>

    </section>

    <!-- Build Your Meal Section -->
    <section class="menu-cta">

        <h2>Create Your Perfect Meal!</h2>

        <p>
            Choose your favorite ingredients and build a meal
            that matches your taste and lifestyle.
        </p>

        <a href="build-meal.php">Build Your Meal</a>

    </section>


   <!--Footer section-->
    <footer style="display:flex; justify-content:space-between; align-items:center; padding:18px 40px; background:#414B36; color:#F8F5EF;">
        <span>Bite & Book</span>
        <span>Copyright © 2026 Bite & Book. All rights reserved.</span>

    </footer>

    
    <script>
        function filterMeals(category, button) {

            const meals = document.querySelectorAll('.menu-card');
            const buttons = document.querySelectorAll('.category-btn');

            buttons.forEach(btn => btn.classList.remove('active'));

            button.classList.add('active');

            meals.forEach(meal => {

                if (category === 'all' || meal.dataset.category === category) {
                    meal.style.display = 'block';
                } else {
                    meal.style.display = 'none';
                }

            });
        }
    </script>

</body>
</html>
