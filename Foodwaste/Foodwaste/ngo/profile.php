<?php
session_start();
require_once '../includes/db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'ngo') {
    header("Location: ../login.php");
    exit();
}
$ngo_id = $_SESSION['user_id'];
$success = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    
    $stmt = $conn->prepare("UPDATE users SET name=?, phone=?, address=? WHERE id=?");
    if($stmt->execute([$name, $phone, $address, $ngo_id])) {
        // Update session name if it changed
        $_SESSION['user_name'] = $name;
        $success = "Profile updated successfully!";
    } else {
        $error = "Failed to update profile.";
    }
}

// Fetch current data
$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$ngo_id]);
$user = $stmt->fetch();

?>
<?php require_once '../includes/header.php'; ?>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar p-0">
            <div class="d-flex flex-column mt-4">
                <a href="dashboard.php" class="nav-link"><i class="fa-solid fa-chart-line me-2"></i> Dashboard</a>
                <a href="available_food.php" class="nav-link"><i class="fa-solid fa-map-location-dot me-2"></i> Find Nearby Food</a>
                <a href="my_requests.php" class="nav-link"><i class="fa-solid fa-list-check me-2"></i> My Requests</a>
                <a href="profile.php" class="nav-link active"><i class="fa-solid fa-user me-2"></i> My Profile</a>
            </div>
        </div>
        
        <div class="col-md-10 p-4">
            <h2 class="mb-4 fw-bold">My Profile</h2>
            
            <?php if($success): ?><div class="alert alert-success d-flex align-items-center"><i class="fa-solid fa-check-circle me-2"></i> <?php echo $success; ?></div><?php endif; ?>
            <?php if($error): ?><div class="alert alert-danger d-flex align-items-center"><i class="fa-solid fa-exclamation-circle me-2"></i> <?php echo $error; ?></div><?php endif; ?>
            
            <div class="row">
                <div class="col-md-8">
                    <div class="card dashboard-card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
                            <h5 class="fw-bold mb-0">Organization Details</h5>
                        </div>
                        <div class="card-body p-4">
                            <form method="POST" action="">
                                <div class="mb-4">
                                    <label class="form-label text-muted fw-semibold">Email Address (Cannot be changed)</label>
                                    <input type="email" class="form-control bg-light border-0" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label text-muted fw-semibold">Organization Name</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0"><i class="fa-solid fa-building text-muted"></i></span>
                                        <input type="text" name="name" class="form-control bg-light border-0" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label text-muted fw-semibold">Phone Number</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0"><i class="fa-solid fa-phone text-muted"></i></span>
                                        <input type="text" name="phone" class="form-control bg-light border-0" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                                    </div>
                                </div>
                                <div class="mb-5">
                                    <label class="form-label text-muted fw-semibold">Primary Address</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0"><i class="fa-solid fa-location-dot text-muted"></i></span>
                                        <textarea name="address" class="form-control bg-light border-0" rows="3" required><?php echo htmlspecialchars($user['address']); ?></textarea>
                                    </div>
                                </div>
                                <button type="submit" name="update_profile" class="btn btn-primary-custom px-5 fw-bold"><i class="fa-solid fa-floppy-disk me-2"></i> Save Changes</button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4 mt-4 mt-md-0">
                    <div class="card dashboard-card border-0 shadow-sm rounded-4 text-center p-4 h-100">
                        <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mx-auto mb-4" style="width: 100px; height: 100px; font-size: 2.5rem;">
                            <i class="fa-solid fa-hand-holding-heart"></i>
                        </div>
                        <h4 class="fw-bold"><?php echo htmlspecialchars($user['name']); ?></h4>
                        <p class="text-muted mb-4">Verified NGO Partner</p>
                        <hr class="w-75 mx-auto mb-4 opacity-10">
                        <div class="text-start px-3">
                            <p class="mb-2"><i class="fa-solid fa-envelope text-success me-2" style="width:20px"></i> <small class="text-muted"><?php echo htmlspecialchars($user['email']); ?></small></p>
                            <p class="mb-2"><i class="fa-solid fa-phone text-success me-2" style="width:20px"></i> <small class="text-muted"><?php echo htmlspecialchars($user['phone']); ?></small></p>
                            <p class="mb-0"><i class="fa-solid fa-clock text-success me-2" style="width:20px"></i> <small class="text-muted">Joined <?php echo date('M Y', strtotime($user['created_at'])); ?></small></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
