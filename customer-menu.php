<?php
// Controller: Food Menu (show foods + Add to Cart)
require "check-customer.php";
require "models/Food.php";

$foodModel = new Food($conn);

// "Add to Cart" button sends a POST with food_id
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["food_id"])) {
    $foodId = (int) $_POST["food_id"];
    $food = $foodModel->find($foodId);

    if ($food != null && $food["available"] == 1) {
        // already in the cart: add 1 more, otherwise start with 1
        if (isset($_SESSION["cart"][$foodId])) {
            $_SESSION["cart"][$foodId]++;
        } else {
            $_SESSION["cart"][$foodId] = 1;
        }
        $_SESSION["message"] = $food["food_name"] . " added to cart.";
    }
    header("Location: customer-menu.php");   // Post / Redirect / Get
    exit;
}

$message = "";
if (isset($_SESSION["message"])) {
    $message = $_SESSION["message"];
    unset($_SESSION["message"]);
}

$foods = $foodModel->available();
$categories = ["All", "Burger", "Pizza", "Rice", "Chicken", "Snacks", "Drinks", "Desserts"];
$active = "menu";
require "views/customer-menu.php";
?>
