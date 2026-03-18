<?php
session_start();
include "config/db.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Yummy Donuts</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<!-- Navbar -->
<header>
<nav>
<h2 class="logo">Yummy Donuts</h2>

<ul>
<li><a href="login.php">login</a></li>
<li><a href="register.php">Register</a></li>
<li><a href="admin.php">Admin</a></li>
<li><a href="#">About Us</a></li>
<li><a href="#">Contact</a></li>
</ul>

</nav>
</header>


<!-- Hero Section with Video -->
<section class="hero">

<video autoplay muted loop class="hero-video">
<source src="7034157-uhd_3840_2160_25fps (1).mp4" type="video/mp4">
</video>

<div class="hero-content">
<h1>Delicious Donuts Everyday</h1>
<p>Freshly baked donuts made with love</p>
<button>Order Now</button>
</div>

</section>


<!-- Best Selling -->
<section class="products">

<h2>Best Selling</h2>

<div class="product-container">

<div class="card">
<img src="images/donut1.jpg">
<h3>Strawberry Donut</h3>
<p>$2.00</p>
</div>

<div class="card">
<img src="images/donut2.jpg">
<h3>Chocolate Donut</h3>
<p>$2.00</p>
</div>

<div class="card">
<img src="images/donut3.jpg">
<h3>Sprinkles Donut</h3>
<p>$2.00</p>
</div>

</div>

<button class="btn">All Donuts</button>

</section>


<!-- About Section -->
<section class="about">

<h2>About Us</h2>

<p>
We create fresh, soft and delicious donuts every day using premium ingredients.
Our mission is to deliver happiness with every bite.
</p>

<button>Know More</button>

</section>


<!-- Gallery -->
<section class="gallery">

<h2>Gallery</h2>

<div class="gallery-grid">

<img src="images/g1.jpg">
<img src="images/g2.jpg">
<img src="images/g3.jpg">
<img src="images/g4.jpg">
<img src="images/g5.jpg">
<img src="images/g6.jpg">

</div>

</section>


<!-- Newsletter -->
<section class="newsletter">

<h2>Join Our Mailing List</h2>

<input type="email" placeholder="Email Address">
<button>Send</button>

</section>


<!-- Footer -->
<footer>
<p>Copyright © 2023 Yummy Donuts</p>
</footer>


</body>
</html>