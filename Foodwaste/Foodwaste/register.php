<?php
session_start();
require_once 'includes/db.php';

if(isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    // Check if email exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if($stmt->rowCount() > 0) {
        $error = "Email already registered!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, phone, address) VALUES (?, ?, ?, ?, ?, ?)");
        if($stmt->execute([$name, $email, $password, $role, $phone, $address])) {
            $success = "Registration successful! Please <a href='login.php' class='alert-link'>login here</a>.";
        } else {
            $error = "Registration failed!";
        }
    }
}
?>
<?php require_once 'includes/header.php'; ?>

<section class="py-5" style="min-height: calc(100vh - 76px); background: #f3f4f6;">
    <div class="container py-3">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="row g-0">
                        <div class="col-md-4 d-none d-md-flex flex-column justify-content-between" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.95), rgba(5, 150, 105, 0.95)), url('https://images.unsplash.com/photo-1593113565694-c6f13e2f9d6c?auto=format&fit=crop&q=80&w=1000') center/cover;">
                            <div class="p-5 text-white mt-4">
                                <h2 class="fw-bold mb-4">Join the Movement</h2>
                                <p class="fs-5 opacity-75">Connect with your community to eliminate food waste and ensure nobody goes to bed hungry.</p>
                            </div>
                            <div class="p-5 text-white opacity-50">
                                <i class="fa-solid fa-earth-americas display-1"></i>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="card-body p-5">
                                <div class="mb-4 text-center text-md-start">
                                    <h3 class="fw-bold text-dark">Create an Account</h3>
                                    <p class="text-muted">Fill out the form below to get started</p>
                                </div>
                                
                                <?php if($error): ?>
                                    <div class="alert alert-danger d-flex align-items-center rounded-3">
                                        <i class="fa-solid fa-circle-exclamation me-2"></i> <span><?php echo $error; ?></span>
                                    </div>
                                <?php endif; ?>
                                <?php if($success): ?>
                                    <div class="alert alert-success d-flex align-items-center rounded-3">
                                        <i class="fa-solid fa-circle-check me-2"></i> <span><?php echo $success; ?></span>
                                    </div>
                                <?php endif; ?>
                                
                                <form method="POST" action="">
                                    <div class="row mb-3">
                                        <div class="col-md-6 mb-3 mb-md-0">
                                            <label class="form-label fw-semibold text-muted">Organization / Full Name</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-0"><i class="fa-solid fa-building text-muted"></i></span>
                                                <input type="text" name="name" class="form-control bg-light border-0 px-3" placeholder="e.g., Green Earth NGO" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold text-muted">Email Address</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-0"><i class="fa-solid fa-envelope text-muted"></i></span>
                                                <input type="email" name="email" class="form-control bg-light border-0 px-3" placeholder="contact@org.com" required>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row mb-3">
                                        <div class="col-md-6 mb-3 mb-md-0">
                                            <label class="form-label fw-semibold text-muted">Secure Password</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-0"><i class="fa-solid fa-lock text-muted"></i></span>
                                                <input type="password" name="password" class="form-control bg-light border-0 px-3" placeholder="••••••••" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold text-muted">Register As</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-0"><i class="fa-solid fa-user-tag text-muted"></i></span>
                                                <select name="role" class="form-select bg-light border-0 px-3" required>
                                                    <option value="" disabled selected>Select Role</option>
                                                    <option value="restaurant">Restaurant / Donor</option>
                                                    <option value="ngo">NGO / Receiver</option>
                                                    <option value="admin">System Admin</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold text-muted">Phone Number</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-0"><i class="fa-solid fa-phone text-muted"></i></span>
                                            <input type="text" name="phone" class="form-control bg-light border-0 px-3" placeholder="+1 (234) 567-890" required>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <label class="form-label fw-semibold text-muted">Full Address</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-0"><i class="fa-solid fa-location-dot text-muted"></i></span>
                                            <textarea name="address" class="form-control bg-light border-0 px-3" rows="2" placeholder="123 Eco Way, Metro City" required></textarea>
                                        </div>
                                    </div>
                                    
                                    <div class="d-grid mb-4">
                                        <button type="submit" class="btn btn-primary-custom btn-lg shadow-sm"><i class="fa-solid fa-user-plus me-2"></i> Complete Registration</button>
                                    </div>
                                    
                                    <div class="text-center text-md-start">
                                        <span class="text-muted">Already have an account?</span> 
                                        <a href="login.php" class="text-success text-decoration-none fw-bold ms-1">Login Instead</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
