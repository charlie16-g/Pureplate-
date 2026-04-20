<?php
session_start();
require_once '../includes/db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'ngo') {
    header("Location: ../login.php");
    exit();
}

$ngo_id = $_SESSION['user_id'];

// Fetch NGO User Details
$stmt = $conn->prepare("SELECT name, email, phone, address, created_at FROM users WHERE id = ?");
$stmt->execute([$ngo_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch Metrics
$stmt_food = $conn->query("SELECT COUNT(*) FROM food_donations WHERE status='available'");
$available_food_count = $stmt_food->fetchColumn();

$stmt_req = $conn->prepare("SELECT COUNT(*) FROM requests WHERE ngo_id = ? AND status='accepted'");
$stmt_req->execute([$ngo_id]);
$accepted_requests = $stmt_req->fetchColumn();

?>
<?php require_once '../includes/header.php'; ?>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar p-0">
            <div class="d-flex flex-column mt-4">
                <a href="dashboard.php" class="nav-link active"><i class="fa-solid fa-chart-line me-2"></i> Dashboard</a>
                <a href="available_food.php" class="nav-link"><i class="fa-solid fa-map-location-dot me-2"></i> Available Food</a>
                <a href="my_requests.php" class="nav-link"><i class="fa-solid fa-list-check me-2"></i> My Requests</a>
                <a href="profile.php" class="nav-link"><i class="fa-solid fa-user me-2"></i> My Profile</a>
            </div>
        </div>
        
        <div class="col-md-10 p-4">
            <h2 class="mb-4 fw-bold">NGO Dashboard</h2>
            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="card dashboard-card shadow-sm border-0 rounded-4">
                        <div class="card-body d-flex align-items-center justify-content-between p-4">
                            <div>
                                <h6 class="text-muted mb-2 fw-semibold">Available Food Entries</h6>
                                <h3 class="mb-0 fw-bold"><?php echo $available_food_count; ?></h3>
                            </div>
                            <div class="stat-icon bg-success-subtle text-success rounded-circle p-3"><i class="fa-solid fa-bowl-food fs-3"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card dashboard-card shadow-sm border-0 rounded-4">
                        <div class="card-body d-flex align-items-center justify-content-between p-4">
                            <div>
                                <h6 class="text-muted mb-2 fw-semibold">My Requests Accepted</h6>
                                <h3 class="mb-0 fw-bold"><?php echo $accepted_requests; ?></h3>
                            </div>
                            <div class="stat-icon bg-info-subtle text-info rounded-circle p-3"><i class="fa-solid fa-truck-ramp-box fs-3"></i></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profile Details Section -->
            <?php if ($user): ?>
            <div class="card dashboard-card bg-white border-0 shadow-sm rounded-4 mt-4">
                <div class="card-header bg-white border-bottom pt-4 pb-3 px-4">
                    <h5 class="fw-bold mb-0"><i class="fa-solid fa-building-ngo text-success me-2"></i> Organization Details</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted fw-semibold small mb-1">Organization Name</label>
                            <p class="fs-5 fw-medium mb-0"><?php echo htmlspecialchars($user['name'] ?? 'N/A'); ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted fw-semibold small mb-1">Email Address</label>
                            <p class="fs-5 fw-medium mb-0"><?php echo htmlspecialchars($user['email'] ?? 'N/A'); ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted fw-semibold small mb-1">Contact Number</label>
                            <p class="fs-5 fw-medium mb-0"><?php echo htmlspecialchars($user['phone'] ?? 'N/A'); ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted fw-semibold small mb-1">Registration Date</label>
                            <p class="fs-5 fw-medium mb-0"><?php echo htmlspecialchars(date('d M Y', strtotime($user['created_at']))); ?></p>
                        </div>
                        <div class="col-12 mt-2">
                            <label class="text-muted fw-semibold small mb-1">Physical Address</label>
                            <p class="fs-5 fw-medium mb-0"><?php echo nl2br(htmlspecialchars($user['address'] ?? 'N/A')); ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <div class="alert alert-warning">
                <strong>Notice:</strong> Unable to load profile details at this time.
            </div>
            <?php endif; ?>
            
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>

