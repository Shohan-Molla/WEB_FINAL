<!-- Navbar (same on every customer page). $active says which link is highlighted -->
<header>
    <div class="navbar">
        <h2>🍴 FoodieRest</h2>

        <nav>
            <a href="customer-menu.php" class="<?php if ($active == "menu") echo "active"; ?>">Menu</a>
            <a href="my-order.php" class="<?php if ($active == "orders") echo "active"; ?>">My Orders</a>

            <a href="cart.php" class="<?php if ($active == "cart") echo "active"; ?>">
                🛒 Cart (<span id="cartCount"><?php echo $cartCount; ?></span>)
            </a>

            <a href="profile.html">
                <span>Hello, <?php echo htmlspecialchars($customerName); ?></span>
            </a>

            <a href="customer-logout.php">Logout</a>
        </nav>
    </div>
</header>
