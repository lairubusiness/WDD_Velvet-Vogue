        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-light mt-5">
        <div class="container py-5">
            <div class="row">
                <!-- Company Info -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-shop me-2"></i>Velvet Vogue
                    </h5>
                    <p class="mb-3">
                        Your premier destination for trendy casualwear and formal wear.
                        Express your identity through style with our curated collection.
                    </p>
                    <div class="social-links">
                        <a href="#" class="text-light me-3"><i class="bi bi-facebook fs-5"></i></a>
                        <a href="#" class="text-light me-3"><i class="bi bi-instagram fs-5"></i></a>
                        <a href="#" class="text-light me-3"><i class="bi bi-twitter fs-5"></i></a>
                        <a href="#" class="text-light me-3"><i class="bi bi-linkedin fs-5"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="fw-bold mb-3">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <a href="index.php" class="text-light text-decoration-none">
                                <i class="bi bi-chevron-right me-1"></i>Home
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="products.php" class="text-light text-decoration-none">
                                <i class="bi bi-chevron-right me-1"></i>Products
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="contact.php" class="text-light text-decoration-none">
                                <i class="bi bi-chevron-right me-1"></i>Contact
                            </a>
                        </li>
                        <?php if (is_logged_in()): ?>
                            <li class="mb-2">
                                <a href="profile.php" class="text-light text-decoration-none">
                                    <i class="bi bi-chevron-right me-1"></i>Profile
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- Categories -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <h6 class="fw-bold mb-3">Categories</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <a href="products.php?category=men" class="text-light text-decoration-none">
                                <i class="bi bi-chevron-right me-1"></i>Men's Collection
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="products.php?category=women" class="text-light text-decoration-none">
                                <i class="bi bi-chevron-right me-1"></i>Women's Collection
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="products.php?category=accessories" class="text-light text-decoration-none">
                                <i class="bi bi-chevron-right me-1"></i>Accessories
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="products.php?category=footwear" class="text-light text-decoration-none">
                                <i class="bi bi-chevron-right me-1"></i>Footwear
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <h6 class="fw-bold mb-3">Contact Info</h6>
                    <div class="mb-3">
                        <i class="bi bi-geo-alt me-2"></i>
                        <span>123 Fashion Street, Style City, SC 12345</span>
                    </div>
                    <div class="mb-3">
                        <i class="bi bi-telephone me-2"></i>
                        <span>+1 (555) 123-4567</span>
                    </div>
                    <div class="mb-3">
                        <i class="bi bi-envelope me-2"></i>
                        <span>info@velvetvogue.com</span>
                    </div>
                    <div class="mb-3">
                        <i class="bi bi-clock me-2"></i>
                        <span>Mon-Sat: 9AM-8PM, Sun: 11AM-6PM</span>
                    </div>
                </div>
            </div>

            <!-- Newsletter Subscription -->
            <div class="row mt-4">
                <div class="col-lg-8 mb-3">
                    <h6 class="fw-bold mb-3">Stay Updated</h6>
                    <p class="mb-3">Subscribe to our newsletter for the latest trends and exclusive offers.</p>
                    <form class="d-flex">
                        <input type="email" class="form-control me-2" placeholder="Enter your email" required>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-envelope-paper me-1"></i>Subscribe
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Copyright -->
        <div class="border-top border-secondary">
            <div class="container py-3">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <p class="mb-0">
                            &copy; <?php echo date('Y'); ?> Velvet Vogue. All rights reserved.
                        </p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <a href="#" class="text-light text-decoration-none me-3">Privacy Policy</a>
                        <a href="#" class="text-light text-decoration-none">Terms of Service</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button id="backToTop" class="btn btn-primary position-fixed" style="bottom: 20px; right: 20px; z-index: 9999; border-radius: 50%; width: 50px; height: 50px; display: none;" title="Back to Top">
        <i class="bi bi-chevron-up"></i>
    </button>

    <!-- Loading Spinner (hidden by default) -->
    <div id="loadingSpinner" class="position-fixed top-50 start-50 translate-middle d-none" style="z-index: 9999;">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="script.js"></script>

    <?php if (isset($additional_scripts)): ?>
        <?php echo $additional_scripts; ?>
    <?php endif; ?>
</body>
</html>
