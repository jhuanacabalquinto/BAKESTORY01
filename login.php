<?php
session_start();
include 'includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $name, $hash);
        $stmt->fetch();
        if (password_verify($password, $hash)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['username'] = $name;
            header("Location: index.php");
            exit;
        } else {
            $error = "Invalid email or password!";
        }
    } else {
        $error = "Invalid email or password!";
    }
    $stmt->close();
}
?>
<style>
    <style><style>:root {
        --primary-color: #D2B48C;
        /* Tan */
        --secondary-color: #8B4513;
        /* SaddleBrown */
        --accent-color: #8B4513;
        /* Errors */
        --card-background: #FFF8DC;
        /* Cornsilk */
        --border-color: #8B4513;
        --box-shadow: 0 4px 12px rgba(139, 69, 19, 0.2);
    }

    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: 'Arial', sans-serif;
        background-color: var(--card-background);
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 20px;
    }

    .auth-form {
        background-color: #fff;
        padding: 40px 30px;
        border-radius: 10px;
        box-shadow: var(--box-shadow);
        width: 100%;
        max-width: 400px;
        text-align: center;
        animation: fadeIn 0.7s ease-in-out;
    }

    .auth-form h1 {
        color: var(--secondary-color);
        margin-bottom: 30px;
        font-size: 1.8rem;
    }

    .auth-form .error {
        color: var(--accent-color);
        background-color: #FFF0E0;
        border: 1px solid var(--accent-color);
        padding: 10px;
        border-radius: 4px;
        margin-bottom: 20px;
        font-weight: bold;
    }

    .auth-form form {
        display: flex;
        flex-direction: column;
        gap: 15px;
        text-align: left;
    }

    .auth-form input[type="email"],
    .auth-form input[type="password"] {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid var(--border-color);
        border-radius: 6px;
        font-size: 1rem;
        transition: border-color 0.3s, box-shadow 0.3s;
    }

    .auth-form input:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 6px rgba(210, 180, 140, 0.6);
        outline: none;
    }

    .auth-form button {
        background-color: var(--primary-color);
        color: #fff;
        border: none;
        padding: 12px 20px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 1rem;
        font-weight: bold;
        transition: background-color 0.3s, transform 0.1s;
    }

    .auth-form button:hover {
        background-color: var(--secondary-color);
    }

    .auth-form button:active {
        transform: translateY(1px);
    }

    .auth-form a {
        color: var(--primary-color);
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s;
    }

    .auth-form a:hover {
        color: var(--secondary-color);
    }

    /* Fixed Floating Home Button */
    .btn-floating {
        position: fixed;
        bottom: 20px;
        right: 20px;
        background-color: var(--primary-color);
        color: #fff;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        text-align: center;
        line-height: 50px;
        font-size: 1.5rem;
        text-decoration: none;
        box-shadow: var(--box-shadow);
        transition: background-color 0.3s, transform 0.2s;
        z-index: 1000;
    }

    .btn-floating:hover {
        background-color: var(--secondary-color);
        transform: translateY(-3px);
    }

    .auth-form .register-link,
    .auth-form .admin-link {
        margin-top: 15px;
        font-size: 0.9rem;
        text-align: center;
    }

    @media (max-width:500px) {
        .auth-form {
            padding: 30px 20px;
        }

        .auth-form h1 {
            font-size: 1.5rem;
        }

        .btn-floating {
            width: 45px;
            height: 45px;
            line-height: 45px;
            font-size: 1.3rem;
        }
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

</style>

</style>
<section class="auth-form">
    <h1>User Login</h1>
    <?php if (isset($error))
        echo '<p class="error">' . $error . '</p>'; ?>
    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <!-- Links below the form -->
    <p class="register-link">
        Don't have an account? <a href="register.php">Register here</a>
    </p>
    <p class="admin-link">
        Are you an admin? <a href="admin/admin_login.php">Go to Admin Login</a>
    </p>

    <!-- Floating Back to Home Button -->
    <a href="index.php" class="btn-floating"> Home</a>
</section>