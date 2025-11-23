<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About | BakeStory</title>
    <link rel="stylesheet" href="assets/css/about.css">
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
            <li><a href="about.php" class="active">About</a></li>
            <li><a href="best_sellers.php">Best Sellers</a></li>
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

    <!-- About Section -->
    <section class="about-section">
        <div class="container">
            <h1>About BakeStory</h1>
            <p>Welcome to <strong>BakeStory</strong>, where every bite tells a story! We are passionate about baking delicious treats that bring joy to every occasion. From cakes to pastries, our creations are made with love, quality ingredients, and a sprinkle of magic.</p>

            <h2>Our Mission</h2>
            <p>Our mission is to make every celebration sweeter. Whether it’s a birthday, wedding, or just a cozy afternoon, we craft baked goods that create lasting memories.</p>

            <h2>Our Journey</h2>
            <p>BakeStory started as a small home bakery with a dream to spread happiness through baked treats. Today, we continue to grow while keeping our core values of quality, creativity, and customer satisfaction at heart.</p>

            <div class="about-image">
                <img src="assets/images/about-image.jpg" alt="BakeStory Team" />
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; <?php echo date("Y"); ?> BakeStory. All rights reserved.</p>
    </footer>
</body>
</html>
