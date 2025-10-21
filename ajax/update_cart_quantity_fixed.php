<?php
// AJAX endpoint for updating cart quantity
session_start();
require_once '../functions.php';

header('Content-Type: application/json');

$response = array('success' => false, 'message' => 'Unknown error');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = (int)$_POST['product_id'];
    $action = $_POST['action'];

    if (isset($_SESSION['cart'][$product_id])) {
        switch ($action) {
            case 'increase':
                $_SESSION['cart'][$product_id]++;
                break;
            case 'decrease':
                $_SESSION['cart'][$product_id]--;
                if ($_SESSION['cart'][$product_id] <= 0) {
                    unset($_SESSION['cart'][$product_id]);
                }
                break;
        }

        $response = array(
            'success' => true,
            'message' => 'Cart updated',
            'cart_count' => array_sum($_SESSION['cart'])
        );
    } else {
        $response['message'] = 'Item not found in cart';
    }
}

echo json_encode($response);
?>
