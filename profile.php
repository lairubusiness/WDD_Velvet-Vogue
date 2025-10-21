<?php
// Start session
session_start();

// Include necessary files
require_once 'functions.php';
require_once 'header.php';

// Check if user is logged in
if (!is_logged_in()) {
    header("Location: login.php?redirect=profile.php");
    exit();
}

// Set page title
$page_title = "My Profile";

// Handle profile update
$message = '';
$message_type = 'info';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = sanitize_input($_POST['first_name']);
    $last_name = sanitize_input($_POST['last_name']);
    $email = sanitize_input($_POST['email']);
    $phone = sanitize_input($_POST['phone']);
    $address = sanitize_input($_POST['address']);

    // Validate input
    $errors = [];

    if (empty($first_name)) $errors[] = 'First name is required';
    if (empty($last_name)) $errors[] = 'Last name is required';
    if (empty($email)) $errors[] = 'Email is required';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address';

    // Check if email is already taken by another user
    if (empty($errors)) {
        $existing_user = get_user_by_email($email);
        if ($existing_user && $existing_user['id'] != $_SESSION['user_id']) {
            $errors[] = 'This email is already registered to another account';
        }
    }

    if (empty($errors)) {
        // Update user profile
        $stmt = $conn->prepare("UPDATE users SET first_name = ?, last_name = ?, email = ?, phone = ?, address = ? WHERE id = ?");
        $stmt->bind_param("sssssi", $first_name, $last_name, $email, $phone, $address, $_SESSION['user_id']);

        if ($stmt->execute()) {
            // Update session variables
            $_SESSION['user_name'] = $first_name . ' ' . $last_name;
            $_SESSION['user_email'] = $email;

            $message = 'Profile updated successfully!';
            $message_type = 'success';
        } else {
            $message = 'Failed to update profile. Please try again.';
            $message_type = 'danger';
        }
    } else {
        $message = implode('<br>', $errors);
        $message_type = 'danger';
    }
}

// Get current user data
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Get user's recent orders (if orders table exists)
$recent_orders = [];
$orders_sql = "SELECT id, order_date, total_amount, status FROM orders WHERE user_id = ? ORDER BY order_date DESC LIMIT 5";
if ($conn->query("SHOW TABLES LIKE 'orders'")->num_rows > 0) {
    $stmt = $conn->prepare($orders_sql);
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $recent_orders = $stmt->get_result();
}
?>

<!-- Profile Header -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="display-5 fw-bold text-center mb-3">
                    <i class="bi bi-person-circle me-3"></i>My Profile
                </h1>
                <p class="lead text-muted text-center">
                    Manage your account information and preferences
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Profile Content -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Profile Information -->
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-person-gear me-2"></i>Account Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($message)): ?>
                            <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                                <?php echo $message; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST">
                            <!-- CSRF Token -->
                            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="first_name" class="form-label">First Name</label>
                                    <input type="text"
                                           class="form-control"
                                           id="first_name"
                                           name="first_name"
                                           required
                                           value="<?php echo htmlspecialchars($user['first_name']); ?>">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="last_name" class="form-label">Last Name</label>
                                    <input type="text"
                                           class="form-control"
                                           id="last_name"
                                           name="last_name"
                                           required
                                           value="<?php echo htmlspecialchars($user['last_name']); ?>">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email"
                                       class="form-control"
                                       id="email"
                                       name="email"
                                       required
                                       value="<?php echo htmlspecialchars($user['email']); ?>">
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel"
                                       class="form-control"
                                       id="phone"
                                       name="phone"
                                       value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                            </div>

                            <div class="mb-3">
                                <label for="address" class="form-label">Address</label>
                                <textarea class="form-control"
                                          id="address"
                                          name="address"
                                          rows="3"
                                          placeholder="Enter your full address"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="role" class="form-label">Account Type</label>
                                <input type="text"
                                       class="form-control"
                                       id="role"
                                       value="<?php echo ucfirst($user['role']); ?>"
                                       readonly>
                                <div class="form-text">
                                    Contact us to change your account type
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="member_since" class="form-label">Member Since</label>
                                <input type="text"
                                       class="form-control"
                                       id="member_since"
                                       value="<?php echo date('F j, Y', strtotime($user['created_at'])); ?>"
                                       readonly>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>Update Profile
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Account Statistics -->
                <div class="card shadow mb-4">
                    <div class="card-header bg-info text-white">
                        <h6 class="card-title mb-0">
                            <i class="bi bi-graph-up me-2"></i>Account Overview
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Total Orders:</span>
                            <span class="fw-bold">
                                <?php
                                if (isset($recent_orders)) {
                                    echo $recent_orders->num_rows;
                                } else {
                                    echo '0';
                                }
                                ?>
                            </span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Account Type:</span>
                            <span class="badge bg-primary"><?php echo ucfirst($user['role']); ?></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Status:</span>
                            <span class="badge bg-success">Active</span>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card shadow mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h6 class="card-title mb-0">
                            <i class="bi bi-gear me-2"></i>Quick Actions
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="orders.php" class="btn btn-outline-primary">
                                <i class="bi bi-receipt me-2"></i>View My Orders
                            </a>
                            <a href="cart.php" class="btn btn-outline-success">
                                <i class="bi bi-cart3 me-2"></i>My Cart
                            </a>
                            <button class="btn btn-outline-warning" onclick="changePassword()">
                                <i class="bi bi-key me-2"></i>Change Password
                            </button>
                            <a href="contact.php" class="btn btn-outline-info">
                                <i class="bi bi-envelope me-2"></i>Contact Support
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Recent Orders -->
                <?php if (isset($recent_orders) && $recent_orders->num_rows > 0): ?>
                    <div class="card shadow">
                        <div class="card-header bg-success text-white">
                            <h6 class="card-title mb-0">
                                <i class="bi bi-clock-history me-2"></i>Recent Orders
                            </h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="list-group list-group-flush">
                                <?php while ($order = $recent_orders->fetch_assoc()): ?>
                                    <div class="list-group-item">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <div class="fw-bold">Order #<?php echo $order['id']; ?></div>
                                                <small class="text-muted">
                                                    <?php echo date('M j, Y', strtotime($order['order_date'])); ?>
                                                </small>
                                            </div>
                                            <div class="text-end">
                                                <div class="fw-bold"><?php echo format_price($order['total_amount']); ?></div>
                                                <small class="badge bg-<?php
                                                    echo match($order['status']) {
                                                        'Pending' => 'warning',
                                                        'Processing' => 'info',
                                                        'Shipped' => 'primary',
                                                        'Delivered' => 'success',
                                                        'Cancelled' => 'danger',
                                                        default => 'secondary'
                                                    };
                                                ?>">
                                                    <?php echo $order['status']; ?>
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                            <div class="card-footer text-center">
                                <a href="orders.php" class="btn btn-sm btn-outline-primary">
                                    View All Orders
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<script>
// Change password function (placeholder for future implementation)
function changePassword() {
    alert('Password change functionality will be implemented soon!');
}

// Form validation
document.querySelector('form').addEventListener('submit', function(e) {
    const form = this;
    if (!form.checkValidity()) {
        e.preventDefault();
        e.stopPropagation();
    }
    form.classList.add('was-validated');
});
</script>

<?php
require_once 'footer.php';
?>
