<?php
session_start();


if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    header("Location: pages/contact.php?status=invalid");
    exit();
}

// Sanitize inputs
$name = htmlspecialchars(trim($_POST['name'] ?? ''), ENT_QUOTES, 'UTF-8');
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$phone = htmlspecialchars(trim($_POST['phone'] ?? ''), ENT_QUOTES, 'UTF-8');
$product = htmlspecialchars(trim($_POST['product'] ?? ''), ENT_QUOTES, 'UTF-8');
$message = htmlspecialchars(trim($_POST['message'] ?? ''), ENT_QUOTES, 'UTF-8');

// Honeypot check
if (!empty($_POST['website_url'])) {
    // Bot detected – silent fail or log
    header("Location: pages/contact.php?status=invalid");
    exit();
}

// Server-side validation
if (empty($name) || strlen($name) < 2 || strlen($name) > 100 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    empty($phone) || !preg_match('/^\+?[0-9]{9,15}$/', $phone) ||
    empty($message) || strlen($message) < 10 || strlen($message) > 1000) {
    header("Location: pages/contact.php?status=invalid");
    exit();
}

// Send email (basic mail() – upgrade to PHPMailer after hosting)
$to = "info@greengenesis.co.tz"; // CHANGE THIS
$subject = "New Website Inquiry - $product";
$body = "Name: $name\nEmail: $email\nPhone: $phone\nInterested In: $product\nMessage:\n$message";
$headers = "From: no-reply@greengenesis.co.tz\r\nReply-To: $email\r\n";

if (mail($to, $subject, $body, $headers)) {
    header("Location: pages/contact.php?status=success");
} else {
    header("Location: pages/contact.php?status=error");
}
exit();
?>