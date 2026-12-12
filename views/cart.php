<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodieRest | My Cart</title>
    <link rel="stylesheet" href="cart.css">
</head>
<body>

    <?php require "views/navbar.php"; ?>

    <!-- Cart Section -->
    <main class="container">

        <h1>Your Cart</h1>

        <?php require "views/message.php"; ?>

        <div class="cart-layout">

            <!-- Cart Items -->
            <div class="cart-box" id="cartList">

                <?php if (count($cartItems) == 0) { ?>
                    <p class="empty-text">Your cart is empty. <a href="customer-menu.php">Go to menu</a></p>
                <?php } ?>

                <?php foreach ($cartItems as $item) { ?>
                    <div class="cart-item">
                        <img src="images/<?php echo htmlspecialchars($item["image"]); ?>"
                             alt="<?php echo htmlspecialchars($item["food_name"]); ?>">

                        <div class="item-name">
                            <h3><?php echo htmlspecialchars($item["food_name"]); ?></h3>
                            <p>Tk <?php echo $item["price"]; ?> each</p>
                        </div>

                        <!-- one small form for this item: the button tells PHP what to do -->
                        <form method="post" action="cart.php" style="display:contents;">
                            <input type="hidden" name="food_id" value="<?php echo $item["id"]; ?>">

                            <div class="qty-control">
                                <button type="submit" name="action" value="minus">-</button>
                                <span><?php echo $item["qty"]; ?></span>
                                <button type="submit" name="action" value="plus">+</button>
                            </div>

                            <p class="subtotal">Tk <?php echo $item["subtotal"]; ?></p>

                            <button type="submit" name="action" value="remove" class="btn btn-red btn-small">Remove</button>
                        </form>
                    </div>
                <?php } ?>

            </div>

            <!-- Order Summary -->
            <div class="summary">

                <h2>Order Summary</h2>

                <div class="summary-row">
                    <span>Total Items</span>
                    <span><?php echo $totalItems; ?></span>
                </div>

                <div class="summary-row">
                    <span>Subtotal</span>
                    <span>Tk <?php echo $totalPrice; ?></span>
                </div>

                <div class="summary-row">
                    <span>Service Charge</span>
                    <span>Tk 0</span>
                </div>

                <div class="summary-row total">
                    <strong>Total Price</strong>
                    <strong>Tk <?php echo $totalPrice; ?></strong>
                </div>

                <form method="post" action="cart.php" style="display:contents;"
                      onsubmit="return checkCart(<?php echo count($cartItems); ?>)">
                    <input type="hidden" name="action" value="order">

                    <label for="note">Note for kitchen (optional)</label>

                    <textarea id="note" name="note" placeholder="e.g. less spicy"></textarea>

                    <button type="submit" class="place-order">
                        Place Order
                    </button>
                </form>

                <a href="customer-menu.php" class="continue">
                    Continue Shopping
                </a>

            </div>

        </div>

    </main>

    <!-- Footer -->
    <footer>
        <p>© 2026 FoodieRest Restaurant Management System. All rights reserved.</p>
    </footer>

    <!-- JavaScript -->
    <script src="customer.js"></script>

</body>
</html>
