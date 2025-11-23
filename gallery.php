<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery | BakeStory</title>
    <link rel="stylesheet" href="assets/css/gallery.css">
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
            <li><a href="packages.php">Packages</a></li>
            <li><a href="gallery.php" class="active">Gallery</a></li>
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

    <!-- Gallery Section -->
    <section class="gallery-section">
        <div class="container">
            <h1>Gallery</h1>
            <p>Feast your eyes on our delicious creations!</p>

            <div class="gallery-grid">
                <div class="gallery-item">
                    <img src="assets/images/gallery1.jpg" alt="Chocolate Cake">
                </div>
                <div class="gallery-item">
                    <img src="assets/images/gallery2.jpg" alt="Red Velvet Cake">
                </div>
                <div class="gallery-item">
                    <img src="assets/images/gallery3.jpg" alt="Cupcakes">
                </div>
                <div class="gallery-item">
                    <img src="assets/images/gallery4.jpg" alt="Brownies">
                </div>
                <div class="gallery-item">
                    <img src="assets/images/gallery5.jpg" alt="Wedding Cake">
                </div>
                <div class="gallery-item">
                    <img src="assets/images/gallery6.jpg" alt="Pastries">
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
