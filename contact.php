<?php
// Start session
session_start();

// Include necessary files
require_once 'functions.php';
require_once 'header.php';

// Set page title
$page_title = "Contact Us";

// Handle contact form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize_input($_POST['name']);
    $email = sanitize_input($_POST['email']);
    $phone = sanitize_input($_POST['phone']);
    $subject = sanitize_input($_POST['subject']);
    $message = sanitize_input($_POST['message']);

    // Validate input
    $errors = [];

    if (empty($name)) $errors[] = 'Name is required';
    if (empty($email)) $errors[] = 'Email is required';
    if (empty($subject)) $errors[] = 'Subject is required';
    if (empty($message)) $errors[] = 'Message is required';

    if (empty($errors)) {
        // Here you would typically send an email or store the inquiry in database
        // For now, we'll just show a success message

        // In a real application, you might do something like:
        // mail('info@velvetvogue.com', "New Contact Inquiry: $subject", $message, "From: $email");

        redirect_with_message('contact.php', 'Thank you for your message! We\'ll get back to you soon.', 'success');
    } else {
        $_SESSION['contact_errors'] = $errors;
        $_SESSION['contact_data'] = $_POST;
        header("Location: contact.php");
        exit();
    }
}

// Get form data if redirected from errors
$contact_data = $_SESSION['contact_data'] ?? [];
$contact_errors = $_SESSION['contact_errors'] ?? [];
unset($_SESSION['contact_data'], $_SESSION['contact_errors']);
?>

<!-- Contact Hero Section -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-3">Get in Touch</h1>
                <p class="lead mb-0">
                    Have a question about our products or need help with your order?
                    We'd love to hear from you!
                </p>
            </div>
            <div class="col-lg-6">
                <img src="images/Contact _About Section.jpg"
                     alt="Contact Us"
                     class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</section>

<!-- Contact Information -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Contact Details -->
            <div class="col-lg-4">
                <div class="card shadow h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-geo-alt fs-1 text-primary mb-3"></i>
                        <h5 class="card-title">Visit Our Store</h5>
                        <p class="card-text">
                            123 Fashion Street<br>
                            Style City, SC 12345<br>
                            United States
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-telephone fs-1 text-primary mb-3"></i>
                        <h5 class="card-title">Call Us</h5>
                        <p class="card-text">
                            <a href="tel:+15551234567" class="text-decoration-none">
                                +1 (555) 123-4567
                            </a><br>
                            Mon-Sat: 9AM-8PM<br>
                            Sun: 11AM-6PM
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-envelope fs-1 text-primary mb-3"></i>
                        <h5 class="card-title">Email Us</h5>
                        <p class="card-text">
                            <a href="mailto:info@velvetvogue.com" class="text-decoration-none">
                                info@velvetvogue.com
                            </a><br>
                            We'll respond within 24 hours
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <h2 class="card-title">Send us a Message</h2>
                            <p class="text-muted">
                                Fill out the form below and we'll get back to you as soon as possible
                            </p>
                        </div>

                        <?php if (!empty($contact_errors)): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach ($contact_errors as $error): ?>
                                        <li><?php echo htmlspecialchars($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form method="POST" class="contact-form needs-validation" novalidate>
                            <!-- CSRF Token -->
                            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Full Name *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-person"></i>
                                        </span>
                                        <input type="text
                                               class="form-control"
                                               id="name"
                                               name="name"
                                               required
                                               placeholder="Enter your full name"
                                               value="<?php echo htmlspecialchars($contact_data['name'] ?? ''); ?>">
                                        <div class="invalid-feedback">
                                            Please enter your full name.
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email Address *</label>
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
                                               value="<?php echo htmlspecialchars($contact_data['email'] ?? ''); ?>">
                                        <div class="invalid-feedback">
                                            Please enter a valid email address.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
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
                                               value="<?php echo htmlspecialchars($contact_data['phone'] ?? ''); ?>">
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="subject" class="form-label">Subject *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-chat-dots"></i>
                                        </span>
                                        <select class="form-select" id="subject" name="subject" required>
                                            <option value="">Select a subject</option>
                                            <option value="general" <?php echo ($contact_data['subject'] ?? '') === 'general' ? 'selected' : ''; ?>>
                                                General Inquiry
                                            </option>
                                            <option value="support" <?php echo ($contact_data['subject'] ?? '') === 'support' ? 'selected' : ''; ?>>
                                                Customer Support
                                            </option>
                                            <option value="orders" <?php echo ($contact_data['subject'] ?? '') === 'orders' ? 'selected' : ''; ?>>
                                                Order Inquiry
                                            </option>
                                            <option value="returns" <?php echo ($contact_data['subject'] ?? '') === 'returns' ? 'selected' : ''; ?>>
                                                Returns & Exchanges
                                            </option>
                                            <option value="wholesale" <?php echo ($contact_data['subject'] ?? '') === 'wholesale' ? 'selected' : ''; ?>>
                                                Wholesale Inquiry
                                            </option>
                                            <option value="partnership" <?php echo ($contact_data['subject'] ?? '') === 'partnership' ? 'selected' : ''; ?>>
                                                Partnership
                                            </option>
                                        </select>
                                        <div class="invalid-feedback">
                                            Please select a subject.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="message" class="form-label">Message *</label>
                                <textarea class="form-control"
                                          id="message"
                                          name="message"
                                          rows="5"
                                          required
                                          placeholder="Tell us how we can help you..."><?php echo htmlspecialchars($contact_data['message'] ?? ''); ?></textarea>
                                <div class="invalid-feedback">
                                    Please enter your message.
                                </div>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-primary btn-lg px-5">
                                    <i class="bi bi-send me-2"></i>Send Message
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section (Optional) -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-body p-0">
                        <!-- Placeholder for map integration -->
                        <div class="bg-light p-5 text-center">
                            <i class="bi bi-map fs-1 text-muted mb-3"></i>
                            <h5 class="text-muted">Store Location</h5>
                            <p class="text-muted mb-0">
                                Interactive map would be integrated here with Google Maps or similar service
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="display-5 fw-bold">Frequently Asked Questions</h2>
                <p class="lead text-muted">Quick answers to common questions</p>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                What are your shipping options?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                We offer free standard shipping on orders over ₹1000. Express shipping is available for an additional fee.
                                Orders are typically processed within 1-2 business days.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                What is your return policy?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                We offer a 30-day return policy for unworn items in original packaging.
                                Return shipping is free for defective items. Custom or sale items may not be eligible for return.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Do you offer international shipping?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes, we ship internationally to most countries. Shipping rates and delivery times vary by location.
                                Import duties and taxes may apply depending on your country's regulations.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                How can I track my order?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Once your order ships, you'll receive a tracking number via email.
                                You can also track your order by logging into your account and viewing your order history.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Contact form validation
document.querySelector('.contact-form').addEventListener('submit', function(e) {
    if (!this.checkValidity()) {
        e.preventDefault();
        e.stopPropagation();
    }
    this.classList.add('was-validated');
});

// Auto-resize textarea
document.getElementById('message').addEventListener('input', function() {
    this.style.height = 'auto';
    this.style.height = (this.scrollHeight) + 'px';
});
</script>

<?php
require_once 'footer.php';
?>
