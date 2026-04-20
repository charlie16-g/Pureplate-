<?php
session_start();
require_once '../includes/db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$role_filter = isset($_GET['role']) ? $_GET['role'] : 'restaurant';

if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'");
    $stmt->execute([$id]);
    header("Location: manage_users.php?role=$role_filter");
    exit();
}
?>
<?php require_once '../includes/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar p-0">
            <div class="d-flex flex-column mt-4">
                <a href="dashboard.php" class="nav-link"><i class="fa-solid fa-chart-pie me-2"></i> Dashboard Overview</a>
                <a href="reports.php" class="nav-link"><i class="fa-solid fa-chart-column me-2"></i> Reports & Analytics</a>
                <a href="donations.php" class="nav-link"><i class="fa-solid fa-list-check me-2"></i> All Donations Record</a>
                <a href="messages.php" class="nav-link"><i class="fa-solid fa-envelope me-2"></i> Support Inbox</a>
                <hr class="mx-3 my-2 text-muted">
                <a href="manage_users.php?role=restaurant" class="nav-link <?php echo $role_filter == 'restaurant' ? 'active' : ''; ?>"><i class="fa-solid fa-store me-2"></i> Manage Restaurants</a>
                <a href="manage_users.php?role=ngo" class="nav-link <?php echo $role_filter == 'ngo' ? 'active' : ''; ?>"><i class="fa-solid fa-hand-holding-heart me-2"></i> Manage NGOs</a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-10 p-4">
            <h2 class="mb-4">Manage <?php echo ucfirst($role_filter); ?>s</h2>
            
            <div class="card dashboard-card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Address</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $stmt = $conn->prepare("SELECT * FROM users WHERE role = ? ORDER BY created_at DESC");
                                $stmt->execute([$role_filter]);
                                while($row = $stmt->fetch()):
                                ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                    <td><?php echo htmlspecialchars($row['address']); ?></td>
                                    <td>
                                        <a href="manage_users.php?role=<?php echo $role_filter; ?>&delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this user?');"><i class="fa-solid fa-trash"></i> Delete</a>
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
