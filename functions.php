<?php
// Helper functions for Velvet Vogue website

// Include database connection
require_once 'db.php';

// Function to sanitize input data
function sanitize_input($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return mysqli_real_escape_string($conn, $data);
}

// Function to check if user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// Function to check if user is admin
function is_admin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

// Function to redirect with message
function redirect_with_message($url, $message, $type = 'success') {
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
    header("Location: $url");
    exit();
}

// Function to display messages
function display_message() {
    if (isset($_SESSION['message'])) {
        $message = $_SESSION['message'];
        $type = $_SESSION['message_type'] ?? 'info';

        echo "<div class='alert alert-{$type} alert-dismissible fade show' role='alert'>
                {$message}
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>";

        // Clear the message after displaying
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
    }
}

// Function to format price
function format_price($price) {
    return '₹' . number_format($price, 2);
}

// Function to get product image path
function get_product_image($image_name) {
    return 'images/' . $image_name;
}

// Function to generate slug from string
function create_slug($string) {
    $string = strtolower($string);
    $string = preg_replace('/[^a-z0-9\s-]/', '', $string);
    $string = preg_replace('/[\s-]+/', '-', $string);
    $string = trim($string, '-');
    return $string;
}

// Function to get category name by ID
function get_category_name($category_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT name FROM categories WHERE id = ?");
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc()['name'] ?? 'Unknown';
}

// Function to get products by category
function get_products_by_category($category_id, $limit = null) {
    global $conn;
    $sql = "SELECT * FROM products WHERE category_id = ? AND active = 1 ORDER BY created_at DESC";
    if ($limit) {
        $sql .= " LIMIT " . (int)$limit;
    }

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    return $stmt->get_result();
}

// Function to get featured products
function get_featured_products($limit = 8) {
    global $conn;
    $sql = "SELECT * FROM products WHERE featured = 1 AND active = 1 ORDER BY created_at DESC LIMIT ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    return $stmt->get_result();
}

// Function to search products
function search_products($search_term) {
    global $conn;
    $search_term = sanitize_input($search_term);
    $sql = "SELECT * FROM products WHERE (name LIKE ? OR description LIKE ?) AND active = 1";
    $search_param = "%{$search_term}%";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $search_param, $search_param);
    $stmt->execute();
    return $stmt->get_result();
}

// Function to get cart items count
function get_cart_count() {
    if (!isset($_SESSION['cart'])) {
        return 0;
    }
    return array_sum($_SESSION['cart']);
}

// Function to calculate cart total
function get_cart_total() {
    global $conn;
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        return 0;
    }

    $total = 0;
    $product_ids = array_keys($_SESSION['cart']);

    if (empty($product_ids)) {
        return 0;
    }

    $placeholders = str_repeat('?,', count($product_ids) - 1) . '?';
    $sql = "SELECT id, price FROM products WHERE id IN ($placeholders)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(str_repeat('i', count($product_ids)), ...$product_ids);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($product = $result->fetch_assoc()) {
        $quantity = $_SESSION['cart'][$product['id']];
        $total += $product['price'] * $quantity;
    }

    return $total;
}

// Function to get user by email
function get_user_by_email($email) {
    global $conn;
    $stmt = $conn->prepare("SELECT id, first_name, last_name, email, password, phone, role, active FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Function to verify password
function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

// Function to generate CSRF token
function generate_csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Function to verify CSRF token
function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && $_SESSION['csrf_token'] === $token;
}

// Function to upload image
function upload_image($file, $target_dir = "uploads/") {
    $target_file = $target_dir . basename($file["name"]);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if image file is a actual image or fake image
    $check = getimagesize($file["tmp_name"]);
    if ($check === false) {
        return false;
    }

    // Check file size (5MB limit)
    if ($file["size"] > 5000000) {
        return false;
    }

    // Allow certain file formats
    if (!in_array($imageFileType, ["jpg", "jpeg", "png", "gif", "webp"])) {
        return false;
    }

    // Generate unique filename
    $new_filename = uniqid() . '.' . $imageFileType;
    $target_file = $target_dir . $new_filename;

    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return $new_filename;
    }

    return false;
}

// Function to resize image
function resize_image($file, $width, $height, $target_dir = "uploads/") {
    $imageFileType = strtolower(pathinfo($file, PATHINFO_EXTENSION));

    switch ($imageFileType) {
        case 'jpg':
        case 'jpeg':
            $image = imagecreatefromjpeg($file);
            break;
        case 'png':
            $image = imagecreatefrompng($file);
            break;
        case 'gif':
            $image = imagecreatefromgif($file);
            break;
        case 'webp':
            $image = imagecreatefromwebp($file);
            break;
        default:
            return false;
    }

    $new_image = imagecreatetruecolor($width, $height);
    imagecopyresampled($new_image, $image, 0, 0, 0, 0, $width, $height, imagesx($image), imagesy($image));

    $new_filename = uniqid() . '.' . $imageFileType;
    $target_file = $target_dir . $new_filename;

    switch ($imageFileType) {
        case 'jpg':
        case 'jpeg':
            imagejpeg($new_image, $target_file, 90);
            break;
        case 'png':
            imagepng($new_image, $target_file, 9);
            break;
        case 'gif':
            imagegif($new_image, $target_file);
            break;
        case 'webp':
            imagewebp($new_image, $target_file, 90);
            break;
    }

    imagedestroy($image);
    imagedestroy($new_image);

    return $new_filename;
}
?>
