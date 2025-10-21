// Velvet Vogue - Modern E-commerce Website JavaScript

document.addEventListener('DOMContentLoaded', function() {

    // Initialize all components
    initScrollAnimations();
    initCart();
    initProductInteractions();
    initSearch();
    initFilters();
    initNavbar();

    // Scroll Animations
    function initScrollAnimations() {
        // Intersection Observer for scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate');
                }
            });
        }, observerOptions);

        // Observe all elements with animate-on-scroll class
        document.querySelectorAll('.animate-on-scroll').forEach(el => {
            observer.observe(el);
        });

        // Navbar background opacity on scroll
        const navbar = document.querySelector('.navbar');
        if (navbar) {
            window.addEventListener('scroll', () => {
                if (window.scrollY > 100) {
                    navbar.style.background = 'rgba(255, 255, 255, 0.98)';
                    navbar.style.backdropFilter = 'blur(20px)';
                } else {
                    navbar.style.background = 'rgba(255, 255, 255, 0.95)';
                    navbar.style.backdropFilter = 'blur(10px)';
                }
            });
        }
    }

    // Navbar functionality
    function initNavbar() {
        // Mobile menu toggle
        document.querySelectorAll('.navbar-toggler').forEach(toggler => {
            toggler.addEventListener('click', function() {
                const target = document.querySelector(this.dataset.bsTarget);
                target.classList.toggle('show');
            });
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    }

    // Cart functionality
    function initCart() {
        // Add to cart buttons
        document.querySelectorAll('.add-to-cart-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const productId = this.dataset.productId;
                const productName = this.dataset.productName;
                const productPrice = parseFloat(this.dataset.productPrice);

                addToCart(productId, productName, productPrice);
            });
        });

        // Remove from cart buttons
        document.querySelectorAll('.remove-from-cart-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const productId = this.dataset.productId;
                removeFromCart(productId);
            });
        });

        // Update quantity buttons
        document.querySelectorAll('.update-quantity-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const productId = this.dataset.productId;
                const action = this.dataset.action;
                updateQuantity(productId, action);
            });
        });
    }

    // Add item to cart
    function addToCart(productId, productName, productPrice) {
        // Show loading state
        showNotification('Adding to cart...', 'info');

        // Send AJAX request to add to cart
        fetch('ajax/add_to_cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `product_id=${productId}&quantity=1`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update cart count in navbar
                updateCartCount(data.cart_count);

                // Show success message with animation
                showNotification(`${productName} added to cart!`, 'success');

                // Add a subtle animation to the cart icon
                const cartIcon = document.querySelector('.bi-cart3').parentElement;
                cartIcon.style.transform = 'scale(1.2)';
                setTimeout(() => {
                    cartIcon.style.transform = 'scale(1)';
                }, 200);

                // Update cart display if on cart page
                if (window.location.pathname.includes('cart.php')) {
                    location.reload();
                }
            } else {
                showNotification(data.message || 'Failed to add item to cart', 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Failed to add item to cart', 'danger');
        });
    }

    // Remove item from cart
    function removeFromCart(productId) {
        if (!confirm('Are you sure you want to remove this item from your cart?')) {
            return;
        }

        fetch('ajax/remove_from_cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `product_id=${productId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateCartCount(data.cart_count);
                location.reload();
                showNotification('Item removed from cart', 'success');
            } else {
                showNotification('Failed to remove item', 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Failed to remove item', 'danger');
        });
    }

    // Update item quantity in cart
    function updateQuantity(productId, action) {
        fetch('ajax/update_cart_quantity.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `product_id=${productId}&action=${action}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                showNotification('Failed to update quantity', 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Failed to update quantity', 'danger');
        });
    }

    // Update cart count in navbar
    function updateCartCount(count) {
        const cartCountElements = document.querySelectorAll('.cart-count');
        cartCountElements.forEach(element => {
            element.textContent = count;
            if (count > 0) {
                element.style.display = 'inline';
            } else {
                element.style.display = 'none';
            }
        });
    }

    // Product interactions
    function initProductInteractions() {
        // Product image zoom on hover
        document.querySelectorAll('.product-image').forEach(image => {
            image.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.05)';
            });

            image.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
            });
        });

        // Wishlist functionality
        document.querySelectorAll('.wishlist-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const productId = this.dataset.productId;
                toggleWishlist(productId);
            });
        });

        // Quick view modal
        document.querySelectorAll('.quick-view-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const productId = this.dataset.productId;
                showQuickView(productId);
            });
        });
    }

    // Toggle wishlist
    function toggleWishlist(productId) {
        fetch('ajax/toggle_wishlist.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `product_id=${productId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const button = document.querySelector(`[data-product-id="${productId}"].wishlist-btn`);
                if (data.action === 'added') {
                    button.classList.add('text-danger');
                    showNotification('Added to wishlist', 'success');
                } else {
                    button.classList.remove('text-danger');
                    showNotification('Removed from wishlist', 'info');
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Failed to update wishlist', 'danger');
        });
    }

    // Show quick view modal
    function showQuickView(productId) {
        fetch(`ajax/get_product_details.php?product_id=${productId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showProductModal(data.product);
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }

    // Show product modal
    function showProductModal(product) {
        const modal = document.createElement('div');
        modal.className = 'modal fade';
        modal.innerHTML = `
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">${product.name}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <img src="images/${product.image}" class="img-fluid rounded" alt="${product.name}">
                            </div>
                            <div class="col-md-6">
                                <h6>Price: ₹${product.price}</h6>
                                <p>${product.description}</p>
                                <div class="d-flex gap-2 mb-3">
                                    <button class="btn btn-primary add-to-cart-btn"
                                            data-product-id="${product.id}"
                                            data-product-name="${product.name}"
                                            data-product-price="${product.price}">
                                        Add to Cart
                                    </button>
                                    <button class="btn btn-outline-secondary wishlist-btn"
                                            data-product-id="${product.id}">
                                        <i class="bi bi-heart"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;

        document.body.appendChild(modal);
        const bsModal = new bootstrap.Modal(modal);
        bsModal.show();

        modal.addEventListener('hidden.bs.modal', function() {
            document.body.removeChild(modal);
        });
    }

    // Search functionality
    function initSearch() {
        const searchInput = document.getElementById('searchInput');
        const searchResults = document.getElementById('searchResults');

        if (searchInput && searchResults) {
            let searchTimeout;

            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                const query = this.value.trim();

                if (query.length < 2) {
                    searchResults.innerHTML = '';
                    return;
                }

                searchTimeout = setTimeout(() => {
                    searchProducts(query);
                }, 300);
            });
        }
    }

    // Search products
    function searchProducts(query) {
        fetch(`ajax/search_products.php?query=${encodeURIComponent(query)}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.products.length > 0) {
                displaySearchResults(data.products);
            } else {
                document.getElementById('searchResults').innerHTML = '<p class="p-3 text-muted">No products found</p>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }

    // Display search results
    function displaySearchResults(products) {
        const results = document.getElementById('searchResults');
        results.innerHTML = products.map(product => `
            <div class="search-result-item p-2 border-bottom">
                <a href="product.php?id=${product.id}" class="text-decoration-none">
                    <div class="d-flex align-items-center">
                        <img src="images/${product.image}" class="me-3 rounded" style="width: 50px; height: 50px; object-fit: cover;" alt="${product.name}">
                        <div>
                            <h6 class="mb-0">${product.name}</h6>
                            <small class="text-muted">₹${product.price}</small>
                        </div>
                    </div>
                </a>
            </div>
        `).join('');
    }

    // Filter functionality
    function initFilters() {
        // Category filter
        document.querySelectorAll('.category-filter').forEach(filter => {
            filter.addEventListener('change', function() {
                applyFilters();
            });
        });

        // Price range filter
        const priceRange = document.getElementById('priceRange');
        const priceValue = document.getElementById('priceValue');

        if (priceRange && priceValue) {
            priceRange.addEventListener('input', function() {
                priceValue.textContent = `₹${this.value}`;
                applyFilters();
            });
        }

        // Sort filter
        document.getElementById('sortFilter')?.addEventListener('change', applyFilters);
    }

    // Apply filters
    function applyFilters() {
        const category = document.querySelector('.category-filter:checked')?.value || '';
        const maxPrice = document.getElementById('priceRange')?.value || '';
        const sortBy = document.getElementById('sortFilter')?.value || '';

        const params = new URLSearchParams();
        if (category) params.append('category', category);
        if (maxPrice) params.append('max_price', maxPrice);
        if (sortBy) params.append('sort', sortBy);

        // Update URL without page reload
        const newUrl = `${window.location.pathname}?${params.toString()}`;
        window.history.pushState({}, '', newUrl);

        // Reload products
        loadProducts();
    }

    // Load products with current filters
    function loadProducts() {
        fetch(`ajax/load_products.php?${new URLSearchParams(window.location.search).toString()}`)
        .then(response => response.text())
        .then(html => {
            document.getElementById('productsContainer').innerHTML = html;
            initProductInteractions(); // Reinitialize interactions for new products
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }

    // Enhanced notification system
    function showNotification(message, type = 'info') {
        // Remove existing notifications
        document.querySelectorAll('.notification').forEach(n => n.remove());

        const notification = document.createElement('div');
        notification.className = `notification alert alert-${type} position-fixed`;
        notification.style.cssText = `
            top: 100px;
            right: 20px;
            z-index: 9999;
            min-width: 320px;
            max-width: 400px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            border: none;
            border-radius: 12px;
            animation: slideInRight 0.3s ease-out;
        `;
        notification.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="bi bi-${type === 'success' ? 'check-circle' : type === 'danger' ? 'exclamation-triangle' : type === 'warning' ? 'exclamation-triangle' : 'info-circle'} me-2"></i>
                <div class="flex-grow-1">${message}</div>
                <button type="button" class="btn-close" onclick="this.parentElement.parentElement.remove()"></button>
            </div>
        `;

        document.body.appendChild(notification);

        // Auto remove after 4 seconds
        setTimeout(() => {
            if (notification.parentElement) {
                notification.style.animation = 'slideOutRight 0.3s ease-in';
                setTimeout(() => notification.remove(), 300);
            }
        }, 4000);
    }

    // Newsletter subscription
    document.querySelectorAll('.newsletter-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const email = this.querySelector('input[type="email"]').value;

            fetch('ajax/subscribe_newsletter.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `email=${encodeURIComponent(email)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('Successfully subscribed to newsletter!', 'success');
                    this.reset();
                } else {
                    showNotification(data.message || 'Subscription failed', 'danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Subscription failed', 'danger');
            });
        });
    });

    // Image lazy loading
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });

        document.querySelectorAll('img[data-src]').forEach(img => {
            imageObserver.observe(img);
        });
    }

    // Form validation with enhanced UX
    document.querySelectorAll('.needs-validation').forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!this.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();

                // Show first invalid field
                const firstInvalid = this.querySelector(':invalid');
                if (firstInvalid) {
                    firstInvalid.focus();
                    showNotification('Please fill in all required fields correctly', 'warning');
                }
            }
            this.classList.add('was-validated');
        });
    });

    // Password strength indicator
    const passwordInput = document.getElementById('password');
    const strengthIndicator = document.getElementById('passwordStrength');

    if (passwordInput && strengthIndicator) {
        passwordInput.addEventListener('input', function() {
            const strength = checkPasswordStrength(this.value);
            strengthIndicator.className = `password-strength-${strength.level}`;
            strengthIndicator.textContent = strength.text;
        });
    }

    // Password strength checker
    function checkPasswordStrength(password) {
        let strength = 0;
        const checks = {
            length: password.length >= 8,
            lowercase: /[a-z]/.test(password),
            uppercase: /[A-Z]/.test(password),
            numbers: /\d/.test(password),
            special: /[!@#$%^&*(),.?":{}|<>]/.test(password)
        };

        Object.values(checks).forEach(check => {
            if (check) strength++;
        });

        const levels = {
            0: { level: 'none', text: '' },
            1: { level: 'weak', text: 'Weak' },
            2: { level: 'fair', text: 'Fair' },
            3: { level: 'good', text: 'Good' },
            4: { level: 'strong', text: 'Strong' },
            5: { level: 'excellent', text: 'Excellent' }
        };

        return levels[strength];
    }

    // Contact form submission with enhanced UX
    document.querySelectorAll('.contact-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);

            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Sending...';
            submitBtn.disabled = true;

            fetch('ajax/submit_contact.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('Message sent successfully!', 'success');
                    this.reset();
                } else {
                    showNotification(data.message || 'Failed to send message', 'danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Failed to send message', 'danger');
            })
            .finally(() => {
                // Restore button state
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        });
    });

    // Product quantity controls with enhanced UX
    document.querySelectorAll('.quantity-control').forEach(control => {
        const minusBtn = control.querySelector('.minus');
        const plusBtn = control.querySelector('.plus');
        const input = control.querySelector('input');

        minusBtn?.addEventListener('click', () => {
            const value = parseInt(input.value) - 1;
            if (value >= 1) {
                input.value = value;
                updateProductPrice();
            }
        });

        plusBtn?.addEventListener('click', () => {
            const value = parseInt(input.value) + 1;
            if (value <= 10) {
                input.value = value;
                updateProductPrice();
            }
        });

        input?.addEventListener('change', () => {
            let value = parseInt(input.value);
            if (value < 1) value = 1;
            if (value > 10) value = 10;
            input.value = value;
            updateProductPrice();
        });
    });

    // Update product price based on quantity
    function updateProductPrice() {
        const quantity = document.querySelector('.quantity-control input')?.value || 1;
        const basePrice = document.querySelector('.product-price')?.dataset.price;

        if (basePrice) {
            const totalPrice = (parseFloat(basePrice) * quantity).toFixed(2);
            document.querySelector('.total-price').textContent = `₹${totalPrice}`;
        }
    }

    // Initialize price update on page load
    updateProductPrice();

    // Back to top button with smooth scroll
    const backToTopBtn = document.getElementById('backToTop');
    if (backToTopBtn) {
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTopBtn.style.display = 'block';
                backToTopBtn.style.opacity = '1';
            } else {
                backToTopBtn.style.opacity = '0';
                setTimeout(() => {
                    backToTopBtn.style.display = 'none';
                }, 300);
            }
        });

        backToTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // Enhanced animations for buttons and cards
    document.querySelectorAll('.btn, .product-card, .category-card').forEach(element => {
        element.addEventListener('mouseenter', function() {
            this.style.transform = this.classList.contains('btn') ?
                'translateY(-2px)' : 'translateY(-4px)';
        });

        element.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });

    console.log('Velvet Vogue website enhanced with modern UI/UX!');
});

// Enhanced utility functions
function formatPrice(price) {
    return '₹' + parseFloat(price).toFixed(2);
}

function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Add CSS animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes slideOutRight {
        from {
            opacity: 1;
            transform: translateX(0);
        }
        to {
            opacity: 0;
            transform: translateX(30px);
        }
    }

    .password-strength-none { color: #6c757d; }
    .password-strength-weak { color: #dc3545; }
    .password-strength-fair { color: #fd7e14; }
    .password-strength-good { color: #ffc107; }
    .password-strength-strong { color: #20c997; }
    .password-strength-excellent { color: #198754; }
`;
document.head.appendChild(style);
