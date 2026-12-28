<?php
$host="localhost";
$username="root";
$password="";
$dbName="BiteBook";
$con=mysqli_connect($host,$username,$password);

if(!$con)
    die("Connection failed: " . mysqli_connect_error()."<br>");

$db="CREATE DATABASE IF NOT EXISTS BiteBook";
if(mysqli_query($con,$db))
    echo("DataBase Created successfully<br>");
else
    echo("DataBase failed".mysqli_error($con)."<br>");

mysqli_close($con);

$con=mysqli_connect($host,$username,$password,$dbName);
if(!$con)
    die("Connection failed: " . mysqli_connect_error()."<br>");


$t1="CREATE TABLE IF NOT EXISTS Account (
    account_id INT AUTO_INCREMENT PRIMARY KEY,
    fname VARCHAR(20) NOT NULL,
    lname VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('customer', 'admin') NOT NULL DEFAULT 'customer'
)";
if( !mysqli_query($con,$t1))
 echo("error".mysqli_error($con));

$t2 = "CREATE TABLE IF NOT EXISTS Menu (
    menu_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50),
    price DECIMAL(10,2) NOT NULL,
    calories DECIMAL(10,2),
    protein DECIMAL(10,2),
    carbs DECIMAL(10,2),
    fat DECIMAL(10,2),
    image VARCHAR(255),
    description TEXT

)";

if (!mysqli_query($con, $t2))
    echo("error" . mysqli_error($con));

$qMenu="INSERT INTO Menu
(name,category,price,calories,protein,carbs,fat,image,description)
SELECT * FROM (
    SELECT 'Grilled Beef Medallions' AS name,'main' AS category,8.50 AS price,460 AS calories,50 AS protein,35 AS carbs,18 AS fat,'image/r1.jpg' AS image,'Tender grilled beef served with creamy potato purée.' AS description
    UNION ALL
    SELECT 'Creamy Soup with Scallop','main',7.00,380,22,40,15,'image/r2.jpg','Delicious creamy soup with seared scallop and rosemary.'
    UNION ALL
    SELECT 'Spaghetti Carbonara','main',6.50,450,25,55,17,'image/r3.jpg','Creamy spaghetti prepared with delicious ingredients.'
    UNION ALL
    SELECT 'Fresh Garden Salad','salad',4.50,220,8,20,12,'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=800','Fresh vegetables with a light and delicious dressing.'
    UNION ALL
    SELECT 'Healthy Chicken Bowl','bowl',6.00,390,35,42,10,'https://images.unsplash.com/photo-1511690743698-d9d85f2fbf38?w=800','Grilled chicken with rice and fresh vegetables.'
    UNION ALL
    SELECT 'Fresh Orange Juice','drinks',2.00,110,2,26,0,'https://images.unsplash.com/photo-1544145945-f90425340c7e?w=800','Freshly squeezed orange juice with no added sugar.'
    UNION ALL
    SELECT 'Creamy Mushroom Chicken Rice','main',7.50,520,38,55,16,'image/M4.jpg','Tender chicken and fresh mushrooms served with creamy sauce and rice.'
    UNION ALL
    SELECT 'Chicken Biryani','main',7.00,490,32,62,12,'image/M2.jpg','Fragrant basmati rice cooked with tender chicken and aromatic spices.'
    UNION ALL
    SELECT 'Tomato Basil Pasta','main',5.50,560,40,58,19,'image/M3.jpg','Delicious pasta with grilled chicken, fresh tomato and creamy sauce.'
    UNION ALL
    SELECT 'Avocado Banana Smoothie','drinks',3.50,250,5,32,13,'image/M1.jpg','A creamy and refreshing smoothie made with fresh avocado and banana.'
) AS new_meals
WHERE NOT EXISTS (
    SELECT 1 FROM Menu WHERE Menu.name = new_meals.name
)";

if(!mysqli_query($con,$qMenu))
    echo("error".mysqli_error($con));


$t3 = "CREATE TABLE IF NOT EXISTS Subscription (
    sub_id INT AUTO_INCREMENT PRIMARY KEY,
    account_id INT NOT NULL,
    plan_type VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    meals_total INT NOT NULL,
    meals_remaining INT NOT NULL,
    FOREIGN KEY (account_id) REFERENCES Account(account_id)
)";
if (!mysqli_query($con, $t3))
    echo("error" . mysqli_error($con));


