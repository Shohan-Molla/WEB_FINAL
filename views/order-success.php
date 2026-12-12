<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodieRest | Order Success</title>
    <link rel="stylesheet" href="order-success.css">
</head>
<body>

    <?php require "views/navbar.php"; ?>

    <!-- Order Success Section -->
    <main class="container">

        <div class="success-box">

            <div class="check-circle">✓</div>

            <h1>Order Placed Successfully!</h1>

            <p>
                Thank you for your order.
                Our kitchen will start preparing it soon.
            </p>

            <span class="order-info">
                <?php if ($order != null) { ?>
                    Order ID: #<?php echo $order["id"]; ?> &nbsp;|&nbsp; Total: Tk <?php echo $order["total_price"]; ?>
                <?php } else { ?>
                    Order placed
                <?php } ?>
            </span>

            <div class="buttons">

                <a href="my-order.php" class="view-btn">
                    View My Orders
                </a>

                <a href="customer-menu.php" class="continue-btn">
                    Continue Shopping
                </a>

            </div>

        </div>

    </main>

    <!-- Footer -->
    <footer>
        <p>
            © 2026 FoodieRest Restaurant Management System.
            All rights reserved.
        </p>
    </footer>

</body>
</html>
