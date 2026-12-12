<?php
// Controller: Cart (+, -, Remove, Place Order)
require "check-customer.php";
require "models/Food.php";
require "models/Order.php";

$foodModel  = new Food($conn);
$orderModel = new Order($conn);
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST["action"] ?? "";
    $foodId = (int) ($_POST["food_id"] ?? 0);

    if ($action == "plus" && isset($_SESSION["cart"][$foodId])) {
        $_SESSION["cart"][$foodId]++;
    }

    if ($action == "minus" && isset($_SESSION["cart"][$foodId])) {
        // never below 1 (use Remove to take it out)
        if ($_SESSION["cart"][$foodId] > 1) {
            $_SESSION["cart"][$foodId]--;
        }
    }

    if ($action == "remove") {
        unset($_SESSION["cart"][$foodId]);
    }

    if ($action == "order") {
        if (count($_SESSION["cart"]) == 0) {
            $_SESSION["error"] = "Your cart is empty. Add some food first.";
        } else {
            $note = test_input($_POST["note"] ?? "");

            // total price from the database prices (not from the browser)
            $total = 0;
            foreach ($_SESSION["cart"] as $id => $qty) {
                $food = $foodModel->find($id);
                if ($food != null) {
                    $total = $total + $food["price"] * $qty;
                }
            }

            // 1. save the order, 2. save each food line
            $orderId = $orderModel->create($customerId, $total, $note);
            foreach ($_SESSION["cart"] as $id => $qty) {
                $food = $foodModel->find($id);
                if ($food != null) {
                    $orderModel->addItem($orderId, $id, $food["food_name"], $food["price"], $qty);
                }
            }

            $_SESSION["cart"] = [];                    // empty the cart
            $_SESSION["last_order_id"] = $orderId;
            header("Location: order-success.php");
            exit;
        }
    }

    header("Location: cart.php");   // Post / Redirect / Get
    exit;
}

if (isset($_SESSION["error"])) {
    $errors[] = $_SESSION["error"];
    unset($_SESSION["error"]);
}

// build the cart list with name, price and subtotal
$cartItems  = [];
$totalItems = 0;
$totalPrice = 0;
foreach ($_SESSION["cart"] as $id => $qty) {
    $food = $foodModel->find($id);
    if ($food == null) {
        continue;   // admin deleted this food
    }
    $food["qty"]      = $qty;
    $food["subtotal"] = $food["price"] * $qty;
    $cartItems[]      = $food;
    $totalItems       = $totalItems + $qty;
    $totalPrice       = $totalPrice + $food["subtotal"];
}

$cartCount = array_sum($_SESSION["cart"]);
$active = "cart";
require "views/cart.php";
?>
