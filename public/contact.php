<?php

// Allow CORS from a specific domain (more secure than *)
$allowed_origin = 'https://rcn-new-web.vercel.app';

// Handle CORS preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    header("Access-Control-Allow-Origin: $allowed_origin");
    header("Access-Control-Allow-Methods: POST, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type");
    http_response_code(200);
    exit;
}

// Actual CORS headers
header("Access-Control-Allow-Origin: $allowed_origin");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header('Content-Type: application/json');

// Autoload PHPMailer via Composer
require __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// ✅ Retrieve POST data safely
$contactType = $_POST['contact-type'] ?? '';
$name        = trim($_POST['name'] ?? '');
$email       = trim($_POST['email'] ?? '');
$message     = trim($_POST['message'] ?? '');

// ✅ Validate required fields
if (empty($name) || empty($email) || empty($message)) {
    echo json_encode([
        'success' => false,
        'message' => 'All fields (name, email, message) are required.'
    ]);
    exit;
}

// ✅ Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid email format.'
    ]);
    exit;
}

$mail = new PHPMailer(true);

try {
    // Mail server settings
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'faisalosmannorthsouth@gmail.com';       // ✅ Your Gmail
    $mail->Password   = 'xeuwjtyhhgpvzxbj';                      // ✅ Your App Password
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    // Email metadata
    $mail->setFrom($email, $name);
    $mail->addAddress('faisalosmannorthsouth@gmail.com');        // ✅ Your recipient email

    // Email content
    $mail->isHTML(false);
    $mail->Subject = $contactType === 'quote' ? 'Quote Request' : 'New Contact Message';
    $mail->Body    = <<<EOD
Name: $name
Email: $email
Contact Type: $contactType

Message:
$message
EOD;

    $mail->send();

    echo json_encode([
        'success' => true,
        'message' => 'Message sent successfully.'
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Mailer Error: ' . $mail->ErrorInfo
    ]);
}
