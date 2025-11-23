<?php
include 'includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    $stmt = $conn->prepare("INSERT INTO inquiries (name,email,subject,message) VALUES (?,?,?,?)");
    $stmt->bind_param("ssss",$name,$email,$subject,$message);
    if ($stmt->execute()) {
        $success = "Your message has been sent!";
    } else {
        $error = "Failed to send message. Try again!";
    }
    $stmt->close();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | BakeStory</title>
    <link rel="stylesheet" href="assets/css/contact.css">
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
            <li><a href="gallery.php">Gallery</a></li>
            <li><a href="contact.php" class="active">Contact</a></li>
            <?php if(isset($_SESSION['user_id'])): ?>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container">
            <h1>Contact Us</h1>
            <p>We’d love to hear from you! Fill out the form below or reach us directly.</p>

            <div class="contact-info">
                <p><strong>Email:</strong> info@bakestory.com</p>
                <p><strong>Phone:</strong> +63 912 345 6789</p>
                <p><strong>Address:</strong> 123 Bake Street, Pastry City, Philippines</p>
            </div>

            <form action="contact_process.php" method="POST" class="contact-form">
                <input type="text" name="name" placeholder="Your Name" required>
                <input type="email" name="email" placeholder="Your Email" required>
                <input type="text" name="subject" placeholder="Subject" required>
                <textarea name="message" rows="6" placeholder="Your Message" required></textarea>
                <button type="submit">Send Message</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; <?php echo date("Y"); ?> BakeStory. All rights reserved.</p>
    </footer>
</body>
</html>