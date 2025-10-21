<?php
// Start session
session_start();

// Include necessary files
require_once 'functions.php';
require_once 'header.php';

// Set page title
$page_title = "Login";

// Redirect if already logged in
if (is_logged_in()) {
    $redirect = $_GET['redirect'] ?? 'index.php';
    header("Location: $redirect");
    exit();
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize_input($_POST['email']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']);

    // Validate input
    if (empty($email) || empty($password)) {
        redirect_with_message('login.php', 'Please fill in all fields', 'danger');
    }

    // Get user by email
    $user = get_user_by_email($email);

    if (!$user || !verify_password($password, $user['password'])) {
        redirect_with_message('login.php', 'Invalid email or password', 'danger');
    }

    if (!$user['active']) {
        redirect_with_message('login.php', 'Your account has been deactivated. Please contact support.', 'warning');
    }

    // Set session variables
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role'] = $user['role'];

    // Set remember me cookie if requested
    if ($remember) {
        $token = bin2hex(random_bytes(32));
        setcookie('remember_token', $token, time() + (30 * 24 * 3600), '/'); // 30 days

        // Store token in database (you would need to add a remember_tokens table)
        // For now, we'll skip this part
    }

    $redirect = $_GET['redirect'] ?? 'index.php';
    redirect_with_message($redirect, 'Welcome back, ' . $_SESSION['user_name'] . '!', 'success');
}
?>

<!-- Login Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="card shadow">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="bi bi-box-arrow-in-right fs-1 text-primary mb-3"></i>
                            <h2 class="card-title">Welcome Back</h2>
                            <p class="text-muted">Sign in to your account</p>
                        </div>

                        <form method="POST" class="needs-validation" novalidate>
                            <!-- CSRF Token -->
                            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">

                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-envelope"></i>
                                    </span>
                                    <input type="email"
                                           class="form-control"
                                           id="email"
                                           name="email"
                                           required
                                           placeholder="Enter your email"
                                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                                    <div class="invalid-feedback">
                                        Please enter a valid email address.
                                    </div>
                                </div>
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-key"></i>
                                    </span>
                                    <input type="password"
                                           class="form-control"
                                           id="password"
                                           name="password"
                                           required
                                           placeholder="Enter your password">
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <div class="invalid-feedback">
                                        Please enter your password.
                                    </div>
                                </div>
                            </div>

                            <!-- Remember Me & Forgot Password -->
                            <div class="row mb-3">
                                <div class="col-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="remember" name="remember">
                                        <label class="form-check-label" for="remember">
                                            Remember me
                                        </label>
                                    </div>
                                </div>
                                <div class="col-6 text-end">
                                    <a href="forgot-password.php" class="text-decoration-none">
                                        Forgot password?
                                    </a>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-primary w-100 btn-lg mb-3">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                            </button>

                            <!-- Social Login (Optional) -->
                            <div class="text-center mb-3">
                                <small class="text-muted">Or sign in with</small>
                            </div>
                            <div class="d-grid gap-2 mb-3">
                                <button type="button" class="btn btn-outline-danger">
                                    <i class="bi bi-google me-2"></i>Continue with Google
                                </button>
                                <button type="button" class="btn btn-outline-primary">
                                    <i class="bi bi-facebook me-2"></i>Continue with Facebook
                                </button>
                            </div>
                        </form>

                        <!-- Register Link -->
                        <div class="text-center">
                            <p class="mb-0">
                                Don't have an account?
                                <a href="register.php" class="text-decoration-none fw-bold">
                                    Create one here
                                </a>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Benefits -->
                <div class="card shadow mt-4">
                    <div class="card-body text-center">
                        <h5 class="card-title">Why create an account?</h5>
                        <div class="row text-center mt-3">
                            <div class="col-4">
                                <i class="bi bi-truck fs-3 text-primary mb-2"></i>
                                <small class="d-block">Free Shipping</small>
                            </div>
                            <div class="col-4">
                                <i class="bi bi-gift fs-3 text-success mb-2"></i>
                                <small class="d-block">Exclusive Deals</small>
                            </div>
                            <div class="col-4">
                                <i class="bi bi-clock-history fs-3 text-info mb-2"></i>
                                <small class="d-block">Order History</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Password toggle functionality
document.getElementById('togglePassword').addEventListener('click', function() {
    const passwordInput = document.getElementById('password');
    const icon = this.querySelector('i');

    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        passwordInput.type = 'password';
        icon.className = 'bi bi-eye';
    }
});

// Form validation
document.querySelector('.needs-validation').addEventListener('submit', function(e) {
    if (!this.checkValidity()) {
        e.preventDefault();
        e.stopPropagation();
    }
    this.classList.add('was-validated');
});
</script>

<?php
require_once 'footer.php';
?>
