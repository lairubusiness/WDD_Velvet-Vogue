<?php
// AJAX endpoint for adding items to cart
session_start();
require_once '../functions.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => 'Unknown error'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = (int)$_POST['product_id'];
    $quantity = (int)($_POST['quantity'] ?? 1);

    // Get product details
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ? AND active = 1");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();

    if ($product) {
        // Initialize cart if not exists
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Add to cart
        $_SESSION['cart'][$product_id] = ($_SESSION['cart'][$product_id] ?? 0) + $quantity;

        $response = [
            'success' => true,
            'message' => 'Item added to cart',
            'cart_count' => array_sum($_SESSION['cart'])
        ];
    } else {
        $response['message'] = 'Product not found';
    }
}

echo json_encode($response);
?>
