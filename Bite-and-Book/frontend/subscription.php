<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "BiteBook");

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

$message = "";
if (isset($_POST["subscribe"])) {

    if (!isset($_SESSION["account_id"])) {
        header("Location: login.php");
        exit;
    }

    $plans = [
        "Starter" => [50, 20],
        "Balanced" => [100, 40],
        "Premium" => [175, 60],
        "Complete" => [250, 90]
    ];

    $plan = $_POST["plan_type"];

    if (isset($plans[$plan])) {

        $account_id = (int) $_SESSION["account_id"];
        $price = $plans[$plan][0];
        $meals = $plans[$plan][1];

        $start_date = date("Y-m-d");
        $end_date = date("Y-m-d", strtotime("+1 month"));

        $query = "INSERT INTO Subscription
        (account_id, plan_type, price, start_date, end_date, meals_total, meals_remaining)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($con, $query);

        mysqli_stmt_bind_param(
            $stmt,
            "isdssii",
            $account_id,
            $plan,
            $price,
            $start_date,
            $end_date,
            $meals,
            $meals
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: subscription.php?success=1");
            exit;
        } else {
            $message = "Subscription failed: " . mysqli_error($con);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscription Plans - Bite & Book</title><!--Noor Aiman-->

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/subscription.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/navstyle.css">
</head>

<body class="subscription-page">

<header>
    <!--Navigation section-->
    <a href="home.php">
        <img src="image/logo2.jpg" alt="Bite & Book Logo" style="width:80px;height:80px">
    </a>

    <nav>
        <a href="home.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="build-meal.php">Build Meal</a>
        <a href="reservation.php">Reserve Table</a>
        <a href="subscription.php" class="active">Subscription</a>
        <a href="about.php">About</a>
        <a href="login.php">Login</a>
        <a href="account.php">My Account</a>
    </nav>
</header>

<main>
    <?php
        if (isset($_GET["success"])) {
          echo "<p>Subscription added successfully!</p>";
        }
    ?>
    <section class="subscription-hero">
        <h1>Our Subscription Plans</h1>
        <p>
            Enjoy delicious meals every day with a plan
            that fits your lifestyle and budget.
        </p>
    </section>

    <section class="plans-section">

        <div class="plans-heading">
            <h2>Choose Your Perfect Plan</h2>
            <p>Fresh food, more choices, and great value.</p>
        </div>

        <div class="plans-container">

            <div class="plan-card">
                <h3>Starter Plan</h3>
                <p class="plan-description">Simple meals for everyday needs.</p>

                <div class="plan-price">
                    <span>50 JD</span>
                    <small>/ month</small>
                </div>

                <p class="meal-count">20 Meals Per Month</p>

                <ul>
                    <li>Choose your favorite meals</li>
                    <li>Basic menu options</li>
                    <li>Fresh daily ingredients</li>
                    <li>Affordable monthly plan</li>
                </ul>

                <form method="POST" action="subscription.php">
    <input type="hidden" name="plan_type" value="Starter">
    <button type="submit" name="subscribe" class="plan-button">Subscribe Now</button>
</form>
            </div>


            <div class="plan-card">
                <h3>Balanced Plan</h3>
                <p class="plan-description">A balanced choice for busy days.</p>

                <div class="plan-price">
                    <span>100 JD</span>
                    <small>/ month</small>
                </div>

                <p class="meal-count">40 Meals Per Month</p>

                <ul>
                    <li>Breakfast, lunch, and dinner options</li>
                    <li>Healthy bowls and salads</li>
                    <li>More meal choices</li>
                    <li>Fresh ingredients every day</li>
                </ul>

                <form method="POST" action="subscription.php">
    <input type="hidden" name="plan_type" value="Balanced">
    <button type="submit" name="subscribe" class="plan-button">Subscribe Now</button>
</form>
            </div>


            <div class="plan-card featured-plan">
                <span class="popular-label">Most Popular</span>

                <h3>Premium Plan</h3>
                <p class="plan-description">More variety for food lovers.</p>

                <div class="plan-price">
                    <span>175 JD</span>
                    <small>/ month</small>
                </div>

                <p class="meal-count">60 Meals Per Month</p>

                <ul>
                    <li>Breakfast, lunch, and dinner</li>
                    <li>Main dishes and salads</li>
                    <li>Drinks and healthy snacks</li>
                    <li>More food varieties</li>
                    <li>Flexible meal choices</li>
                </ul>

                <form method="POST" action="subscription.php">
    <input type="hidden" name="plan_type" value="Premium">
    <button type="submit" name="subscribe" class="plan-button">Subscribe Now</button>
</form>
            </div>


            <div class="plan-card">
                <h3>Complete Plan</h3>
                <p class="plan-description">Everything you need every day.</p>

                <div class="plan-price">
                    <span>250 JD</span>
                    <small>/ month</small>
                </div>

                <p class="meal-count">90 Meals Per Month</p>

                <ul>
                    <li>3 meals every day</li>
                    <li>Breakfast, lunch, and dinner</li>
                    <li>Wide variety of main dishes</li>
                    <li>Salads, drinks, and snacks</li>
                    <li>More daily food options</li>
                </ul>

                <form method="POST" action="subscription.php">
    <input type="hidden" name="plan_type" value="Complete">
    <button type="submit" name="subscribe" class="plan-button">Subscribe Now</button>
</form>
            </div>

        </div>
    </section>

</main>
<!--Footer section-->
<footer style="display:flex; justify-content:space-between; align-items:center; padding:18px 40px; background:#414B36; color:#F8F5EF;">
    <span>Bite & Book</span>
    <span>Copyright © 2026 Bite & Book. All rights reserved.</span>
</footer>
</body>
</html>
