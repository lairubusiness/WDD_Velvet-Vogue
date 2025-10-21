<?php
// AJAX endpoint for newsletter subscription
require_once '../functions.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => 'Unknown error'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize_input($_POST['email']);

    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Here you would typically:
        // 1. Check if email already exists in newsletter table
        // 2. Insert email into newsletter subscribers table
        // 3. Send confirmation email

        // For now, we'll just simulate success
        $response = [
            'success' => true,
            'message' => 'Successfully subscribed to newsletter!'
        ];
    } else {
        $response['message'] = 'Please enter a valid email address';
    }
}

echo json_encode($response);
?>
