<?php
// Controller: Home page
require "config.php";
require "models/Food.php";

$foodModel = new Food($conn);
$popularFoods = $foodModel->popular(4);   // first 4 available foods

require "views/index.php";
?>
