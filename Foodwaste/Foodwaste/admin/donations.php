<?php
session_start();
require_once '../includes/db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';

$query = "SELECT f.*, u.name as restaurant_name FROM food_donations f JOIN users u ON f.restaurant_id = u.id";
$params = [];

if($status_filter != 'all') {
    $query .= " WHERE f.status = ?";
    $params[] = $status_filter;
}
$query .= " ORDER BY f.created_at DESC";

$stmt = $conn->prepare($query);
$stmt->execute($params);
?>
<?php require_once '../includes/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar p-0">
            <div class="d-flex flex-column mt-4">
                <a href="dashboard.php" class="nav-link"><i class="fa-solid fa-chart-pie me-2"></i> Dashboard Overview</a>
                <a href="reports.php" class="nav-link"><i class="fa-solid fa-chart-column me-2"></i> Reports & Analytics</a>
                <a href="donations.php" class="nav-link active"><i class="fa-solid fa-list-check me-2"></i> All Donations Record</a>
                <a href="messages.php" class="nav-link"><i class="fa-solid fa-envelope me-2"></i> Support Inbox</a>
                <hr class="mx-3 my-2 text-muted">
                <a href="manage_users.php?role=restaurant" class="nav-link"><i class="fa-solid fa-store me-2"></i> Manage Restaurants</a>
                <a href="manage_users.php?role=ngo" class="nav-link"><i class="fa-solid fa-hand-holding-heart me-2"></i> Manage NGOs</a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold mb-0">Master Donation Records</h2>
                
                <div class="btn-group">
                    <a href="?status=all" class="btn <?php echo $status_filter == 'all' ? 'btn-primary-custom' : 'btn-outline-secondary'; ?>">All</a>
                    <a href="?status=available" class="btn <?php echo $status_filter == 'available' ? 'btn-primary-custom' : 'btn-outline-secondary'; ?>">Available</a>
                    <a href="?status=requested" class="btn <?php echo $status_filter == 'requested' ? 'btn-primary-custom' : 'btn-outline-secondary'; ?>">Requested</a>
                    <a href="?status=completed" class="btn <?php echo $status_filter == 'completed' ? 'btn-primary-custom' : 'btn-outline-secondary'; ?>">Completed</a>
                </div>
            </div>
            
            <div class="card dashboard-card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4 py-3">ID</th>
                                    <th class="py-3">Food Item</th>
                                    <th class="py-3">Restaurant Donor</th>
                                    <th class="py-3">Category</th>
                                    <th class="py-3">Quantity</th>
                                    <th class="py-3">Status</th>
                                    <th class="py-3">Date Listed</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = $stmt->fetch()): ?>
                                <tr>
                                    <td class="ps-4 fw-bold text-muted">#<?php echo $row['id']; ?></td>
                                    <td><span class="fw-semibold text-dark"><?php echo htmlspecialchars($row['food_name']); ?></span></td>
                                    <td><i class="fa-solid fa-store text-muted me-1 small"></i> <?php echo htmlspecialchars($row['restaurant_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['category']); ?></td>
                                    <td><?php echo htmlspecialchars($row['quantity']); ?></td>
                                    <td>
                                        <?php if($row['status'] == 'available'): ?>
                                            <span class="badge badge-soft-success pt-1">Available</span>
                                        <?php elseif($row['status'] == 'requested'): ?>
                                            <span class="badge bg-warning text-dark pt-1">Requested</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary pt-1">Completed</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-muted"><small><i class="fa-regular fa-calendar me-1"></i> <?php echo date('M d, Y', strtotime($row['created_at'])); ?></small></td>
                                </tr>
                                <?php endwhile; ?>
                                
                                <?php if($stmt->rowCount() == 0): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">No donations found matching this criteria.</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
