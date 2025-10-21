<?php
// AJAX endpoint for removing items from cart
session_start();
require_once '../functions.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => 'Unknown error'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = (int)$_POST['product_id'];

    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);

        $response = [
            'success' => true,
            'message' => 'Item removed from cart',
            'cart_count' => array_sum($_SESSION['cart'])
        ];
    } else {
        $response['message'] = 'Item not found in cart';
    }
}

echo json_encode($response);
?>
