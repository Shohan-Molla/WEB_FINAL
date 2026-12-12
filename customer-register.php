<?php
// Controller: Customer Registration
session_start();
require "config.php";
require "functions.php";
require "models/Customer.php";

$customerModel = new Customer($conn);
$errors = [];
$message = "";
$fullName = $email = $phone = $address = "";
$gender = "Male";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullName        = test_input($_POST["full_name"] ?? "");
    $email           = test_input($_POST["email"] ?? "");
    $phone           = test_input($_POST["phone"] ?? "");
    $gender          = test_input($_POST["gender"] ?? "");
    $address         = test_input($_POST["address"] ?? "");
    $password        = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    if ($fullName === "") {
        $errors[] = "Full name is required.";
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $fullName)) {
        $errors[] = "Name can have only letters and spaces.";
    }

    if ($email === "") {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email.";
    } elseif ($customerModel->emailExists($email)) {
        $errors[] = "This email is already registered.";
    }

    if (!preg_match('/^01[3-9]\d{8}$/', $phone)) {
        $errors[] = "Phone number must be 11 digits and start with 01.";
    }

    if ($gender === "") {
        $errors[] = "Please select gender.";
    }

    if ($address === "") {
        $errors[] = "Address is required.";
    }

    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    } elseif ($password !== $confirmPassword) {
        $errors[] = "Passwords do not match.";
    }

    if (!isset($_POST["agree"])) {
        $errors[] = "Please agree to the terms and conditions.";
    }

    if (count($errors) == 0) {
        $customerModel->register($fullName, $email, $phone, $gender, $address, $password);
        $_SESSION["message"] = "Registration successful! Please login.";
        header("Location: customer-login.php");
        exit;
    }
}

require "views/customer-register.php";
?>
