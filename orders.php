<?php
// Start session
session_start();

// Include necessary files
require_once 'functions.php';
require_once 'header.php';

// Check if user is logged in
if (!is_logged_in()) {
    header("Location: login.php?redirect=orders.php");
    exit();
}

// Set page title
$page_title = "My Orders";

// Get user's orders
$orders = [];
$orders_sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC";

if ($conn->query("SHOW TABLES LIKE 'orders'")->num_rows > 0) {
    $stmt = $conn->prepare($orders_sql);
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $orders = $stmt->get_result();
}
?>

<!-- Orders Header -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="display-5 fw-bold text-center mb-3">
                    <i class="bi bi-receipt me-3"></i>My Orders
                </h1>
                <p class="lead text-muted text-center">
                    Track and manage your order history
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Orders Content -->
<section class="py-5">
    <div class="container">
        <?php if ($orders && $orders->num_rows > 0): ?>
            <div class="row">
                <?php while ($order = $orders->fetch_assoc()): ?>
                    <div class="col-12 mb-4">
                        <div class="card shadow">
                            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="mb-0">
                                        Order #<?php echo $order['id']; ?>
                                        <span class="badge bg-<?php
                                            echo match($order['status']) {
                                                'Pending' => 'warning',
                                                'Processing' => 'info',
                                                'Shipped' => 'primary',
                                                'Delivered' => 'success',
                                                'Cancelled' => 'danger',
                                                default => 'secondary'
                                            };
                                        ?> ms-2">
                                            <?php echo $order['status']; ?>
                                        </span>
                                    </h5>
                                    <small class="text-muted">
                                        Placed on <?php echo date('F j, Y \a\t g:i A', strtotime($order['order_date'])); ?>
                                    </small>
                                </div>
                                <div class="text-end">
                                    <div class="fw-bold fs-5 text-primary">
                                        <?php echo format_price($order['total_amount']); ?>
                                    </div>
                                    <small class="text-muted">
                                        <?php echo ucfirst($order['payment_method']); ?>
                                    </small>
                                </div>
                            </div>

                            <div class="card-body">
                                <!-- Order Items -->
                                <div class="row">
                                    <div class="col-md-8">
                                        <h6>Order Items:</h6>
                                        <?php
                                        // Get order items (if order_items table exists)
                                        $order_items = [];
                                        $items_sql = "SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?";
                                        if ($conn->query("SHOW TABLES LIKE 'order_items'")->num_rows > 0) {
                                            $stmt = $conn->prepare($items_sql);
                                            $stmt->bind_param("i", $order['id']);
                                            $stmt->execute();
                                            $order_items = $stmt->get_result();
                                        }

                                        if ($order_items && $order_items->num_rows > 0):
                                            while ($item = $order_items->fetch_assoc()):
                                        ?>
                                            <div class="d-flex align-items-center mb-3 p-3 bg-light rounded">
                                                <img src="images/<?php echo htmlspecialchars($item['image']); ?>"
                                                     alt="<?php echo htmlspecialchars($item['name']); ?>"
                                                     class="rounded me-3"
                                                     style="width: 60px; height: 60px; object-fit: cover;">
                                                <div class="flex-grow-1">
                                                    <h6 class="mb-1"><?php echo htmlspecialchars($item['name']); ?></h6>
                                                    <small class="text-muted">
                                                        Quantity: <?php echo $item['quantity']; ?> × <?php echo format_price($item['price']); ?>
                                                    </small>
                                                </div>
                                                <div class="text-end">
                                                    <div class="fw-bold">
                                                        <?php echo format_price($item['quantity'] * $item['price']); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php
                                            endwhile;
                                        else:
                                        ?>
                                            <p class="text-muted">Order details not available.</p>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Order Summary -->
                                    <div class="col-md-4">
                                        <div class="border-start ps-3">
                                            <h6>Order Summary:</h6>

                                            <?php if (!empty($order['shipping_address'])): ?>
                                                <div class="mb-3">
                                                    <strong>Shipping Address:</strong><br>
                                                    <small class="text-muted">
                                                        <?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?>
                                                    </small>
                                                </div>
                                            <?php endif; ?>

                                            <div class="d-flex justify-content-between mb-2">
                                                <span>Subtotal:</span>
                                                <span><?php echo format_price($order['total_amount'] * 0.92); ?></span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <span>Shipping:</span>
                                                <span class="text-success">FREE</span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <span>Tax:</span>
                                                <span><?php echo format_price($order['total_amount'] * 0.08); ?></span>
                                            </div>
                                            <hr>
                                            <div class="d-flex justify-content-between fw-bold">
                                                <span>Total:</span>
                                                <span class="text-primary fs-5">
                                                    <?php echo format_price($order['total_amount']); ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Order Actions -->
                                <div class="row mt-4">
                                    <div class="col-12">
                                        <div class="d-flex gap-2 justify-content-end">
                                            <?php if ($order['status'] === 'Delivered'): ?>
                                                <button class="btn btn-outline-primary" onclick="reorder(<?php echo $order['id']; ?>)">
                                                    <i class="bi bi-arrow-repeat me-1"></i>Reorder
                                                </button>
                                            <?php endif; ?>

                                            <?php if (in_array($order['status'], ['Pending', 'Processing'])): ?>
                                                <button class="btn btn-outline-danger" onclick="cancelOrder(<?php echo $order['id']; ?>)">
                                                    <i class="bi bi-x-circle me-1"></i>Cancel Order
                                                </button>
                                            <?php endif; ?>

                                            <button class="btn btn-outline-info" onclick="trackOrder(<?php echo $order['id']; ?>)">
                                                <i class="bi bi-truck me-1"></i>Track Order
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <!-- No Orders -->
            <div class="row">
                <div class="col-12 text-center py-5">
                    <i class="bi bi-receipt-x fs-1 text-muted mb-4"></i>
                    <h3 class="text-muted mb-3">No orders yet</h3>
                    <p class="text-muted mb-4">
                        You haven't placed any orders yet. Start shopping to see your orders here!
                    </p>
                    <a href="products.php" class="btn btn-primary btn-lg">
                        <i class="bi bi-shop me-2"></i>Start Shopping
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<script>
// Reorder function
function reorder(orderId) {
    if (confirm('Add all items from this order to your cart?')) {
        // AJAX call to reorder items
        fetch('ajax/reorder.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `order_id=${orderId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Items added to cart successfully!');
                window.location.href = 'cart.php';
            } else {
                alert('Failed to reorder items');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to reorder items');
        });
    }
}

// Cancel order function
function cancelOrder(orderId) {
    if (confirm('Are you sure you want to cancel this order? This action cannot be undone.')) {
        // AJAX call to cancel order
        fetch('ajax/cancel_order.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `order_id=${orderId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Order cancelled successfully');
                location.reload();
            } else {
                alert('Failed to cancel order');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to cancel order');
        });
    }
}

// Track order function
function trackOrder(orderId) {
    alert('Order tracking information will be displayed here. Order ID: ' + orderId);
}
</script>

<?php
require_once 'footer.php';
?>
