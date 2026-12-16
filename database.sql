-- FoodieRest database
-- Import this file in phpMyAdmin (Import tab -> choose database.sql -> Go)
-- Demo customer login: rahim@gmail.com / 123456

CREATE DATABASE IF NOT EXISTS foodierest;
USE foodierest;

-- admin and customer accounts (role tells them apart)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    gender VARCHAR(10) NOT NULL,
    address VARCHAR(255) NOT NULL DEFAULT '',
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL
);

-- food menu
CREATE TABLE IF NOT EXISTS foods (
    id INT AUTO_INCREMENT PRIMARY KEY,
    food_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description VARCHAR(255) NOT NULL DEFAULT '',
    image VARCHAR(100) NOT NULL,
    available TINYINT NOT NULL DEFAULT 1
);

-- one row for each order
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Pending',
    note VARCHAR(255) NOT NULL DEFAULT '',
    order_date DATE NOT NULL,
    order_time TIME NOT NULL
);

-- the foods inside each order
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    food_id INT NOT NULL,
    food_name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    qty INT NOT NULL
);

-- ---------- sample data ----------
-- passwords are saved with password_hash(): 123456 for every customer
INSERT INTO users (full_name, email, phone, gender, address, password, role) VALUES
('Rahim Ahmed', 'rahim@gmail.com', '01712345678', 'Male', 'Dhaka', '$2y$10$txyzkY6YKn7jEpJeClQv8eE7ICGhZKsGXDhpu6WCLXgROxb41Efny', 'customer'),
('Ayesha Khan', 'ayesha@gmail.com', '01823456789', 'Female', 'Uttara, Dhaka', '$2y$10$txyzkY6YKn7jEpJeClQv8eE7ICGhZKsGXDhpu6WCLXgROxb41Efny', 'customer'),
('Sami Hasan', 'sami@gmail.com', '01934567890', 'Male', 'Kuril, Dhaka', '$2y$10$txyzkY6YKn7jEpJeClQv8eE7ICGhZKsGXDhpu6WCLXgROxb41Efny', 'customer');

INSERT INTO foods (food_name, category, price, description, image, available) VALUES
('Chicken Burger', 'Burger', 250, 'Crispy chicken burger', 'burger.svg', 1),
('Beef Cheese Burger', 'Burger', 320, 'Beef burger with cheese', 'burger.svg', 1),
('BBQ Chicken Pizza', 'Pizza', 650, 'BBQ chicken pizza', 'pizza.svg', 1),
('Margherita Pizza', 'Pizza', 550, 'Tomato and cheese pizza', 'pizza.svg', 1),
('Chicken Biryani', 'Rice', 280, 'Chicken biryani', 'biryani.svg', 1),
('Beef Tehari', 'Rice', 260, 'Beef tehari', 'biryani.svg', 0),
('Fried Chicken', 'Chicken', 220, 'Crispy fried chicken', 'chicken.svg', 1),
('Chicken Wings', 'Chicken', 240, 'Chicken wings', 'chicken.svg', 1),
('French Fries', 'Snacks', 120, 'French fries', 'fries.svg', 1),
('Cold Coffee', 'Drinks', 180, 'Cold coffee', 'coffee.svg', 1),
('Lemon Mint', 'Drinks', 100, 'Lemon mint juice', 'lemonade.svg', 1),
('Chocolate Cake', 'Desserts', 200, 'Chocolate cake', 'cake.svg', 1);

INSERT INTO orders (id, user_id, total_price, status, order_date, order_time) VALUES
(1001, 1, 500, 'Pending', CURDATE(), '12:20:00'),
(1002, 2, 650, 'Ready', CURDATE(), '12:50:00');

INSERT INTO order_items (order_id, food_id, food_name, price, qty) VALUES
(1001, 1, 'Chicken Burger', 250, 2),
(1002, 2, 'BBQ Chicken Pizza', 650, 1);
