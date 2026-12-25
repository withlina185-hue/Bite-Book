<?php
$host="localhost";
$username="root";
$pass="";
$dbName="BiteBook";
$actType=$_POST["action-type"];
$con=mysqli_connect($host,$username,$pass,$dbName);
if(!$con)
        die("Connection failed: " . mysqli_connect_error()."<br>");
if($actType=="login")
    {
        $email = trim($_POST["username"]);
        $password=$_POST["password"]; 
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) 
            {
             echo "Invalid email format";
             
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
                                while($rows=mysqli_fetch_assoc($result))
                                    {
                                        if($rows["password"]==$password)
                                            {
                                                echo("Welcome");
                                            }
                                        else
                                            {
                                                echo("Invalid password");
                                            }
                                    }
                            }
                        else
                            {
                                echo("Email not found");

                            }

                    }
            }
    }
else if($actType=="signup")
    {
        $fname=trim($_POST["fname"]);
        $lname=trim($_POST["lname"]);
        $email = trim($_POST["email"]);
        $password=$_POST["password"];
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) 
            {
             echo("Invalid email format");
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
                                echo("Account already exist!");
                            }
                        else
                            {
                        $q1 = "INSERT INTO Account (fname, lname, email, password) VALUES ('$fname', '$lname', '$email', '$password')";
                        if (mysqli_query($con, $q1)) 
                            {
                                echo("User added successfully!");
                            } 
                        else 
                            {
                                echo "Error: " . mysqli_error($con);
                            }
                            }
                    }
            }
    }
else
    {
        echo("No specific page to make any changes");
    }

    

?>