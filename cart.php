<?php
// Start session
session_start();

// Include necessary files
require_once 'functions.php';
require_once 'header.php';

// Set page title
$page_title = "Shopping Cart";

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle cart actions
if (isset($_POST['action'])) {
    $product_id = (int)$_POST['product_id'];

    switch ($_POST['action']) {
        case 'add':
            $quantity = (int)($_POST['quantity'] ?? 1);
            $_SESSION['cart'][$product_id] = ($_SESSION['cart'][$product_id] ?? 0) + $quantity;
            break;

        case 'update':
            $quantity = (int)$_POST['quantity'];
            if ($quantity > 0) {
                $_SESSION['cart'][$product_id] = $quantity;
            } else {
                unset($_SESSION['cart'][$product_id]);
            }
            break;

        case 'remove':
            unset($_SESSION['cart'][$product_id]);
            break;

        case 'clear':
            $_SESSION['cart'] = [];
            break;
    }

    // Redirect to prevent form resubmission
    header("Location: cart.php");
    exit();
}

// Get cart items
$cart_items = [];
$cart_total = 0;

if (!empty($_SESSION['cart'])) {
    $product_ids = array_keys($_SESSION['cart']);
    $placeholders = str_repeat('?,', count($product_ids) - 1) . '?';

    $sql = "SELECT * FROM products WHERE id IN ($placeholders) AND active = 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(str_repeat('i', count($product_ids)), ...$product_ids);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($product = $result->fetch_assoc()) {
        $quantity = $_SESSION['cart'][$product['id']];
        $subtotal = $product['price'] * $quantity;
        $cart_total += $subtotal;

        $cart_items[] = [
            'product' => $product,
            'quantity' => $quantity,
            'subtotal' => $subtotal
        ];
    }
}
?>

