<?php
session_start();
require_once '../includes/db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Monthly Aggregation
$monthly_stmt = $conn->query("SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count FROM food_donations GROUP BY month ORDER BY month DESC LIMIT 6");
$m_dates = [];
$m_counts = [];
while($row = $monthly_stmt->fetch()) {
    // Convert YYYY-MM to readable Month Year
    $dateObj = DateTime::createFromFormat('!Y-m', $row['month']);
    $m_dates[] = $dateObj->format('F Y');
    $m_counts[] = $row['count'];
}
$m_dates = array_reverse($m_dates);
$m_counts = array_reverse($m_counts);

?>
<?php require_once '../includes/header.php'; ?>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar p-0">
            <div class="d-flex flex-column mt-4">
                <a href="dashboard.php" class="nav-link"><i class="fa-solid fa-chart-pie me-2"></i> Dashboard Overview</a>
                <a href="reports.php" class="nav-link active"><i class="fa-solid fa-chart-column me-2"></i> Reports & Analytics</a>
                <a href="donations.php" class="nav-link"><i class="fa-solid fa-list-check me-2"></i> All Donations Record</a>
                <a href="messages.php" class="nav-link"><i class="fa-solid fa-envelope me-2"></i> Support Inbox</a>
                <hr class="mx-3 my-2 text-muted">
                <a href="manage_users.php?role=restaurant" class="nav-link"><i class="fa-solid fa-store me-2"></i> Manage Restaurants</a>
                <a href="manage_users.php?role=ngo" class="nav-link"><i class="fa-solid fa-hand-holding-heart me-2"></i> Manage NGOs</a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-10 p-4">
            <h2 class="mb-4 fw-bold">Performance Reports & Analytics</h2>
            
            <div class="row g-4 mb-4">
                <div class="col-md-8">
                    <div class="card dashboard-card h-100">
                        <div class="card-header bg-white pb-0 border-0 pt-4 px-4">
                            <h5 class="fw-bold mb-0">Monthly Donation Trend</h5>
                            <p class="text-muted small">Volume of food saved by month</p>
                        </div>
                        <div class="card-body px-4">
                            <canvas id="monthlyTrendChart" height="120"></canvas>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card dashboard-card h-100">
                        <div class="card-header bg-white pb-0 border-0 pt-4 px-4 text-center">
                            <h5 class="fw-bold mb-0">Top Performing Restaurants</h5>
                            <p class="text-muted small mb-0">Based on total batches donated</p>
                        </div>
                        <div class="card-body p-4 pt-2">
                            <?php
                            $top_rest = $conn->query("SELECT u.name, COUNT(f.id) as total FROM users u JOIN food_donations f ON u.id = f.restaurant_id GROUP BY u.id ORDER BY total DESC LIMIT 5");
                            $rank = 1;
                            while($row = $top_rest->fetch()):
                            ?>
                            <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold me-3 shadow-sm" style="width: 35px; height: 35px;">#<?php echo $rank++; ?></div>
                                    <h6 class="mb-0 fw-semibold"><?php echo htmlspecialchars($row['name']); ?></h6>
                                </div>
                                <span class="badge badge-soft-success fs-6"><?php echo $row['total']; ?></span>
                            </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="card dashboard-card h-100">
                        <div class="card-header bg-white pb-0 border-0 pt-4 px-4 text-center">
                            <h5 class="fw-bold mb-0">Top Active NGOs</h5>
                            <p class="text-muted small mb-0">Based on accepted food requests</p>
                        </div>
                        <div class="card-body p-4 pt-2">
                            <?php
                            $top_ngo = $conn->query("SELECT u.name, COUNT(r.id) as total FROM users u JOIN requests r ON u.id = r.ngo_id WHERE r.status = 'accepted' GROUP BY u.id ORDER BY total DESC LIMIT 5");
                            $rank = 1;
                            while($row = $top_ngo->fetch()):
                            ?>
                            <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                                <div class="d-flex align-items-center">
                                    <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center fw-bold me-3 shadow-sm" style="width: 35px; height: 35px;">#<?php echo $rank++; ?></div>
                                    <h6 class="mb-0 fw-semibold"><?php echo htmlspecialchars($row['name']); ?></h6>
                                </div>
                                <span class="badge badge-soft-success fs-6"><?php echo $row['total']; ?></span>
                            </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const ctxM = document.getElementById('monthlyTrendChart').getContext('2d');

    new Chart(ctxM, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($m_dates); ?>,
            datasets: [{
                label: 'Monthly Donations',
                data: <?php echo json_encode($m_counts); ?>,
                backgroundColor: 'rgba(16, 185, 129, 0.8)',
                borderRadius: 8,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 },
                    grid: { color: 'rgba(0, 0, 0, 0.05)' }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>
