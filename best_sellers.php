<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Best Sellers | BakeStory</title>
    <link rel="stylesheet" href="assets/css/bestseller.css">
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="logo">
            <a href="index.php">
                <img src="assets/images/logo.png" alt="BakeStory Logo" class="logo-img">
            </a>
        </div>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="best_sellers.php" class="active">Best Sellers</a></li>
            <li><a href="packages.php">Packages</a></li>
            <li><a href="gallery.php">Gallery</a></li>
            <li><a href="contact.php">Contact</a></li>
            <?php if(isset($_SESSION['user_id'])): ?>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <!-- Best Sellers Section -->
    <section class="best-sellers">
        <div class="container">
            <h1>Our Best Sellers</h1>
            <p>Check out our most loved treats by our customers!</p>

            <div class="products">
                <!-- Product 1 -->
                <div class="product-card">
                    <img src="assets/images/cake1.jpg" alt="Chocolate Cake">
                    <h2>Chocolate Cake</h2>
                    <p>Rich and moist chocolate cake topped with creamy ganache.</p>
                    <span class="price">$25.00</span>
                </div>

                <!-- Product 2 -->
                <div class="product-card">
                    <img src="assets/images/cake2.jpg" alt="Red Velvet Cake">
                    <h2>Red Velvet Cake</h2>
                    <p>Classic red velvet with cream cheese frosting.</p>
                    <span class="price">$28.00</span>
                </div>

                <!-- Product 3 -->
                <div class="product-card">
                    <img src="assets/images/cupcake1.jpg" alt="Vanilla Cupcakes">
                    <h2>Vanilla Cupcakes</h2>
                    <p>Soft vanilla cupcakes with colorful buttercream icing.</p>
                    <span class="price">$15.00 (6 pcs)</span>
                </div>

                <!-- Product 4 -->
                <div class="product-card">
                    <img src="assets/images/brownie1.jpg" alt="Fudge Brownies">
                    <h2>Fudge Brownies</h2>
                    <p>Decadent chocolate brownies with a fudgy center.</p>
                    <span class="price">$18.00 (6 pcs)</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; <?php echo date("Y"); ?> BakeStory. All rights reserved.</p>
    </footer>
</body>
</html>
