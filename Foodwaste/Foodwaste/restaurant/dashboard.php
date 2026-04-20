<?php
session_start();
require_once '../includes/db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'restaurant') {
    header("Location: ../login.php");
    exit();
}

$restaurant_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT COUNT(*) FROM food_donations WHERE restaurant_id = ?");
$stmt->execute([$restaurant_id]);
$total_donated = $stmt->fetchColumn();

$stmt = $conn->prepare("SELECT COUNT(*) FROM requests r JOIN food_donations f ON r.food_id = f.id WHERE f.restaurant_id = ? AND r.status='pending'");
$stmt->execute([$restaurant_id]);
$pending_requests = $stmt->fetchColumn();

// Fetch rating statistics
$stmt = $conn->prepare("SELECT AVG(rating) as avg_rating, COUNT(id) as total_reviews FROM reviews WHERE restaurant_id = ?");
$stmt->execute([$restaurant_id]);
$rating_data = $stmt->fetch();
$avg_rating = $rating_data['avg_rating'] ? round($rating_data['avg_rating'], 1) : 0;
$total_reviews = $rating_data['total_reviews'];

?>
<?php require_once '../includes/header.php'; ?>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar p-0">
            <div class="d-flex flex-column mt-4">
                <a href="dashboard.php" class="nav-link active"><i class="fa-solid fa-chart-line me-2"></i> Dashboard</a>
                <a href="add_food.php" class="nav-link"><i class="fa-solid fa-plus-circle me-2"></i> Add Food</a>
                <a href="view_donations.php" class="nav-link"><i class="fa-solid fa-list me-2"></i> My Donations</a>
                <a href="ngo_requests.php" class="nav-link"><i class="fa-solid fa-bell me-2"></i> NGO Requests <span class="badge bg-danger rounded-pill"><?php echo $pending_requests; ?></span></a>
                <a href="profile.php" class="nav-link"><i class="fa-solid fa-store me-2"></i> My Profile</a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-10 p-4">
            <h2 class="mb-4">Restaurant Dashboard</h2>
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="card dashboard-card">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-muted mb-2">Total Food Listed</h6>
                                <h3 class="mb-0 fw-bold"><?php echo $total_donated; ?></h3>
                            </div>
                            <div class="stat-icon p-3 bg-light rounded-circle text-primary"><i class="fa-solid fa-box"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card dashboard-card">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-muted mb-2">Pending Requests</h6>
                                <h3 class="mb-0 fw-bold"><?php echo $pending_requests; ?></h3>
                            </div>
                            <div class="stat-icon p-3 bg-light rounded-circle text-warning"><i class="fa-solid fa-clock-rotate-left"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card dashboard-card bg-success text-white">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-white-50 mb-2">Restaurant Rating</h6>
                                <h3 class="mb-0 fw-bold">
                                    <?php echo $avg_rating > 0 ? $avg_rating . ' <i class="fa-solid fa-star text-warning fs-5"></i>' : 'New'; ?>
                                </h3>
                                <?php if($avg_rating > 0): ?>
                                    <small class="text-white-50">Based on <?php echo $total_reviews; ?> reviews</small>
                                <?php endif; ?>
                            </div>
                            <div class="stat-icon text-white opacity-50"><i class="fa-solid fa-ranking-star"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
