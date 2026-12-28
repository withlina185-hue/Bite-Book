<?php
session_start();
$host="localhost";
$username="root";
$password="";
$dbName="BiteBook";
$con=mysqli_connect($host,$username,$password,$dbName);
$res="";
if(!$con)
    die("Connection failed: " . mysqli_connect_error()."<br>");
if ($_SERVER["REQUEST_METHOD"] === "POST") 
{  
$email = trim($_POST["username"]);
$password=$_POST["password"]; 
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) 
    {
        $res="Invalid email format"; 
    }  
else
    { 
        $q0="SELECT  account_id,email,password,role FROM Account WHERE email='$email'";
        $result=mysqli_query($con,$q0);
        if(!$result)
            {
            echo "Error: " . mysqli_error($con);
            }
        else
            {
                if(mysqli_num_rows($result)>0)
                    {
                        while($rows=mysqli_fetch_assoc($result))
                            {
                                if($rows["password"]==$password and $rows["role"]=="customer")
                                    {
                                        $_SESSION["account_id"] = $rows["account_id"];
                                        $_SESSION["email"]= $rows["email"];
                                        $_SESSION["role"]= $rows["role"];
                                        header("Location: account.php");
                                        exit;
                                    }
                                else if($rows["password"]==$password and $rows["role"]=="admin")
                                    {
                                        $_SESSION["account_id"] = $rows["account_id"];
                                        $_SESSION["email"]= $rows["email"];
                                        $_SESSION["role"]= $rows["role"];
                                        header("Location: admin.php");
                                        exit;
                                    }
                                else
                                    {
                                        $res="Invalid password";
                                            
                                    }
                                    
                            }
                            }
                else
                    {
                        $res="Email not found";

                    }
                }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login - Bite & Book</title><!--Ghazal Radideh-->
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
            <a href="login.php" class="active">Login</a>
            <a href="account.php">My Account</a>
        </nav>
    </header>

<div style="background-color:rgba(245, 230, 213, 0.6);width:60%;height:550px;border:3px solid #414B36;border-radius:20px;margin-left:310px;margin-top:40px;">

    <div style="width:50%;height:100%;background-image:url(image/steack2.jpg);background-size:cover;background-position:center;border-radius:20px;float:left;">
    </div>

    <div style="width:50%;height:100%;float:right;">

        <form action="login.php" method="POST">
            <h1 style="font-size:50px;text-align:center;margin-top:40px;">Welcome Back!</h1>
            <input type="hidden" name="action-type" value="login">


            <label for="username" style="font-size:24px;margin-left:20px;">Username:</label>

            <input type="email" id="username" name="username" style="width:80%;height:40px;margin-left:20px;margin-top:10px;border-radius:10px;border:1px solid #36332d;background-color:#FAF8F3;font-family:Roboto Slab;font-size:16px;padding-left:10px;">

            <br><br>

            <label for="password" style="font-size:24px;margin-left:20px;">Password:</label>

            <input type="password" id="password" name="password" style="width:80%;height:40px;margin-left:20px;margin-top:10px;border-radius:10px;border:1px solid #36332d;background-color:#FAF8F3;font-family:Roboto Slab;font-size:16px;padding-left:10px;">
            <p id="loginMsg" style="color:#9b1c1c; font-family:'DM Sans', sans-serif; font-size:14px; font-weight:bold; margin-left:20px; margin-top:8px; margin-bottom:0; height:18px;"></p>

            <br>

            <button type="submit" style="margin-left:146px;margin-top:30px;border-radius:20px;background-color:#59634A;color:#e5e0d7;font-family:Roboto Slab;font-size:20px;font-weight:bold;padding:10px 20px;width:120px;">Login</button>

            <h3 style="font-size:16px;margin-left:100px;">Don't have an account? <a href="signup.php" style="color:#59634A;">Sign Up</a></h3>

        </form>

    </div>

</div>
<!--Footer section-->
    <footer style="display:flex; justify-content:space-between; align-items:center; padding:18px 40px; background:#414B36; color:#F8F5EF; margin-top:40px;">
        <span>Bite & Book</span>
        <span>Copyright © 2026 Bite & Book. All rights reserved.</span>
    </footer>
<script>
const res = "<?php echo $res; ?>";
const msg = document.getElementById("loginMsg");

if (res === "Invalid password") {
    msg.style.color = "#9b1c1c";
    msg.textContent = "Invalid password";
}

else if (res === "Email not found") {
    msg.style.color = "#9b1c1c";
    msg.textContent = "Email not found";
}
else if (res === "Invalid email format") {
    msg.style.color = "#9b1c1c";
    msg.textContent = "Invalid email format";
}

</script>
</body>
</html>
