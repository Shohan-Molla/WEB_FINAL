<?php
// Every customer page starts with: require "check-customer.php";
session_start();
require "config.php";
require "functions.php";

// not logged in as customer: go to the login page
if (!isset($_SESSION["customer_id"])) {
    header("Location: customer-login.php");
    exit;
}

$customerId   = $_SESSION["customer_id"];
$customerName = $_SESSION["customer_name"];

// the cart is kept in the session: food id => quantity
if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

// number shown next to "Cart" in the navbar
$cartCount = array_sum($_SESSION["cart"]);
?>
