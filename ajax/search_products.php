<?php
// AJAX endpoint for product search
require_once '../functions.php';

header('Content-Type: application/json');

$response = ['success' => false, 'products' => []];

if (isset($_GET['query'])) {
    $search_term = sanitize_input($_GET['query']);
    $products_result = search_products($search_term);

    if ($products_result && $products_result->num_rows > 0) {
        while ($product = $products_result->fetch_assoc()) {
            $response['products'][] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image']
            ];
        }
        $response['success'] = true;
    }
}

echo json_encode($response);
?>
