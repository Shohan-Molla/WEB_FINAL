<?php
// Controller: Order Success
require "check-customer.php";
require "models/Order.php";

$orderModel = new Order($conn);
$order = null;

if (isset($_SESSION["last_order_id"])) {
    $order = $orderModel->findForCustomer((int) $_SESSION["last_order_id"], $customerId);
}

$active = "";
require "views/order-success.php";
?>
