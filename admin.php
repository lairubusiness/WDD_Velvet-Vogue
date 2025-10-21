<?php
// Start session
session_start();

// Include necessary files
require_once 'functions.php';
require_once 'header.php';

// Check if user is admin
if (!is_admin()) {
    header("Location: index.php");
    exit();
}

// Set page title
$page_title = "Admin Dashboard";

// Handle admin actions
$message = '';
$message_type = 'info';

if (isset($_POST['action'])) {
    switch ($_POST['action']) {
        case 'add_product':
            $name = sanitize_input($_POST['name']);
            $description = sanitize_input($_POST['description']);
            $price = (float)$_POST['price'];
            $category_id = (int)$_POST['category_id'];
            $image = '';

            // Handle image upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $image = upload_image($_FILES['image'], 'images/');
                if (!$image) {
                    $message = 'Failed to upload image';
                    $message_type = 'danger';
                    break;
                }
            }

            $stmt = $conn->prepare("INSERT INTO products (name, description, price, category_id, image, active, featured, created_at) VALUES (?, ?, ?, ?, ?, 1, 0, NOW())");
            $stmt->bind_param("ssdss", $name, $description, $price, $category_id, $image);

            if ($stmt->execute()) {
                $message = 'Product added successfully';
                $message_type = 'success';
            } else {
                $message = 'Failed to add product';
                $message_type = 'danger';
            }
            break;

        case 'update_product':
            $product_id = (int)$_POST['product_id'];
            $name = sanitize_input($_POST['name']);
            $description = sanitize_input($_POST['description']);
            $price = (float)$_POST['price'];
            $category_id = (int)$_POST['category_id'];
            $active = isset($_POST['active']) ? 1 : 0;
            $featured = isset($_POST['featured']) ? 1 : 0;

            $stmt = $conn->prepare("UPDATE products SET name = ?, description = ?, price = ?, category_id = ?, active = ?, featured = ? WHERE id = ?");
            $stmt->bind_param("ssdiiss", $name, $description, $price, $category_id, $active, $featured, $product_id);

            if ($stmt->execute()) {
                $message = 'Product updated successfully';
                $message_type = 'success';
            } else {
                $message = 'Failed to update product';
                $message_type = 'danger';
            }
            break;

        case 'delete_product':
            $product_id = (int)$_POST['product_id'];

            $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
            $stmt->bind_param("i", $product_id);

            if ($stmt->execute()) {
                $message = 'Product deleted successfully';
                $message_type = 'success';
            } else {
                $message = 'Failed to delete product';
                $message_type = 'danger';
            }
            break;
    }
}

// Get dashboard statistics
$stats = [];

// Total products
$result = $conn->query("SELECT COUNT(*) as count FROM products");
$stats['total_products'] = $result->fetch_assoc()['count'];

// Active products
$result = $conn->query("SELECT COUNT(*) as count FROM products WHERE active = 1");
$stats['active_products'] = $result->fetch_assoc()['count'];

// Featured products
$result = $conn->query("SELECT COUNT(*) as count FROM products WHERE featured = 1");
$stats['featured_products'] = $result->fetch_assoc()['count'];

// Total orders (if orders table exists)
$result = $conn->query("SELECT COUNT(*) as count FROM orders");
$stats['total_orders'] = $result->fetch_assoc()['count'] ?? 0;

// Total users
$result = $conn->query("SELECT COUNT(*) as count FROM users");
$stats['total_users'] = $result->fetch_assoc()['count'];

// Get recent products
$recent_products = $conn->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC LIMIT 5");

// Get all categories for forms
$categories = $conn->query("SELECT * FROM categories ORDER BY name");
?>

