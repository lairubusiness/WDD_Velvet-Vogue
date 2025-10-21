<?php
// Start session
session_start();

// Include necessary files
require_once 'functions.php';
require_once 'header.php';

// Set page title
$page_title = "Products";

// Get filter parameters
$category = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';
$min_price = $_GET['min_price'] ?? '';
$max_price = $_GET['max_price'] ?? '';
$sort = $_GET['sort'] ?? 'name';

// Build SQL query based on filters
$sql = "SELECT * FROM products WHERE active = 1";
$params = [];
$types = "";

if (!empty($category)) {
    $sql .= " AND category_id = (SELECT id FROM categories WHERE name = ?)";
    $params[] = $category;
    $types .= "s";
}

if (!empty($search)) {
    $sql .= " AND (name LIKE ? OR description LIKE ?)";
    $search_param = "%{$search}%";
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= "ss";
}

if (!empty($min_price)) {
    $sql .= " AND price >= ?";
    $params[] = $min_price;
    $types .= "d";
}

if (!empty($max_price)) {
    $sql .= " AND price <= ?";
    $params[] = $max_price;
    $types .= "d";
}

// Add sorting
switch ($sort) {
    case 'price_low':
        $sql .= " ORDER BY price ASC";
        break;
    case 'price_high':
        $sql .= " ORDER BY price DESC";
        break;
    case 'newest':
        $sql .= " ORDER BY created_at DESC";
        break;
    case 'name':
    default:
        $sql .= " ORDER BY name ASC";
        break;
}

// Prepare and execute query
$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$products = $stmt->get_result();

// Get all categories for filter sidebar
$categories_sql = "SELECT * FROM categories ORDER BY name";
$categories_result = $conn->query($categories_sql);
?>

