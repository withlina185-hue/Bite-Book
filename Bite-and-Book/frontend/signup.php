<?php
session_start();
$host="localhost";
$username="root";
$password="";
$dbName="BiteBook";
$con=mysqli_connect($host,$username,$password,$dbName);
if(!$con)
    die("Connection failed: " . mysqli_connect_error()."<br>");
$res="";
if ($_SERVER["REQUEST_METHOD"] === "POST") 
{
    $fname=trim($_POST["fname"]);
        $lname=trim($_POST["lname"]);
        $email = trim($_POST["email"]);
        $password=$_POST["password"];
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) 
            {
             $res="Invalid email format";
            }
        else
            {
                $q0="SELECT email,password FROM Account WHERE email='$email'";
                $result=mysqli_query($con,$q0);
                if(!$result)
                    {
                        echo "Error: " . mysqli_error($con);
                    }
                else
                    {
                        if(mysqli_num_rows($result)>0)
                            {
                                $res="Account already exist!";
                            }
                        else
                            {
                        $q1 = "INSERT INTO Account (fname, lname, email, password) VALUES ('$fname', '$lname', '$email', '$password')";
                        if (mysqli_query($con, $q1)) 
                            {   $_SESSION["account_id"] = mysqli_insert_id($con);
                                $_SESSION["email"]      = $email;
                                $_SESSION["role"]       = "customer";
                                header("Location: account.php");
                                exit;
                            } 
                        else 
                            {
                                echo "Error: " . mysqli_error($con);
                            }
                            }
                    }
            }
}
mysqli_close($con);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Signup - Bite & Book</title><!--Ghazal Radiadeh-->
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&family=DM+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/navstyle.css">

    <style>
        label {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            font-weight: bold;
            color: #493629;
        }
    </style>
</head>

<body>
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
        <a href="login.php" >Login</a>
        <a href="account.php">My Account</a>
    </nav>
  </header>
<div style="background-color:rgba(245, 230, 213, 0.6);width:40%;height:550px;border:3px solid #414B36;border-radius:20px;margin-left:410px;margin-top:40px;">


        <form action="signup.php" method="post">
            <h1 style="font-size:50px;text-align:center;margin-top:40px;">Sign Up</h1>
            <input type="hidden" name="action-type" value="signup">
            <label for="username" style="font-size:24px;margin-left:80px;">First Name:</label>

            <input type="text" id="username" name="fname" style="width:50%;height:40px;margin-left:20px;margin-top:10px;border-radius:10px;border:1px solid #36332d;background-color:#FAF8F3;font-family:Roboto Slab;font-size:16px;padding-left:10px;">

            <br><br>

            <label for="password" style="font-size:24px;margin-left:80px;">Last Name:</label>

            <input type="text" id="password" name="lname" style="width:50%;height:40px;margin-left:20px;margin-top:10px;border-radius:10px;border:1px solid #36332d;background-color:#FAF8F3;font-family:Roboto Slab;font-size:16px;padding-left:10px;">

            <br><br>
            <label for="username" style="font-size:24px;margin-left:80px;">Email:</label>
            <input type="email" id="username" name="email" style="width:50%;height:40px;margin-left:70px;margin-top:10px;border-radius:10px;border:1px solid #36332d;background-color:#FAF8F3;font-family:Roboto Slab;font-size:16px;padding-left:10px;">
            <br><br>
            <label for="password" style="font-size:24px;margin-left:80px;">Password:</label>
            <input type="password" id="password" name="password" style="width:50%;height:40px;margin-left:30px;margin-top:10px;border-radius:10px;border:1px solid #36332d;background-color:#FAF8F3;font-family:Roboto Slab;font-size:16px;padding-left:10px;"> 
            <p id="msg" style="color:#9b1c1c; font-family:'DM Sans', sans-serif; font-size:14px; font-weight:bold; margin-left:20px; margin-top:8px; margin-bottom:0; height:18px;"></p>

            <button type="submit" style="margin-left:250px;margin-top:30px;border-radius:20px;background-color:#59634A;color:#e5e0d7;font-family:Roboto Slab;font-size:20px;font-weight:bold;padding:10px 20px;width:120px;">Sign Up</button>

            <h3 style="font-size:16px;margin-left:200px;">Already have an account? <a href="login.php" style="color:#59634A;">Login</a></h3>

        </form>


</div>
<!--Footer section-->
<footer style="display:flex; justify-content:space-between; align-items:center; padding:18px 40px; background:#414B36; color:#F8F5EF; margin-top:40px;">
  <span>Bite & Book</span>
  <span>Copyright © 2026 Bite & Book. All rights reserved.</span>
</footer>
<script>
    const res = "<?php echo $res; ?>";
    const msg = document.getElementById("msg");
    
     if (res === "Account already exist!") {
        msg.style.color = "#9b1c1c";
        msg.textContent = "Account already exist!";
    } else if (res === "Invalid email format") {
        msg.style.color = "#9b1c1c";
        msg.textContent = "Invalid email format";
    }
    
</script>
</body>
</html>