<!-- Admin Dashboard -->
<section class="py-5 bg-light">
    <div class="container">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="display-5 fw-bold">
                    <i class="bi bi-speedometer2 me-3"></i>Admin Dashboard
                </h1>
                <p class="lead text-muted">Manage your Velvet Vogue store</p>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row g-4 mb-5">
            <div class="col-lg-3 col-md-6">
                <div class="card bg-primary text-white shadow">
                    <div class="card-body text-center">
                        <i class="bi bi-box-seam fs-1 mb-3"></i>
                        <h3 class="card-title"><?php echo $stats['total_products']; ?></h3>
                        <p class="card-text">Total Products</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card bg-success text-white shadow">
                    <div class="card-body text-center">
                        <i class="bi bi-check-circle fs-1 mb-3"></i>
                        <h3 class="card-title"><?php echo $stats['active_products']; ?></h3>
                        <p class="card-text">Active Products</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card bg-warning text-white shadow">
                    <div class="card-body text-center">
                        <i class="bi bi-star fs-1 mb-3"></i>
                        <h3 class="card-title"><?php echo $stats['featured_products']; ?></h3>
                        <p class="card-text">Featured Products</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card bg-info text-white shadow">
                    <div class="card-body text-center">
                        <i class="bi bi-people fs-1 mb-3"></i>
                        <h3 class="card-title"><?php echo $stats['total_users']; ?></h3>
                        <p class="card-text">Total Users</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Quick Actions -->
            <div class="col-lg-4 mb-4">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-plus-circle me-2"></i>Quick Actions
                        </h5>
                    </div>
                    <div class="card-body">
                        <button class="btn btn-primary w-100 mb-3" data-bs-toggle="modal" data-bs-target="#addProductModal">
                            <i class="bi bi-plus me-2"></i>Add New Product
                        </button>
                        <a href="admin_orders.php" class="btn btn-outline-primary w-100 mb-3">
                            <i class="bi bi-receipt me-2"></i>Manage Orders
                        </a>
                        <a href="admin_users.php" class="btn btn-outline-primary w-100 mb-3">
                            <i class="bi bi-people me-2"></i>Manage Users
                        </a>
                        <a href="admin_categories.php" class="btn btn-outline-primary w-100">
                            <i class="bi bi-tags me-2"></i>Manage Categories
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Products -->
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-clock-history me-2"></i>Recent Products
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Category</th>
                                        <th>Price</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($recent_products && $recent_products->num_rows > 0): ?>
                                        <?php while ($product = $recent_products->fetch_assoc()): ?>
                                            <tr>
                                                <td>
                                                    <img src="images/<?php echo htmlspecialchars($product['image']); ?>"
                                                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                                                         class="rounded"
                                                         style="width: 40px; height: 40px; object-fit: cover;">
                                                </td>
                                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                                <td><?php echo htmlspecialchars($product['category_name'] ?? 'Uncategorized'); ?></td>
                                                <td><?php echo format_price($product['price']); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo $product['active'] ? 'success' : 'danger'; ?>">
                                                        <?php echo $product['active'] ? 'Active' : 'Inactive'; ?>
                                                    </span>
                                                    <?php if ($product['featured']): ?>
                                                        <span class="badge bg-warning">Featured</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary"
                                                            onclick="editProduct(<?php echo $product['id']; ?>)">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-danger"
                                                            onclick="deleteProduct(<?php echo $product['id']; ?>, '<?php echo htmlspecialchars($product['name']); ?>')">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">
                                                No products found
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add Product Modal -->
        <div class="modal fade" id="addProductModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Product</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="modal-body">
                            <input type="hidden" name="action" value="add_product">

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="product_name" class="form-label">Product Name</label>
                                    <input type="text" class="form-control" id="product_name" name="name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="product_price" class="form-label">Price</label>
                                    <input type="number" class="form-control" id="product_price" name="price" step="0.01" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="product_description" class="form-label">Description</label>
                                <textarea class="form-control" id="product_description" name="description" rows="3" required></textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="product_category" class="form-label">Category</label>
                                    <select class="form-select" id="product_category" name="category_id" required>
                                        <option value="">Select Category</option>
                                        <?php if ($categories && $categories->num_rows > 0): ?>
                                            <?php while ($category = $categories->fetch_assoc()): ?>
                                                <option value="<?php echo $category['id']; ?>">
                                                    <?php echo htmlspecialchars($category['name']); ?>
                                                </option>
                                            <?php endwhile; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="product_image" class="form-label">Product Image</label>
                                    <input type="file" class="form-control" id="product_image" name="image" accept="image/*" required>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Add Product</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Edit product function
function editProduct(productId) {
    // This would typically load product data and populate a modal
    alert('Edit product functionality would be implemented here for product ID: ' + productId);
}

// Delete product function
function deleteProduct(productId, productName) {
    if (confirm('Are you sure you want to delete "' + productName + '"? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="action" value="delete_product">
            <input type="hidden" name="product_id" value="${productId}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}

// Auto-refresh dashboard every 30 seconds
setInterval(function() {
    if (!document.hidden) {
        location.reload();
    }
}, 30000);
</script>

<?php
require_once 'footer.php';
?>
