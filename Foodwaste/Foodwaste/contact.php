<?php
session_start();
require_once 'includes/db.php';

$success = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_contact'])) {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $message = $_POST['message'] ?? '';
    
    if(!empty($name) && !empty($email) && !empty($subject) && !empty($message)) {
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        if($stmt->execute([$name, $email, $subject, $message])) {
            $success = "Your message has been sent successfully! Our support team will review it shortly.";
        } else {
            $error = "Failed to send message. Please try again later.";
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>
<?php require_once 'includes/header.php'; ?>
<!-- Page Header -->
<header class="py-5 text-center" style="background: linear-gradient(135deg, #d1fae5, #a7f3d0);">
    <div class="container py-4">
        <h1 class="fw-bold display-5 text-success"><i class="fa-solid fa-envelope"></i> Contact Us</h1>
        <p class="text-muted lead fw-medium">We'd love to hear from you. Reach out with any questions or partnerships.</p>
    </div>
</header>

<!-- Content -->
<section class="py-5 my-3">
    <div class="container">
        
        <?php if($success): ?>
            <div class="alert alert-success shadow-sm rounded-4 mb-5 border-0 p-4 alert-dismissible fade show" role="alert">
                <div class="d-flex align-items-center">
                    <i class="fa-solid fa-circle-check fs-1 me-3 text-success"></i>
                    <div>
                        <h4 class="alert-heading fw-bold mb-1">Message Sent!</h4>
                        <p class="mb-0 text-muted"><?php echo $success; ?></p>
                    </div>
                </div>
                <button type="button" class="btn-close mt-2" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="alert alert-danger shadow-sm rounded-4 mb-5 border-0 p-4 alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row align-items-stretch">
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-lg rounded-4 h-100" style="background: linear-gradient(135deg, var(--primary-color), var(--primary-hover)); color: white;">
                    <div class="card-body p-5">
                        <h3 class="fw-bold mb-4">Get in Touch</h3>
                        <p class="mb-5 text-white-50 fs-5">Have a question about how our platform works? Want to partner with us? We're here to help.</p>
                        <div class="d-flex align-items-center mb-4">
                            <div class="fs-3 me-3 p-3 bg-white bg-opacity-25 rounded-circle d-flex"><i class="fa-solid fa-location-dot"></i></div>
                            <div>
                                <h5 class="mb-1 fw-bold">Address</h5>
                                <span class="text-white-50">123 Eco Way, Green City</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-4">
                            <div class="fs-3 me-3 p-3 bg-white bg-opacity-25 rounded-circle d-flex"><i class="fa-solid fa-phone"></i></div>
                            <div>
                                <h5 class="mb-1 fw-bold">Phone</h5>
                                <span class="text-white-50">+1 234 567 890</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="fs-3 me-3 p-3 bg-white bg-opacity-25 rounded-circle d-flex"><i class="fa-solid fa-envelope-open-text"></i></div>
                            <div>
                                <h5 class="mb-1 fw-bold">Email</h5>
                                <span class="text-white-50">contact@pureplate.org</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card border-0 shadow-lg rounded-4 h-100">
                    <div class="card-body p-5">
                        <h3 class="fw-bold mb-4">Send us a Message</h3>
                        <form action="" method="POST">
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-muted">Your Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control form-control-lg bg-light border-0" placeholder="John Doe" required>
                                </div>
                                <div class="col-md-6 mt-4 mt-md-0">
                                    <label class="form-label fw-semibold text-muted">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control form-control-lg bg-light border-0" placeholder="john@example.com" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-muted">Subject <span class="text-danger">*</span></label>
                                <input type="text" name="subject" class="form-control form-control-lg bg-light border-0" placeholder="How can we help?" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-muted">Message <span class="text-danger">*</span></label>
                                <textarea name="message" class="form-control form-control-lg bg-light border-0" rows="6" placeholder="Write your message here..." required></textarea>
                            </div>
                            <button type="submit" name="submit_contact" class="btn btn-primary-custom btn-lg px-5 shadow-sm"><i class="fa-regular fa-paper-plane me-2"></i> Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once 'includes/footer.php'; ?>