//reservation table
$t4 = "CREATE TABLE IF NOT EXISTS Reservation(
    res_id INT AUTO_INCREMENT PRIMARY KEY,
    account_id INT NOT NULL,
    res_date DATE NOT NULL,
    res_time TIME NOT NULL,
    guest_number INT NOT NULL CHECK (guest_number >= 1),
    status ENUM('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
    pre_choice ENUM('yes','no') NOT NULL,
    FOREIGN KEY (account_id) REFERENCES Account(account_id)
)";
if (!mysqli_query($con, $t4)) {
    echo("error" . mysqli_error($con));
}



$t5="CREATE TABLE IF NOT EXISTS Ingredient (
    ingredient_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    category VARCHAR(30) NOT NULL,
    price_per_100g DECIMAL(10,2) NOT NULL,
    calories_per_100g DECIMAL(6,1) NOT NULL,
    protein_per_100g DECIMAL(5,1) NOT NULL,
    carbs_per_100g DECIMAL(5,1) NOT NULL,
    fat_per_100g DECIMAL(5,1) NOT NULL
)";
if(!mysqli_query($con,$t5))
    echo("error".mysqli_error($con));

$t6="CREATE TABLE IF NOT EXISTS Custom_Meal (
    meal_id INT AUTO_INCREMENT PRIMARY KEY,
    account_id INT NOT NULL,
    meal_type ENUM('Bowl','Salad','Sandwich') NOT NULL,
    total_weight INT NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    is_favorite TINYINT(1) NOT NULL DEFAULT 0,
    FOREIGN KEY (account_id) REFERENCES Account(account_id)
)";
if(!mysqli_query($con,$t6))
    echo("error".mysqli_error($con));

$t7="CREATE TABLE IF NOT EXISTS Meal_Ingredient (
    meal_id INT NOT NULL,
    ingredient_id INT NOT NULL,
    weight_grams INT NOT NULL,
    PRIMARY KEY (meal_id, ingredient_id),
    FOREIGN KEY (meal_id) REFERENCES Custom_Meal(meal_id),
    FOREIGN KEY (ingredient_id) REFERENCES Ingredient(ingredient_id)
)";
if(!mysqli_query($con,$t7))
    echo("error".mysqli_error($con));

$t8="CREATE TABLE IF NOT EXISTS Orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    account_id INT NOT NULL,
    order_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(20) NOT NULL DEFAULT 'pending',
    total_price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (account_id) REFERENCES Account(account_id)
)";
if(!mysqli_query($con,$t8))
    echo("error".mysqli_error($con));

$t9="CREATE TABLE IF NOT EXISTS Order_Custom_Meal (
    order_id INT NOT NULL,
    meal_id INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    PRIMARY KEY (order_id, meal_id),
    FOREIGN KEY (order_id) REFERENCES Orders(order_id),
    FOREIGN KEY (meal_id) REFERENCES Custom_Meal(meal_id)
)";
if(!mysqli_query($con,$t9))
    echo("error".mysqli_error($con));


    
$q1="INSERT IGNORE INTO Ingredient (name,category,price_per_100g,calories_per_100g,protein_per_100g,carbs_per_100g,fat_per_100g) VALUES
('Chicken','Protein',3.20,165,31,0,3.6),
('Beef','Protein',4.50,250,26,0,15),
('Tofu','Protein',2.60,144,17,3,9),
('Brown Rice','Carbohydrates',1.50,123,2.7,26,1),
('Quinoa','Carbohydrates',2.20,120,4.4,21,1.9),
('Broccoli','Vegetables',1.60,35,2.4,7,0.4),
('Mixed Greens','Vegetables',1.30,20,2,3,0.2),
('Avocado','Extras',2.90,160,2,9,15),
('Feta','Extras',2.40,265,14,4,21),
('Tahini','Sauces',1.90,595,17,21,54),
('Lemon Dressing','Sauces',1.40,190,0,6,18)";
if(!mysqli_query($con,$q1))
    echo("error".mysqli_error($con));

?>
