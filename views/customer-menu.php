<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodieRest | Food Menu</title>
    <link rel="stylesheet" href="customer-menu.css">
</head>
<body>

    <?php require "views/navbar.php"; ?>

    <!-- Main Menu -->
    <main class="container">

        <div class="menu-layout">

            <!-- Categories (JavaScript filters the food cards) -->
            <aside class="category" id="categoryList">
                <h3>Categories</h3>
                <?php foreach ($categories as $c) { ?>
                    <a href="#" class="<?php if ($c == "All") echo "active"; ?>"
                       onclick="chooseCategory('<?php echo $c; ?>', this); return false;"><?php echo $c; ?></a>
                <?php } ?>
            </aside>

            <!-- Food Items -->
            <section class="menu-content">

                <div class="menu-top">
                    <h2>
                        Food Menu:
                        <span id="menuTitle">All (<?php echo count($foods); ?>)</span>
                    </h2>

                    <input
                        type="search"
                        id="search"
                        placeholder="Search food by name..."
                        onkeyup="showFoods()"
                    >
                </div>

                <!-- Message -->
                <?php if ($message != "") { ?>
                    <p id="menuMessage" style="display:block; padding:10px; border-radius:8px; background:#DCFCE7; color:#15803D;">
                        <?php echo htmlspecialchars($message); ?>
                    </p>
                <?php } ?>

                <!-- Food Cards -->
                <div class="food-grid" id="foodList">

                    <?php foreach ($foods as $food) { ?>
                        <div class="food-card"
                             data-name="<?php echo htmlspecialchars(strtolower($food["food_name"])); ?>"
                             data-category="<?php echo htmlspecialchars($food["category"]); ?>">

                            <img src="images/<?php echo htmlspecialchars($food["image"]); ?>"
                                 alt="<?php echo htmlspecialchars($food["food_name"]); ?>">

                            <div class="food-info">
                                <h3><?php echo htmlspecialchars($food["food_name"]); ?></h3>
                                <p class="desc"><?php echo htmlspecialchars($food["description"]); ?></p>

                                <div class="food-bottom">
                                    <span class="price">Tk <?php echo $food["price"]; ?></span>

                                    <!-- Add to Cart sends the food id to PHP -->
                                    <form method="post" action="customer-menu.php">
                                        <input type="hidden" name="food_id" value="<?php echo $food["id"]; ?>">
                                        <button type="submit" class="btn btn-primary btn-small">Add to Cart</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php } ?>

                    <p class="empty-text" id="emptyText" style="<?php if (count($foods) > 0) echo "display:none;"; ?>">
                        No food found. Try another name or category.
                    </p>

                </div>

            </section>

        </div>

    </main>

    <!-- Footer -->
    <footer>
        <p>
            © 2026 FoodieRest Restaurant Management System.
            All rights reserved.
        </p>
    </footer>

    <!-- JavaScript -->
    <script src="customer.js"></script>

</body>
</html>