<!-- Cart Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 mb-4">
                <h1 class="display-5 fw-bold">
                    <i class="bi bi-cart3 me-3"></i>Shopping Cart
                </h1>
                <p class="lead text-muted">
                    Review your items and proceed to checkout
                </p>
            </div>
        </div>

        <?php if (empty($cart_items)): ?>
            <!-- Empty Cart -->
            <div class="row">
                <div class="col-12 text-center py-5">
                    <i class="bi bi-cart-x fs-1 text-muted mb-4"></i>
                    <h2 class="text-muted mb-3">Your cart is empty</h2>
                    <p class="text-muted mb-4">Looks like you haven't added any items to your cart yet.</p>
                    <a href="products.php" class="btn btn-primary btn-lg">
                        <i class="bi bi-shop me-2"></i>Start Shopping
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="row">
                <!-- Cart Items -->
                <div class="col-lg-8">
                    <div class="card shadow-sm">
                        <div class="card-header bg-white">
                            <h5 class="card-title mb-0">
                                Cart Items (<?php echo count($cart_items); ?>)
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            <?php foreach ($cart_items as $item): ?>
                                <div class="cart-item d-flex align-items-center p-3 border-bottom">
                                    <div class="flex-shrink-0 me-3">
                                        <img src="images/<?php echo htmlspecialchars($item['product']['image']); ?>"
                                             alt="<?php echo htmlspecialchars($item['product']['name']); ?>"
                                             class="rounded"
                                             style="width: 80px; height: 80px; object-fit: cover;">
                                    </div>

                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">
                                            <a href="product.php?id=<?php echo $item['product']['id']; ?>"
                                               class="text-decoration-none">
                                                <?php echo htmlspecialchars($item['product']['name']); ?>
                                            </a>
                                        </h6>
                                        <p class="text-muted mb-1 small">
                                            <?php echo htmlspecialchars(substr($item['product']['description'], 0, 100)); ?>...
                                        </p>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="quantity-controls d-flex align-items-center">
                                                <form method="POST" class="d-inline me-2">
                                                    <input type="hidden" name="action" value="update">
                                                    <input type="hidden" name="product_id" value="<?php echo $item['product']['id']; ?>">
                                                    <div class="input-group input-group-sm">
                                                        <button type="submit" name="quantity" value="<?php echo max(1, $item['quantity'] - 1); ?>"
                                                                class="btn btn-outline-secondary">-</button>
                                                        <span class="input-group-text"><?php echo $item['quantity']; ?></span>
                                                        <button type="submit" name="quantity" value="<?php echo $item['quantity'] + 1; ?>"
                                                                class="btn btn-outline-secondary">+</button>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="text-end">
                                                <div class="fw-bold text-primary">
                                                    <?php echo format_price($item['subtotal']); ?>
                                                </div>
                                                <div class="text-muted small">
                                                    <?php echo format_price($item['product']['price']); ?> each
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex-shrink-0 ms-3">
                                        <form method="POST" class="d-inline"
                                              onsubmit="return confirm('Remove this item from cart?')">
                                            <input type="hidden" name="action" value="remove">
                                            <input type="hidden" name="product_id" value="<?php echo $item['product']['id']; ?>">
                                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; ?>

                            <!-- Clear Cart -->
                            <div class="p-3 border-top">
                                <form method="POST" class="d-inline"
                                      onsubmit="return confirm('Clear entire cart?')">
                                    <input type="hidden" name="action" value="clear">
                                    <button type="submit" class="btn btn-outline-danger">
                                        <i class="bi bi-trash me-2"></i>Clear Cart
                                    </button>
                                </form>
                                <a href="products.php" class="btn btn-outline-primary float-end">
                                    <i class="bi bi-arrow-left me-2"></i>Continue Shopping
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cart Summary -->
                <div class="col-lg-4">
                    <div class="card shadow-sm sticky-top" style="top: 100px;">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-receipt me-2"></i>Cart Summary
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-3">
                                <span>Subtotal (<?php echo count($cart_items); ?> items)</span>
                                <span><?php echo format_price($cart_total); ?></span>
                            </div>

                            <div class="d-flex justify-content-between mb-3">
                                <span>Shipping</span>
                                <span class="text-success">FREE</span>
                            </div>

                            <div class="d-flex justify-content-between mb-3">
                                <span>Tax</span>
                                <span><?php echo format_price($cart_total * 0.08); ?></span>
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between fw-bold fs-5 mb-4">
                                <span>Total</span>
                                <span class="text-primary">
                                    <?php echo format_price($cart_total * 1.08); ?>
                                </span>
                            </div>

                            <?php if (is_logged_in()): ?>
                                <a href="checkout.php" class="btn btn-primary w-100 btn-lg mb-3">
                                    <i class="bi bi-credit-card me-2"></i>Proceed to Checkout
                                </a>
                            <?php else: ?>
                                <div class="alert alert-info">
                                    <i class="bi bi-info-circle me-2"></i>
                                    Please <a href="login.php?redirect=cart.php" class="alert-link">login</a>
                                    or <a href="register.php?redirect=cart.php" class="alert-link">register</a>
                                    to proceed to checkout.
                                </div>
                                <a href="login.php?redirect=cart.php" class="btn btn-primary w-100 btn-lg mb-3">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Login to Checkout
                                </a>
                            <?php endif; ?>

                            <div class="text-center">
                                <small class="text-muted">
                                    <i class="bi bi-shield-check me-1"></i>
                                    Secure checkout with SSL encryption
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Promo Code -->
                    <div class="card shadow-sm mt-3">
                        <div class="card-body">
                            <h6 class="card-title">Have a promo code?</h6>
                            <form>
                                <div class="input-group">
                                    <input type="text" class="form-control" placeholder="Enter promo code">
                                    <button class="btn btn-outline-primary" type="button">Apply</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recommended Products -->
            <div class="row mt-5">
                <div class="col-12">
                    <h3 class="mb-4">You might also like</h3>
                </div>
            </div>

            <div class="row g-4">
                <?php
                // Get 4 random featured products
                $featured_products = get_featured_products(4);
                if ($featured_products && $featured_products->num_rows > 0):
                    while ($product = $featured_products->fetch_assoc()):
                ?>
                    <div class="col-lg-3 col-md-6">
                        <div class="product-card">
                            <div class="product-image">
                                <img src="images/<?php echo htmlspecialchars($product['image']); ?>"
                                     alt="<?php echo htmlspecialchars($product['name']); ?>">
                                <div class="product-overlay">
                                    <button class="btn btn-primary btn-sm add-to-cart-btn"
                                            data-product-id="<?php echo $product['id']; ?>"
                                            data-product-name="<?php echo htmlspecialchars($product['name']); ?>"
                                            data-product-price="<?php echo $product['price']; ?>">
                                        <i class="bi bi-cart-plus"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="product-info">
                                <h6 class="product-title">
                                    <a href="product.php?id=<?php echo $product['id']; ?>" class="text-decoration-none">
                                        <?php echo htmlspecialchars($product['name']); ?>
                                    </a>
                                </h6>
                                <div class="product-price">
                                    <?php echo format_price($product['price']); ?>
                                </div>
                                <button class="btn btn-outline-primary w-100 btn-sm add-to-cart-btn"
                                        data-product-id="<?php echo $product['id']; ?>"
                                        data-product-name="<?php echo htmlspecialchars($product['name']); ?>"
                                        data-product-price="<?php echo $product['price']; ?>">
                                    Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                <?php
                    endwhile;
                endif;
                ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php
require_once 'footer.php';
?>
