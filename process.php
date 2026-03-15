<?php
session_start();

// ==================== TEST DATA FUNCTION ====================
function testData($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// ==================== SECURITY CHECKS ====================
if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    header("Location: pages/contact.php?status=invalid");
    exit;
}

// Honeypot check
if (!empty($_POST['website_url'])) {
    header("Location: pages/contact.php?status=invalid"); // Bot detected
    exit;
}

// ==================== SANITIZATION & VALIDATION ====================
$name     = testData($_POST['name'] ?? '');
$email    = filter_var(testData($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$phone    = testData($_POST['phone'] ?? '');
$product  = testData($_POST['product'] ?? '');
$message  = testData($_POST['message'] ?? '');

$errors = [];
if (strlen($name) < 2 || strlen($name) > 100) $errors[] = "Name invalid";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email invalid";
if (!preg_match('/^\+?[0-9]{9,15}$/', $phone)) $errors[] = "Phone invalid";
if (strlen($message) < 10) $errors[] = "Message too short";

if (!empty($errors)) {
    header("Location: pages/contact.php?status=error");
    exit;
}

// ==================== PHPMailer + GMAIL SMTP ====================
require_once 'includes/PHPMailer/src/Exception.php';
require_once 'includes/PHPMailer/src/PHPMailer.php';
require_once 'includes/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {
    // === GMAIL SMTP SETTINGS  ===
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'greengenesisinfo@gmail.com';   
    $mail->Password   = 'abcd efgh ijkl mnop';            
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // Sender & Recipient
    $mail->setFrom('greengenesisafrica@gmail.com', 'Green Genesis Africa LTD');
    $mail->addAddress('greengenesisafrica@gmail.com', 'Green Genesis Africa'); 
    $mail->addReplyTo($email, $name);

    // Content
    $mail->isHTML(true);
    $mail->Subject = "New Inquiry from Website - $name";
    $mail->Body    = "
        <h3>New Inquiry Received</h3>
        <p><strong>Name:</strong> $name</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Phone:</strong> $phone</p>
        <p><strong>Interested In:</strong> $product</p>
        <p><strong>Message:</strong><br>$message</p>
        <hr>
        <small>Sent from Green Genesis Africa Website</small>
    ";

    $mail->send();

    // Success
    header("Location: pages/contact.php?status=success");
    exit;

} catch (Exception $e) {
    header("Location: pages/contact.php?status=error");
    exit;
}
?>