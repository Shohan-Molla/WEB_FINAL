<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodieRest | My Orders</title>
    <link rel="stylesheet" href="my-order.css">
</head>
<body>

    <?php require "views/navbar.php"; ?>

    <!-- Main Section -->
    <main class="container">

        <h1>My Orders</h1>

        <p class="subtitle">
            Status changes when the kitchen and admin update your order.
        </p>

        <!-- Orders Table -->
        <div class="table-box">

            <table>

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Order ID</th>
                        <th>Date</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (count($orders) == 0) { ?>
                        <tr><td colspan="6" class="empty-text">No orders yet. <a href="customer-menu.php">Order now</a></td></tr>
                    <?php } ?>

                    <?php $number = 1; ?>
                    <?php foreach ($orders as $order) { ?>
                        <tr>
                            <td><?php echo $number++; ?></td>
                            <td>#<?php echo $order["id"]; ?></td>
                            <td>
                                <?php echo date("j M Y", strtotime($order["order_date"])); ?>
                                <span class="order-time"><?php echo date("g:i A", strtotime($order["order_time"])); ?></span>
                            </td>
                            <td>
                                <?php foreach ($order["items"] as $item) { ?>
                                    <?php echo htmlspecialchars($item["food_name"]); ?> x<?php echo $item["qty"]; ?><br>
                                <?php } ?>
                            </td>
                            <td>Tk <?php echo $order["total_price"]; ?></td>
                            <td>
                                <span class="badge badge-<?php echo strtolower($order["status"]); ?>">
                                    <?php echo htmlspecialchars($order["status"]); ?>
                                </span>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>

            </table>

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
