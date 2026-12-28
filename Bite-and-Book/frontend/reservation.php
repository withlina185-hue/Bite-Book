<?php
session_start();

$host = "localhost";
$username = "root";
$password = "";
$dbName = "BiteBook";
$con = mysqli_connect($host, $username, $password, $dbName);
if (!$con) {
    die("Connection failed: " . mysqli_connect_error() . "<br>");
}

$msg = "";
$has_account = false;
$account_id = null;

// Check if the user is logged in and has an account
if (isset($_SESSION["account_id"]) && $_SESSION["account_id"] !== "") {
    $account_id = (int)$_SESSION["account_id"];
    $has_account = true;
} else {
    $msg = "Please log in first to make a reservation.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $rev_date = trim($_POST["rev_date"] ?? "");
        $rev_time = trim($_POST["rev_time"] ?? "");
        $num_guest = (int)($_POST["num_guest"] ?? 0);
        $preorder_choice = $_POST["preorder_choice"] ?? "no";

        $today = date("Y-m-d");
        $now_time = date("H:i");

        if ($rev_date === "" || $rev_time === "" || $num_guest < 1) {
            $msg = "Please fill in all fields and enter at least 1 guest.";
        } elseif ($rev_date < $today) {
            $msg = "Please choose today or a future date.";
        } elseif ($rev_date === $today && $rev_time < $now_time) {
            $msg = "Please choose a time from now onward.";
        } else {
            $safe_date = mysqli_real_escape_string($con, $rev_date);
            $safe_time = mysqli_real_escape_string($con, $rev_time);
            $safe_preorder = mysqli_real_escape_string($con, $preorder_choice);

            // Insert reservation into the database
            $sql = "INSERT INTO Reservation (account_id, res_date, res_time, guest_number, pre_choice)
                    VALUES ($account_id, '$safe_date', '$safe_time', $num_guest, '$safe_preorder')";

            if (mysqli_query($con, $sql)) {
                if ($preorder_choice === "yes") {
                    header("Location: menu.php");
                    exit();
                } else {
                    $msg = "Reservation saved successfully.";
                }
            } else {
                $msg = "Error saving reservation: " . mysqli_error($con);
            }
        }
    }

?>

<!DOCTYPE html>
<html>
<head>
    <title>Reserve a Table - Bite & Book</title><!--Banan shatnawi-->
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&family=DM+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/ab-resvstyle.css">
    <link rel="stylesheet" href="css/navstyle.css">
</head>
<body class="resv-page">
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
    <section style="text-align:center">
        <h1>Reserve Your Table</h1>
        <p>Pick your preferred date, time, and guest count—then you can <mark class="olive-mark">pre-order from our menu.</mark></p>
    </section>

    <section style="display:flex; justify-content: center; gap: 36px; flex-wrap: wrap; margin: 25px auto;">
        <form id="rev_form" method="POST" action="reservation.php">
            <fieldset class="resv-fieldset">
                <legend><strong>Reservation Info:</strong></legend>

                <label for="rev_date"><strong>Reservation Date: </strong></label>
                <input type="date" id="rev_date" name="rev_date" required><br><br>

                <label for="rev_time"><strong>Reservation Time: </strong></label>
                <input type="time" id="rev_time" name="rev_time"  required><br><br>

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
                    No, save my reservation without pre-ordering
                </label><br><br>

                <?php
                if ($has_account == true) {
                    echo '<button type="submit" id="continue-btn" style="background-color:#414B36; color:#F8F5EF; border:none; border-radius:8px; padding:8px 22px; font-family: sans-serif; font-size:15px; cursor:pointer;">Continue</button>';
                } else {
                    echo '<button type="submit" id="continue-btn" disabled style="background-color:#414B36; color:#F8F5EF; border:none; border-radius:8px; padding:8px 22px; font-family: sans-serif; font-size:15px; opacity:0.5; cursor:not-allowed;">Continue</button>';
                }
                ?>
                <p id="msg"><?php echo htmlspecialchars($msg); ?></p>
            </fieldset>
        </form>

        <img src="image/table.jpg" alt="resturant photo" style="max-width:450px;width:100%;height: 475px;margin-top: 20px; object-fit: cover; border-radius: 12px; border: 2px solid #414B36;">
    </section>
  </main>

  <footer style="display:flex; justify-content:space-between; align-items:center; padding:18px 40px; background:#414B36; color:#F8F5EF;">
    <span>Bite & Book</span>
    <span>Copyright © 2026 Bite & Book. All rights reserved.</span>
  </footer>

  <script src="js/b-reservation.js"></script>
</body>
</html>
