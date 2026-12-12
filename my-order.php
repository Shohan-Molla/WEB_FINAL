<?php
// Controller: My Orders
require "check-customer.php";
require "models/Order.php";

$orderModel = new Order($conn);

// this customer's orders, each with its food items
$orders = $orderModel->byCustomer($customerId);
for ($i = 0; $i < count($orders); $i++) {
    $orders[$i]["items"] = $orderModel->items($orders[$i]["id"]);
}

$active = "orders";
require "views/my-order.php";
?>
