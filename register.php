<?php
// Start session
session_start();

// Include necessary files
require_once 'functions.php';
require_once 'header.php';

// Set page title
$page_title = "Register";

// Redirect if already logged in
if (is_logged_in()) {
    $redirect = $_GET['redirect'] ?? 'index.php';
    header("Location: $redirect");
    exit();
}

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = sanitize_input($_POST['first_name']);
    $last_name = sanitize_input($_POST['last_name']);
    $email = sanitize_input($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = sanitize_input($_POST['phone']);
    $terms = isset($_POST['terms']);

    // Validate input
    $errors = [];

    if (empty($first_name)) $errors[] = 'First name is required';
    if (empty($last_name)) $errors[] = 'Last name is required';
    if (empty($email)) $errors[] = 'Email is required';
    if (empty($password)) $errors[] = 'Password is required';
    if (empty($confirm_password)) $errors[] = 'Please confirm your password';
    if ($password !== $confirm_password) $errors[] = 'Passwords do not match';
    if (!$terms) $errors[] = 'You must accept the terms and conditions';
    if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters long';

    // Check if email already exists
    if (empty($errors)) {
        $existing_user = get_user_by_email($email);
        if ($existing_user) {
            $errors[] = 'An account with this email already exists';
        }
    }

    if (empty($errors)) {
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert new user
        $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, password, phone, role, active, created_at) VALUES (?, ?, ?, ?, ?, 'customer', 1, NOW())");
        $stmt->bind_param("sssss", $first_name, $last_name, $email, $hashed_password, $phone);

        if ($stmt->execute()) {
            // Get the new user ID
            $user_id = $conn->insert_id;

            // Set session variables
            $_SESSION['user_id'] = $user_id;
            $_SESSION['user_name'] = $first_name . ' ' . $last_name;
            $_SESSION['user_email'] = $email;
            $_SESSION['user_role'] = 'customer';

            $redirect = $_GET['redirect'] ?? 'index.php';
            redirect_with_message($redirect, 'Welcome to Velvet Vogue, ' . $first_name . '!', 'success');
        } else {
            $errors[] = 'Registration failed. Please try again.';
        }
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['form_data'] = $_POST;
        header("Location: register.php");
        exit();
    }
}

// Get form data if redirected from errors
$form_data = $_SESSION['form_data'] ?? [];
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['form_data'], $_SESSION['errors']);
?>

