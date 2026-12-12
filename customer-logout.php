<?php
// Controller: Customer Logout (end the session, the cart is removed too)
session_start();
session_destroy();
header("Location: customer-login.php");
exit;
?>
