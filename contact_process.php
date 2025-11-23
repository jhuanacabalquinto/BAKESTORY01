<?php
// Start session
session_start();

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get and sanitize form inputs
    $name = htmlspecialchars(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $subject = htmlspecialchars(trim($_POST['subject']));
    $message = htmlspecialchars(trim($_POST['message']));

    // Basic validation
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $_SESSION['contact_error'] = "All fields are required.";
        header("Location: contact.php");
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['contact_error'] = "Please enter a valid email address.";
        header("Location: contact.php");
        exit();
    }

    // Recipient email
    $to = "info@bakestory.com"; // Replace with your bakery email

    // Email headers
    $headers = "From: $name <$email>\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";

    // Email content
    $body = "
        <h2>Contact Form Submission</h2>
        <p><strong>Name:</strong> {$name}</p>
        <p><strong>Email:</strong> {$email}</p>
        <p><strong>Subject:</strong> {$subject}</p>
        <p><strong>Message:</strong><br>{$message}</p>
    ";

    // Send email
    if (mail($to, $subject, $body, $headers)) {
        $_SESSION['contact_success'] = "Thank you for contacting us, $name! We will get back to you soon.";
        header("Location: contact.php");
        exit();
    } else {
        $_SESSION['contact_error'] = "Sorry, something went wrong. Please try again later.";
        header("Location: contact.php");
        exit();
    }

} else {
    // If form not submitted, redirect
    header("Location: contact.php");
    exit();
}
?>
