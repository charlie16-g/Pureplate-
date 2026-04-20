<?php
session_start();
require_once '../includes/db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'restaurant') {
    header("Location: ../login.php");
    exit();
}
$restaurant_id = $_SESSION['user_id'];

if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM food_donations WHERE id = ? AND restaurant_id = ?");
    $stmt->execute([$id, $restaurant_id]);
    header("Location: view_donations.php");
    exit();
}
?>
<?php require_once '../includes/header.php'; ?>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar p-0">
            <div class="d-flex flex-column mt-4">
                <a href="dashboard.php" class="nav-link"><i class="fa-solid fa-chart-line me-2"></i> Dashboard</a>
                <a href="add_food.php" class="nav-link"><i class="fa-solid fa-plus-circle me-2"></i> Add Food</a>
                <a href="view_donations.php" class="nav-link active"><i class="fa-solid fa-list me-2"></i> My Donations</a>
                <a href="ngo_requests.php" class="nav-link"><i class="fa-solid fa-bell me-2"></i> NGO Requests</a>
                <a href="profile.php" class="nav-link"><i class="fa-solid fa-store me-2"></i> My Profile</a>
            </div>
        </div>
        
        <div class="col-md-10 p-4">
            <h2 class="mb-4">My Donations</h2>
            <div class="card dashboard-card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Food Name</th>
                                    <th>Category</th>
                                    <th>Quantity</th>
                                    <th>Expiry Time</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $stmt = $conn->prepare("SELECT * FROM food_donations WHERE restaurant_id = ? ORDER BY created_at DESC");
                                $stmt->execute([$restaurant_id]);
                                while($row = $stmt->fetch()):
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['food_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['category']); ?></td>
                                    <td><?php echo htmlspecialchars($row['quantity']); ?></td>
                                    <td><?php echo date('M d, Y h:i A', strtotime($row['expiry_time'])); ?></td>
                                    <td>
                                        <?php if($row['status'] == 'available'): ?>
                                            <span class="badge bg-success">Available</span>
                                        <?php elseif($row['status'] == 'requested'): ?>
                                            <span class="badge bg-warning text-dark">Requested</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Completed</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($row['status'] == 'available'): ?>
                                            <a href="view_donations.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete listing?');"><i class="fa-solid fa-trash"></i></a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
