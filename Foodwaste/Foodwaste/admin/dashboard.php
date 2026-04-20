<?php
session_start();
require_once '../includes/db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$stmt = $conn->query("SELECT COUNT(*) FROM users WHERE role='restaurant'");
$total_restaurants = $stmt->fetchColumn();

$stmt = $conn->query("SELECT COUNT(*) FROM users WHERE role='ngo'");
$total_ngos = $stmt->fetchColumn();

$stmt = $conn->query("SELECT COUNT(*) FROM food_donations");
$total_donations = $stmt->fetchColumn();

// Fetch data for the chart (Daily Waste/Donation Trend for the last 7 days)
$trend_stmt = $conn->query("SELECT DATE(created_at) as date, COUNT(*) as count FROM food_donations GROUP BY DATE(created_at) ORDER BY date DESC LIMIT 7");
$dates = [];
$counts = [];
while($row = $trend_stmt->fetch()) {
    $dates[] = date('M d', strtotime($row['date']));
    $counts[] = $row['count'];
}
// Reverse to show chronological order
$dates = array_reverse($dates);
$counts = array_reverse($counts);
?>
<?php require_once '../includes/header.php'; ?>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar p-0">
            <div class="d-flex flex-column mt-4">
                <a href="dashboard.php" class="nav-link active"><i class="fa-solid fa-chart-pie me-2"></i> Dashboard Overview</a>
                <a href="reports.php" class="nav-link"><i class="fa-solid fa-chart-column me-2"></i> Reports & Analytics</a>
                <a href="donations.php" class="nav-link"><i class="fa-solid fa-list-check me-2"></i> All Donations Record</a>
                <a href="messages.php" class="nav-link"><i class="fa-solid fa-envelope me-2"></i> Support Inbox</a>
                <hr class="mx-3 my-2 text-muted">
                <a href="manage_users.php?role=restaurant" class="nav-link"><i class="fa-solid fa-store me-2"></i> Manage Restaurants</a>
                <a href="manage_users.php?role=ngo" class="nav-link"><i class="fa-solid fa-hand-holding-heart me-2"></i> Manage NGOs</a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-10 p-4">
            <h2 class="mb-4 fw-bold">Admin Dashboard</h2>
            
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="card dashboard-card">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-muted mb-2 fw-semibold">Total Restaurants</h6>
                                <h3 class="mb-0 fw-bold"><?php echo $total_restaurants; ?></h3>
                            </div>
                            <div class="stat-icon p-3 bg-light rounded-circle text-primary"><i class="fa-solid fa-store"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card dashboard-card">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-muted mb-2 fw-semibold">Total NGOs</h6>
                                <h3 class="mb-0 fw-bold"><?php echo $total_ngos; ?></h3>
                            </div>
                            <div class="stat-icon p-3 bg-light rounded-circle text-success"><i class="fa-solid fa-hand-holding-heart"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card dashboard-card">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-muted mb-2 fw-semibold">Total Food Listed</h6>
                                <h3 class="mb-0 fw-bold"><?php echo $total_donations; ?></h3>
                            </div>
                            <div class="stat-icon p-3 bg-light rounded-circle text-warning"><i class="fa-solid fa-box-open"></i></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Graph Section -->
            <div class="row mb-4">
                <div class="col-md-8">
                    <div class="card dashboard-card h-100">
                        <div class="card-header bg-white pb-0 border-0 pt-4 px-4">
                            <h5 class="fw-bold mb-0">Daily Donation Trend (Last 7 Days)</h5>
                            <p class="text-muted small">Number of food batches saved/listed per day</p>
                        </div>
                        <div class="card-body p-4">
                            <canvas id="donationTrendChart" height="100"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card dashboard-card h-100">
                        <div class="card-header bg-white pb-0 border-0 pt-4 px-4">
                            <h5 class="fw-bold mb-0">Recent Registrations</h5>
                        </div>
                        <div class="card-body p-4">
                            <ul class="list-unstyled">
                                <?php
                                $stmt = $conn->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5");
                                while($row = $stmt->fetch()):
                                ?>
                                <li class="mb-3 border-bottom pb-2">
                                    <h6 class="mb-1 fw-bold"><?php echo htmlspecialchars($row['name']); ?> <span class="badge bg-<?php echo $row['role'] == 'restaurant' ? 'primary' : ($row['role'] == 'ngo' ? 'success' : 'secondary'); ?> ms-2" style="font-size: 0.7rem;"><?php echo ucfirst($row['role']); ?></span></h6>
                                    <small class="text-muted"><i class="fa-regular fa-clock"></i> <?php echo date('M d, Y', strtotime($row['created_at'])); ?></small>
                                </li>
                                <?php endwhile; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Recent Support Queries Preview -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card dashboard-card">
                        <div class="card-header bg-white pb-0 border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                            <h5 class="fw-bold mb-0">Recent Support Queries</h5>
                            <a href="messages.php" class="btn btn-sm btn-outline-primary">View All Inbox</a>
                        </div>
                        <div class="card-body p-4">
                            <ul class="list-group list-group-flush">
                                <?php
                                $stmt = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 3");
                                $dash_msgs = $stmt->fetchAll();
                                foreach($dash_msgs as $msg):
                                ?>
                                <li class="list-group-item px-0 py-3 d-flex justify-content-between align-items-center border-bottom">
                                    <div>
                                        <h6 class="mb-1 fw-bold"><?php echo htmlspecialchars($msg['subject']); ?> <?php if($msg['status'] == 'unread'): ?><span class="badge bg-warning text-dark ms-2" style="font-size: 0.7rem;">New</span><?php endif; ?></h6>
                                        <small class="text-muted">From: <strong><?php echo htmlspecialchars($msg['name']); ?></strong> &bull; <?php echo date('M d, Y', strtotime($msg['created_at'])); ?></small>
                                    </div>
                                    <a href="messages.php" class="btn btn-sm btn-light border shadow-sm rounded-circle" style="width: 35px; height: 35px;"><i class="fa-solid fa-arrow-right text-primary"></i></a>
                                </li>
                                <?php endforeach; ?>
                                <?php if(count($dash_msgs) == 0): ?>
                                    <div class="text-center py-4 text-muted">
                                        <i class="fa-solid fa-inbox fs-3 mb-2 opacity-50"></i>
                                        <p class="mb-0">No recent messages.</p>
                                    </div>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('donationTrendChart').getContext('2d');
    
    // Gradient for the line chart
    let gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(16, 185, 129, 0.5)');   
    gradient.addColorStop(1, 'rgba(16, 185, 129, 0.0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($dates); ?>,
            datasets: [{
                label: 'Donation Listings',
                data: <?php echo json_encode($counts); ?>,
                borderColor: '#10b981',
                backgroundColor: gradient,
                borderWidth: 3,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#10b981',
                pointBorderWidth: 2,
                pointRadius: 5,
                fill: true,
                tension: 0.4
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
                    ticks: {
                        stepSize: 1
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>
