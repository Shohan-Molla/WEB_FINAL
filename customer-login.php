<?php
// Controller: Customer Login
session_start();
require "config.php";
require "functions.php";
require "models/Customer.php";

// already logged in: go straight to the menu
if (isset($_SESSION["customer_id"])) {
    header("Location: customer-menu.php");
    exit;
}

$customerModel = new Customer($conn);
$errors = [];
$message = "";

// email saved by "Remember me" (cookie)
$email = $_COOKIE["customer_email"] ?? "";

// message from the registration page
if (isset($_SESSION["message"])) {
    $message = $_SESSION["message"];
    unset($_SESSION["message"]);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = test_input($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {
        $errors[] = "Please enter email and password.";
    } else {
        $customer = $customerModel->login($email, $password);

        if ($customer == null) {
            $errors[] = "Invalid email or password.";
        } else {
            // Remember me: keep the email for 30 days
            if (isset($_POST["remember"])) {
                setcookie("customer_email", $email, time() + 30 * 24 * 60 * 60);
            } else {
                setcookie("customer_email", "", time() - 3600);
            }

            $_SESSION["customer_id"]   = $customer["id"];
            $_SESSION["customer_name"] = $customer["full_name"];
            $_SESSION["cart"] = [];
            header("Location: customer-menu.php");
            exit;
        }
    }
}

require "views/customer-login.php";
?>
