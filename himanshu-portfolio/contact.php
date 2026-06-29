<?php
/**
 * Contact Form Handler (contact.php)
 * Receives AJAX form submissions, validates data, protects against spam,
 * and saves messages securely into the MySQL database.
 */

header('Content-Type: application/json');

// Prevent direct GET access
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method Not Allowed']);
    exit;
}

require_once 'config/db.php';

// 1. Spam Protection: Honeypot Check
if (isset($_POST['honeypot']) && !empty($_POST['honeypot'])) {
    // Treat as success silently so spambots think they succeeded
    echo json_encode(['status' => 'success', 'message' => 'Message sent successfully.']);
    exit;
}

// 2. Retrieve and Sanitize Inputs
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

// 3. Validation
$errors = [];

if (empty($name)) {
    $errors['name'] = 'Name is required.';
}

if (empty($email)) {
    $errors['email'] = 'Email is required.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address.';
}

if (empty($subject)) {
    $errors['subject'] = 'Subject is required.';
}

if (empty($message)) {
    $errors['message'] = 'Message is required.';
}

// If validation fails, return errors
if (!empty($errors)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'errors' => $errors]);
    exit;
}

try {
    // 4. Save to Database using Secure Prepared Statement
    $sql = "INSERT INTO contacts (name, email, message) VALUES (:name, :email, :message)";
    $stmt = $pdo->prepare($sql);
    
    // Bind parameters and execute
    $stmt->execute([
        ':name'    => htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
        ':email'   => filter_var($email, FILTER_SANITIZE_EMAIL),
        ':message' => htmlspecialchars($message, ENT_QUOTES, 'UTF-8')
    ]);

    // Optional: You can send an email here using mail() if configured

    echo json_encode(['status' => 'success', 'message' => 'Thank you! Your message has been sent successfully.']);
    exit;

} catch (PDOException $e) {
    // Log error in a real environment
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Server error. Please try again later.']);
    exit;
}
?>
