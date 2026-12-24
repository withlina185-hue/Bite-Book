CREATE TABLE Account (
    account_id INT AUTO_INCREMENT PRIMARY KEY,
    fname VARCHAR(50) NOT NULL,
    lname VARCHAR(50) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'customer'
) ENGINE=InnoDB;

CREATE TABLE Ingredient (
    ingredient_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price_per_100g DECIMAL(10, 3) NOT NULL,
    protein_per_100g DECIMAL(8, 2) NOT NULL,
    calories_per_100g DECIMAL(8, 2) NOT NULL,
    carbs_per_100g DECIMAL(8, 2) NOT NULL,
    fat_per_100g DECIMAL(8, 2) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE Custom_Meal (
    meal_id INT AUTO_INCREMENT PRIMARY KEY,
    account_id INT NOT NULL,
    total_weight DECIMAL(8, 2) NOT NULL,
    total_price DECIMAL(10, 3) NOT NULL,
    meal_type VARCHAR(50) NOT NULL,
    FOREIGN KEY (account_id) REFERENCES Account(account_id)
) ENGINE=InnoDB;

CREATE TABLE Meal_Ingredient (
    meal_id INT NOT NULL,
    ingredient_id INT NOT NULL,
    weight_grams DECIMAL(8, 2) NOT NULL,
    PRIMARY KEY (meal_id, ingredient_id),
    FOREIGN KEY (meal_id) REFERENCES Custom_Meal(meal_id),
    FOREIGN KEY (ingredient_id) REFERENCES Ingredient(ingredient_id)
) ENGINE=InnoDB;