<!-- Page Header -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="display-5 fw-bold text-center mb-3">Our Products</h1>
                <p class="lead text-muted text-center">
                    Discover our curated collection of stylish clothing and accessories
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Products Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Filters Sidebar -->
            <div class="col-lg-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-3">
                            <i class="bi bi-funnel me-2"></i>Filters
                        </h5>

                        <!-- Search -->
                        <div class="mb-4">
                            <form method="GET" action="products.php">
                                <div class="input-group">
                                    <input type="text"
                                           class="form-control"
                                           name="search"
                                           placeholder="Search products..."
                                           value="<?php echo htmlspecialchars($search); ?>">
                                    <button class="btn btn-primary" type="submit">
                                        <i class="bi bi-search"></i>
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Category Filter -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-3">Categories</h6>
                            <div class="form-check mb-2">
                                <input class="form-check-input category-filter" type="radio" name="category" value=""
                                       id="all-categories" <?php echo empty($category) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="all-categories">
                                    All Categories
                                </label>
                            </div>
                            <?php if ($categories_result && $categories_result->num_rows > 0): ?>
                                <?php while ($cat = $categories_result->fetch_assoc()): ?>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input category-filter" type="radio" name="category"
                                               value="<?php echo htmlspecialchars($cat['name']); ?>"
                                               id="category-<?php echo $cat['id']; ?>"
                                               <?php echo $category === $cat['name'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="category-<?php echo $cat['id']; ?>">
                                            <?php echo htmlspecialchars($cat['name']); ?>
                                        </label>
                                    </div>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </div>

                        <!-- Price Range Filter -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-3">Price Range</h6>
                            <div class="form-group">
                                <label for="minPrice">Min Price: ₹<span id="minPriceValue">0</span></label>
                                <input type="range" class="form-range" id="minPrice" min="0" max="10000" step="100"
                                       value="<?php echo $min_price; ?>">
                            </div>
                            <div class="form-group">
                                <label for="maxPrice">Max Price: ₹<span id="maxPriceValue">10000</span></label>
                                <input type="range" class="form-range" id="maxPrice" min="0" max="10000" step="100"
                                       value="<?php echo $max_price; ?>">
                            </div>
                        </div>

                        <!-- Sort Options -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-3">Sort By</h6>
                            <select class="form-select" id="sortFilter">
                                <option value="name" <?php echo $sort === 'name' ? 'selected' : ''; ?>>Name (A-Z)</option>
                                <option value="price_low" <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>Price (Low to High)</option>
                                <option value="price_high" <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>Price (High to Low)</option>
                                <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Newest First</option>
                            </select>
                        </div>

                        <!-- Clear Filters -->
                        <button class="btn btn-outline-secondary w-100" onclick="clearFilters()">
                            <i class="bi bi-x-circle me-2"></i>Clear Filters
                        </button>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="col-lg-9">
                <!-- Results Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <p class="mb-0 text-muted">
                        Showing <?php echo $products->num_rows; ?> product<?php echo $products->num_rows !== 1 ? 's' : ''; ?>
                    </p>
                    <div class="d-lg-none">
                        <button class="btn btn-outline-primary" data-bs-toggle="offcanvas" data-bs-target="#filtersOffcanvas">
                            <i class="bi bi-funnel me-2"></i>Filters
                        </button>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="row g-4" id="productsContainer">
                    <?php if ($products && $products->num_rows > 0): ?>
                        <?php while ($product = $products->fetch_assoc()): ?>
                            <div class="col-lg-4 col-md-6">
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
                                            <button class="btn btn-outline-light btn-sm wishlist-btn"
                                                    data-product-id="<?php echo $product['id']; ?>">
                                                <i class="bi bi-heart"></i>
                                            </button>
                                            <button class="btn btn-outline-light btn-sm quick-view-btn"
                                                    data-product-id="<?php echo $product['id']; ?>">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </div>
                                        <?php if ($product['featured']): ?>
                                            <span class="badge bg-primary position-absolute top-0 start-0 m-2">
                                                Featured
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="product-info">
                                        <h5 class="product-title">
                                            <a href="product.php?id=<?php echo $product['id']; ?>" class="text-decoration-none">
                                                <?php echo htmlspecialchars($product['name']); ?>
                                            </a>
                                        </h5>
                                        <div class="product-price mb-2">
                                            <?php echo format_price($product['price']); ?>
                                        </div>
                                        <div class="product-rating mb-3">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <i class="bi bi-star<?php echo $i <= ($product['rating'] ?? 4) ? '-fill' : ''; ?>"></i>
                                            <?php endfor; ?>
                                        </div>
                                        <button class="btn btn-outline-primary w-100 add-to-cart-btn"
                                                data-product-id="<?php echo $product['id']; ?>"
                                                data-product-name="<?php echo htmlspecialchars($product['name']); ?>"
                                                data-product-price="<?php echo $product['price']; ?>">
                                            Add to Cart
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="col-12 text-center py-5">
                            <i class="bi bi-search fs-1 text-muted mb-3"></i>
                            <h3 class="text-muted">No products found</h3>
                            <p class="text-muted">Try adjusting your filters or search terms</p>
                            <a href="products.php" class="btn btn-primary">View All Products</a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Load More Button (for future implementation) -->
                <?php if ($products->num_rows >= 12): ?>
                    <div class="row mt-4">
                        <div class="col-12 text-center">
                            <button class="btn btn-outline-primary" onclick="loadMoreProducts()">
                                <i class="bi bi-arrow-down me-2"></i>Load More Products
                            </button>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Mobile Filters Offcanvas -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="filtersOffcanvas">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Filters</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <!-- Mobile filter content would go here -->
        <p>Mobile filters content...</p>
    </div>
</div>

<script>
// JavaScript for filter functionality
document.addEventListener('DOMContentLoaded', function() {
    // Price range sliders
    const minPrice = document.getElementById('minPrice');
    const maxPrice = document.getElementById('maxPrice');
    const minPriceValue = document.getElementById('minPriceValue');
    const maxPriceValue = document.getElementById('maxPriceValue');

    if (minPrice) {
        minPrice.addEventListener('input', function() {
            minPriceValue.textContent = this.value;
        });
    }

    if (maxPrice) {
        maxPrice.addEventListener('input', function() {
            maxPriceValue.textContent = this.value;
        });
    }

    // Category filter change handler
    document.querySelectorAll('.category-filter').forEach(filter => {
        filter.addEventListener('change', function() {
            if (this.checked) {
                // Update URL parameters
                const url = new URL(window.location);
                if (this.value) {
                    url.searchParams.set('category', this.value);
                } else {
                    url.searchParams.delete('category');
                }
                window.location.href = url.toString();
            }
        });
    });

    // Sort filter change handler
    const sortFilter = document.getElementById('sortFilter');
    if (sortFilter) {
        sortFilter.addEventListener('change', function() {
            const url = new URL(window.location);
            if (this.value !== 'name') {
                url.searchParams.set('sort', this.value);
            } else {
                url.searchParams.delete('sort');
            }
            window.location.href = url.toString();
        });
    }
});

// Clear all filters
function clearFilters() {
    window.location.href = 'products.php';
}

// Load more products (placeholder for future implementation)
function loadMoreProducts() {
    // This would implement pagination or infinite scroll
    console.log('Loading more products...');
}
</script>

<?php
require_once 'footer.php';
?>
