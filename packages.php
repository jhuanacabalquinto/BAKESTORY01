<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Packages | BakeStory</title>
    <link rel="stylesheet" href="assets/css/packages.css">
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
            <li><a href="best_sellers.php">Best Sellers</a></li>
            <li><a href="packages.php" class="active">Packages</a></li>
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

    <!-- Packages Section -->
    <section class="packages-section">
        <div class="container">
            <h1>Our Packages</h1>
            <p>Perfect combinations for birthdays, weddings, and celebrations!</p>

            <div class="packages">
                <!-- Package 1 -->
                <div class="package-card">
                    <img src="assets/images/package1.jpg" alt="Birthday Package">
                    <h2>Birthday Delight</h2>
                    <p>Includes a chocolate cake, 6 cupcakes, and party decorations.</p>
                    <span class="price">$50.00</span>
                </div>

                <!-- Package 2 -->
                <div class="package-card">
                    <img src="assets/images/package2.jpg" alt="Wedding Package">
                    <h2>Wedding Special</h2>
                    <p>A three-tiered cake, assorted pastries, and elegant cake topper.</p>
                    <span class="price">$150.00</span>
                </div>

                <!-- Package 3 -->
                <div class="package-card">
                    <img src="assets/images/package3.jpg" alt="Snack Package">
                    <h2>Snack Pack</h2>
                    <p>A mix of brownies, cookies, and cupcakes perfect for gatherings.</p>
                    <span class="price">$35.00</span>
                </div>

                <!-- Package 4 -->
                <div class="package-card">
                    <img src="assets/images/package4.jpg" alt="Celebration Package">
                    <h2>Celebration Combo</h2>
                    <p>Cake, pastries, cupcakes, and drinks for small parties.</p>
                    <span class="price">$70.00</span>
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