<!-- Registration Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card shadow">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="bi bi-person-plus fs-1 text-primary mb-3"></i>
                            <h2 class="card-title">Create Account</h2>
                            <p class="text-muted">Join Velvet Vogue today</p>
                        </div>

                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo htmlspecialchars($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form method="POST" class="needs-validation" novalidate>
                            <!-- CSRF Token -->
                            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">

                            <!-- Name Fields -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="first_name" class="form-label">First Name</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-person"></i>
                                        </span>
                                        <input type="text"
                                               class="form-control"
                                               id="first_name"
                                               name="first_name"
                                               required
                                               placeholder="Enter first name"
                                               value="<?php echo htmlspecialchars($form_data['first_name'] ?? ''); ?>">
                                        <div class="invalid-feedback">
                                            First name is required.
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="last_name" class="form-label">Last Name</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-person"></i>
                                        </span>
                                        <input type="text"
                                               class="form-control"
                                               id="last_name"
                                               name="last_name"
                                               required
                                               placeholder="Enter last name"
                                               value="<?php echo htmlspecialchars($form_data['last_name'] ?? ''); ?>">
                                        <div class="invalid-feedback">
                                            Last name is required.
                                        </div>
                                    </div>
                                </div>
                            </div>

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
                                           value="<?php echo htmlspecialchars($form_data['email'] ?? ''); ?>">
                                    <div class="invalid-feedback">
                                        Please enter a valid email address.
                                    </div>
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-telephone"></i>
                                    </span>
                                    <input type="tel"
                                           class="form-control"
                                           id="phone"
                                           name="phone"
                                           placeholder="Enter your phone number"
                                           value="<?php echo htmlspecialchars($form_data['phone'] ?? ''); ?>">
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
                                           placeholder="Create a password"
                                           minlength="8">
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <div class="invalid-feedback">
                                        Password must be at least 8 characters long.
                                    </div>
                                </div>
                                <div id="passwordStrength" class="mt-1"></div>
                            </div>

                            <!-- Confirm Password -->
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Confirm Password</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-key"></i>
                                    </span>
                                    <input type="password"
                                           class="form-control"
                                           id="confirm_password"
                                           name="confirm_password"
                                           required
                                           placeholder="Confirm your password">
                                    <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <div class="invalid-feedback">
                                        Please confirm your password.
                                    </div>
                                </div>
                            </div>

                            <!-- Terms and Conditions -->
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                                    <label class="form-check-label" for="terms">
                                        I agree to the
                                        <a href="#" class="text-decoration-none">Terms and Conditions</a>
                                        and
                                        <a href="#" class="text-decoration-none">Privacy Policy</a>
                                    </label>
                                    <div class="invalid-feedback">
                                        You must accept the terms and conditions.
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-primary w-100 btn-lg mb-3">
                                <i class="bi bi-person-plus me-2"></i>Create Account
                            </button>

                            <!-- Social Registration (Optional) -->
                            <div class="text-center mb-3">
                                <small class="text-muted">Or sign up with</small>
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

                        <!-- Login Link -->
                        <div class="text-center">
                            <p class="mb-0">
                                Already have an account?
                                <a href="login.php" class="text-decoration-none fw-bold">
                                    Sign in here
                                </a>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Benefits -->
                <div class="card shadow mt-4">
                    <div class="card-body">
                        <h5 class="card-title text-center mb-3">Why shop with us?</h5>
                        <div class="row text-center">
                            <div class="col-4">
                                <i class="bi bi-shield-check fs-3 text-success mb-2"></i>
                                <small class="d-block">Secure Shopping</small>
                            </div>
                            <div class="col-4">
                                <i class="bi bi-truck fs-3 text-primary mb-2"></i>
                                <small class="d-block">Free Delivery</small>
                            </div>
                            <div class="col-4">
                                <i class="bi bi-arrow-repeat fs-3 text-info mb-2"></i>
                                <small class="d-block">Easy Returns</small>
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

document.getElementById('toggleConfirmPassword').addEventListener('click', function() {
    const passwordInput = document.getElementById('confirm_password');
    const icon = this.querySelector('i');

    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        passwordInput.type = 'password';
        icon.className = 'bi bi-eye';
    }
});

// Password strength indicator
const passwordInput = document.getElementById('password');
const strengthIndicator = document.getElementById('passwordStrength');

passwordInput.addEventListener('input', function() {
    const strength = checkPasswordStrength(this.value);
    strengthIndicator.className = `small password-strength-${strength.level}`;
    strengthIndicator.textContent = strength.text;
});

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

// Form validation
document.querySelector('.needs-validation').addEventListener('submit', function(e) {
    if (!this.checkValidity()) {
        e.preventDefault();
        e.stopPropagation();
    }
    this.classList.add('was-validated');
});

// Password confirmation validation
document.getElementById('confirm_password').addEventListener('input', function() {
    const password = document.getElementById('password').value;
    const confirmPassword = this.value;

    if (password !== confirmPassword) {
        this.setCustomValidity('Passwords do not match');
    } else {
        this.setCustomValidity('');
    }
});
</script>

<style>
.password-strength-none { color: #6c757d; }
.password-strength-weak { color: #dc3545; }
.password-strength-fair { color: #fd7e14; }
.password-strength-good { color: #ffc107; }
.password-strength-strong { color: #20c997; }
.password-strength-excellent { color: #198754; }
</style>

<?php
require_once 'footer.php';
?>
