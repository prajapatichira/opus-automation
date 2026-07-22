<?php
/**
 * OPUS AUTOMATION - Contact Form Processor (PHP Backend)
 */

require_once __DIR__ . '/config.php';

// Set response header for AJAX requests
$is_ajax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

if ($is_ajax) {
    header('Content-Type: application/json');
}

// Only handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitize and extract inputs
    $full_name = sanitize_input($_POST['full_name'] ?? '');
    $email     = sanitize_input($_POST['email'] ?? '');
    $phone     = sanitize_input($_POST['phone'] ?? '');
    $product   = sanitize_input($_POST['product_interest'] ?? 'General Inquiry');
    $message   = sanitize_input($_POST['message'] ?? '');

    // Validation
    $errors = [];

    if (empty($full_name)) {
        $errors[] = 'Full name is required.';
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email address is required.';
    }

    if (empty($phone)) {
        $errors[] = 'Phone number is required.';
    }

    if (empty($message)) {
        $errors[] = 'Project details message is required.';
    }

    // Process result
    if (empty($errors)) {
        // In a live production setup, email would be dispatched using mail() or PHPMailer:
        /*
        $to = SITE_EMAIL;
        $subject = "New Inquiry from $full_name - $product";
        $body = "Name: $full_name\nEmail: $email\nPhone: $phone\nProduct: $product\n\nMessage:\n$message";
        $headers = "From: webmaster@opusautomation.com\r\nReply-To: $email";
        mail($to, $subject, $body, $headers);
        */

        if ($is_ajax) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Thank you for contacting Opus Automation! Your inquiry has been logged successfully.',
                'data' => [
                    'name' => $full_name,
                    'email' => $email,
                    'product' => $product
                ]
            ]);
            exit;
        } else {
            header('Location: index.php?status=success#contact');
            exit;
        }

    } else {

        if ($is_ajax) {
            echo json_encode([
                'status' => 'error',
                'errors' => $errors
            ]);
            exit;
        } else {
            $_SESSION['contact_errors'] = $errors;
            header('Location: index.php?status=error#contact');
            exit;
        }
    }

} else {
    // Direct access forbidden
    header('Location: index.php');
    exit;
}
