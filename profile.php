<?php
session_start();
include 'includes/db_connect.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch user info from database
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($name, $email);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile | BakeStory</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <style>
/* ===== Global Styles ===== */
body {
    font-family: 'Arial', sans-serif;
    background-color: #f5f5f5;
    margin: 0;
    padding: 0;
}

/* ===== Navbar ===== */
nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 50px;
    background-color: #8B4513; /* SaddleBrown */
    color: #FFF8DC; /* Cornsilk */
}

nav .logo a {
    font-size: 24px;
    font-weight: bold;
    color: #FFF8DC;
    text-decoration: none;
}

nav ul {
    list-style: none;
    display: flex;
    gap: 25px;
    margin: 0;
    padding: 0;
}

nav ul li a {
    color: #FFF8DC;
    text-decoration: none;
    font-weight: 500;
    padding: 6px 12px;
    border-radius: 4px;
    transition: background 0.3s, color 0.3s;
}

nav ul li a:hover {
    color: #D2B48C; /* Tan */
    background-color: rgba(255, 255, 255, 0.1);
}

/* ===== Profile Container ===== */
.profile-container {
    max-width: 600px;
    margin: 80px auto 40px;
    background-color: #fff8f0; /* Cornsilk */
    padding: 40px 30px;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
    text-align: center;
    transition: transform 0.2s, box-shadow 0.2s;
}

.profile-container:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 24px rgba(0, 0, 0, 0.2);
}

.profile-container h1 {
    color: #ff6f61;
    font-size: 2rem;
    margin-bottom: 20px;
}

.profile-container p {
    font-size: 1.1rem;
    color: #333;
    margin: 12px 0;
}

/* ===== Buttons ===== */
.profile-container a {
    display: inline-block;
    margin-top: 25px;
    padding: 12px 25px;
    background-color: #ff6f61;
    color: #fff;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    font-size: 1rem;
    transition: background 0.3s, transform 0.1s;
}

.profile-container a:hover {
    background-color: #e65c4f;
    transform: translateY(-2px);
}

/* ===== Responsive ===== */
@media (max-width: 600px) {
    nav {
        flex-direction: column;
        padding: 15px 20px;
    }

    nav ul {
        flex-direction: column;
        gap: 15px;
        margin-top: 10px;
    }

    .profile-container {
        margin: 60px 20px;
        padding: 30px 20px;
    }

    .profile-container h1 {
        font-size: 1.8rem;
    }

    .profile-container p {
        font-size: 1rem;
    }

    .profile-container a {
        width: 100%;
        padding: 12px 0;
    }
}
</style>

</head>

<body>


    <div class="profile-container">
        <h1>Welcome, <?= htmlspecialchars($name) ?>!</h1>
        <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
        <p><strong>User ID:</strong> <?= htmlspecialchars($user_id) ?></p>

        <a href="logout.php">Logout</a>
    </div>

</body>

</html>