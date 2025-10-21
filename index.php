<?php
// Start session
session_start();

// Include necessary files
require_once 'functions.php';
require_once 'header.php';

// Set page title
$page_title = "Home";

// Get featured products for homepage
$featured_products = get_featured_products(8);
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="hero-content">
                    <h1 class="hero-title">Discover Your Style</h1>
                    <p class="hero-subtitle">
                        Express your identity through our curated collection of trendy casualwear and formal wear.
                        From runway-inspired pieces to timeless classics, find your perfect look.
                    </p>
                    <div class="hero-cta">
                        <a href="products.php" class="btn btn-primary btn-lg me-3">
                            <i class="bi bi-shop me-2"></i>Shop Collection
                        </a>
                        <a href="#featured" class="btn btn-outline-primary btn-lg" style="color:rgb(255, 255, 255);">
                            <i class="bi bi-arrow-down me-2" style="color:rgb(255, 255, 255);"></i>View Featured
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-image">
                    <img src="images/Home Page Hero Banner.avif"
                         alt="Velvet Vogue Hero Banner"
                         class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Collection Banners -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Men's Collection -->
            <div class="col-lg-6">
                <a href="products.php?category=men" class="collection-banner men's-collection">
                    <div class="collection-content">
                        <h2 class="collection-title">Men's Collection</h2>
                        <p class="mb-0">Trendy casual clothing for the modern gentleman</p>
                    </div>
                </a>
            </div>

            <!-- Women's Collection -->
            <div class="col-lg-6">
                <a href="products.php?category=women" class="collection-banner women's-collection">
                    <div class="collection-content">
                        <h2 class="collection-title">Women's Collection</h2>
                        <p class="mb-0">Elegant dresses and contemporary fashion</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section id="featured" class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="display-5 fw-bold">Featured Products</h2>
                <p class="lead text-muted">Discover our handpicked selection of premium fashion pieces</p>
            </div>
        </div>

        <div class="row g-4 animate-on-scroll">
            <?php if ($featured_products && $featured_products->num_rows > 0): ?>
                <?php while ($product = $featured_products->fetch_assoc()): ?>
                    <div class="col-lg-3 col-md-4 col-sm-6">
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
                                <div class="product-price">
                                    <?php echo format_price($product['price']); ?>
                                </div>
                                <div class="product-rating">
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
                <div class="col-12 text-center">
                    <p class="text-muted">No featured products available at the moment.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="row mt-4">
            <div class="col-12 text-center">
                <a href="products.php" class="btn btn-primary btn-lg">
                    <i class="bi bi-grid-3x3-gap me-2"></i>View All Products
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="display-5 fw-bold">Shop by Category</h2>
                <p class="lead text-muted">Find exactly what you're looking for</p>
            </div>
        </div>

        <div class="row g-4 animate-on-scroll">
            <!-- Men's Collection -->
            <div class="col-lg-3 col-md-6">
                <a href="products.php?category=men" class="category-card men's-category">
                    <div class="category-content">
                        <i class="bi bi-person-arms-up fs-1 mb-3"></i>
                        <h5 class="category-title">Men's Collection</h5>
                        <p class="mb-0">Trendy and comfortable clothing for men</p>
                    </div>
                </a>
            </div>

            <!-- Women's Collection -->
            <div class="col-lg-3 col-md-6">
                <a href="products.php?category=women" class="category-card women's-category">
                    <div class="category-content">
                        <i class="bi bi-person-dress fs-1 mb-3"></i>
                        <h5 class="category-title">Women's Collection</h5>
                        <p class="mb-0">Elegant and stylish clothing for women</p>
                    </div>
                </a>
            </div>

            <!-- Accessories -->
            <div class="col-lg-3 col-md-6">
                <a href="products.php?category=accessories" class="category-card accessories-category">
                    <div class="category-content">
                        <i class="bi bi-watch fs-1 mb-3"></i>
                        <h5 class="category-title">Accessories</h5>
                        <p class="mb-0">Complete your look with our accessories</p>
                    </div>
                </a>
            </div>

            <!-- Footwear -->
            <div class="col-lg-3 col-md-6">
                <a href="products.php?category=footwear" class="category-card footwear-category">
                    <div class="category-content">
                        <i class="bi bi-shoe fs-1 mb-3"></i>
                        <h5 class="category-title">Footwear</h5>
                        <p class="mb-0">Step out in style with our footwear collection</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="fw-bold mb-3">Stay in Style</h2>
                <p class="mb-0">
                    Subscribe to our newsletter for exclusive offers, fashion tips, and new arrivals.
                    Be the first to know about our latest collections and seasonal sales.
                </p>
            </div>
            <div class="col-lg-6">
                <form class="newsletter-form d-flex gap-2">
                    <input type="email" class="form-control" placeholder="Enter your email" required>
                    <button type="submit" class="btn btn-light">
                        <i class="bi bi-envelope-paper me-2"></i>Subscribe
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Brand Story Section -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <img src="images/Fabric or Texture Background.jpg"
                     alt="Brand Story"
                     class="img-fluid rounded shadow">
            </div>
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4">Our Story</h2>
                <p class="lead mb-4">
                    Founded with a passion for fashion and self-expression, Velvet Vogue brings you
                    carefully curated pieces that blend contemporary trends with timeless elegance.
                </p>
                <p class="mb-4">
                    Every garment in our collection tells a story of quality craftsmanship and
                    attention to detail. From the finest fabrics to the perfect fit, we ensure
                    that each piece makes you feel confident and stylish.
                </p>
                <a href="contact.php" class="btn btn-outline-primary">
                    <i class="bi bi-envelope me-2"></i>Get in Touch
                </a>
            </div>
        </div>
    </div>
</section>

<?php
require_once 'footer.php';
?>
