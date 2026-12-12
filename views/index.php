
<!DOCTYPE html>
<html>
<head>
    <title>FoodieRest | Home</title>
    <link rel="stylesheet" href="index.css">
</head>

<body>

    <!-- Navbar -->

    <header class="navbar">
        <div class="container">

            <a href="index.php" class="logo">
                Foodie<span>Rest</span>
            </a>

            <nav class="nav-links">
                <a href="index.php">Home</a>
                <a href="#popular">Menu</a>
                <a href="about.php">About</a>
                <a href="customer-login.php">Login</a>
                <a href="customer-register.php">Register</a>
            </nav>

        </div>
    </header>

    
<!-- Hero Section -->

<section class="hero">

    <h1>Good Food<br>Brings People Together</h1>

    <p>Fresh food, great taste, happy moments</p>

    <a href="role.html" class="btn">Order Now</a>

</section>

    <!-- Popular Dishes -->

    <main class="container">

        <section class="section" id="popular">

            <h2>Our Popular Dishes</h2>

            <div class="food-grid">

                <!-- Food cards come from the database (Food model) -->
                <?php foreach ($popularFoods as $food) { ?>
                    <div class="food-card">
                        <img src="images/<?php echo htmlspecialchars($food["image"]); ?>" alt="<?php echo htmlspecialchars($food["food_name"]); ?>">
                        <div class="food-info">
                            <h3><?php echo htmlspecialchars($food["food_name"]); ?></h3>
                            <p><?php echo htmlspecialchars($food["description"]); ?></p>
                            <p class="price">Tk <?php echo $food["price"]; ?></p>
                        </div>
                    </div>
                <?php } ?>

            </div>

        </section>

        <!-- Why Choose Us -->

        <section class="section">

            <h2>Why Choose FoodieRest</h2>

            <div class="why-grid">

                <div class="why-item">
                    <h3>🥗 Fresh Ingredients</h3>
                    <p>We use fresh ingredients every day.</p>
                </div>

                <div class="why-item">
                    <h3>⏱️ Fast Service</h3>
                    <p>We provide fast food service.</p>
                </div>

                <div class="why-item">
                    <h3>😋 Great Taste</h3>
                    <p>We serve delicious food.</p>
                </div>

            </div>
        </section>

    </main>

    <!-- Footer -->

    <footer class="footer">
        <p>
            &copy; 2026 FoodieRest Restaurant Management System.
            All rights reserved.
        </p>
    </footer>

</body>
</html>
