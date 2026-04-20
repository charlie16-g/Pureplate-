<?php
session_start();
require_once 'includes/db.php';

if(isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND role = ?");
    $stmt->execute([$email, $role]);
    $user = $stmt->fetch();

    if($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];

        if($user['role'] == 'admin') header("Location: admin/dashboard.php");
        else if($user['role'] == 'restaurant') header("Location: restaurant/dashboard.php");
        else header("Location: ngo/dashboard.php");
        exit();
    } else {
        $error = "Invalid credentials or incorrect role selected!";
    }
}
?>
<?php require_once 'includes/header.php'; ?>

<section class="d-flex align-items-center py-5" style="min-height: calc(100vh - 76px); background: #f3f4f6;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="row g-0">
                        <div class="col-md-5 d-none d-md-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.9), rgba(5, 150, 105, 0.9)), url('https://images.unsplash.com/photo-1594708767771-a7502209ff51?auto=format&fit=crop&q=80&w=1000') center/cover;">
                            <div class="text-center text-white p-4">
                                <i class="fa-solid fa-leaf display-1 mb-4"></i>
                                <h2 class="fw-bold mb-3">Welcome Back!</h2>
                                <p class="lead fw-medium">Log in to continue your mission of making the world a better, hunger-free place.</p>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="card-body p-5">
                                <div class="text-center mb-4">
                                    <h3 class="fw-bold text-dark mb-1">Account Login</h3>
                                    <p class="text-muted">Fill in your details to access your dashboard</p>
                                </div>
                                
                                <?php if($error): ?>
                                    <div class="alert alert-danger d-flex align-items-center rounded-3">
                                        <i class="fa-solid fa-circle-exclamation me-2"></i> <span><?php echo $error; ?></span>
                                    </div>
                                <?php endif; ?>
                                
                                <form method="POST" action="">
                                    <div class="mb-4">
                                        <label class="form-label fw-semibold text-muted">Email Address</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-0"><i class="fa-solid fa-envelope text-muted"></i></span>
                                            <input type="email" name="email" class="form-control form-control-lg bg-light border-0 px-3" placeholder="enter@email.com" required>
                                        </div>
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label fw-semibold text-muted">Password</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-0"><i class="fa-solid fa-lock text-muted"></i></span>
                                            <input type="password" name="password" class="form-control form-control-lg bg-light border-0 px-3" placeholder="••••••••" required>
                                        </div>
                                    </div>
                                    <div class="mb-5">
                                        <label class="form-label fw-semibold text-muted">Login As</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-0"><i class="fa-solid fa-user-shield text-muted"></i></span>
                                            <select name="role" class="form-select form-control-lg bg-light border-0 px-3" required>
                                                <option value="" disabled selected>Select your account type</option>
                                                <option value="admin">System Admin</option>
                                                <option value="restaurant">Restaurant / Donor</option>
                                                <option value="ngo">NGO / Receiver</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="d-grid mb-4">
                                        <button type="submit" class="btn btn-primary-custom btn-lg shadow-sm"><i class="fa-solid fa-arrow-right-to-bracket me-2"></i> Log In to Dashboard</button>
                                    </div>
                                    
                                    <div class="text-center">
                                        <span class="text-muted">Don't have an account?</span> 
                                        <a href="register.php" class="text-success text-decoration-none fw-bold ms-1">Register Now</a>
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
