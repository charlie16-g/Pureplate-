<?php
session_start();
require_once '../includes/db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'restaurant') {
    header("Location: ../login.php");
    exit();
}

$restaurant_id = $_SESSION['user_id'];

if(isset($_GET['action']) && isset($_GET['req_id'])) {
    $action = $_GET['action'];
    $req_id = $_GET['req_id'];
    
    if($action == 'accept') {
        $stmt = $conn->prepare("UPDATE requests SET status='accepted' WHERE id=?");
        $stmt->execute([$req_id]);
        
        $stmt = $conn->prepare("UPDATE food_donations SET status='completed' WHERE id=(SELECT food_id FROM requests WHERE id=?)");
        $stmt->execute([$req_id]);
    } else if($action == 'reject') {
        $stmt = $conn->prepare("UPDATE requests SET status='rejected' WHERE id=?");
        $stmt->execute([$req_id]);
        
        $stmt = $conn->prepare("UPDATE food_donations SET status='available' WHERE id=(SELECT food_id FROM requests WHERE id=?)");
        $stmt->execute([$req_id]);
    }
    header("Location: ngo_requests.php");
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
                <a href="view_donations.php" class="nav-link"><i class="fa-solid fa-list me-2"></i> My Donations</a>
                <a href="ngo_requests.php" class="nav-link active"><i class="fa-solid fa-bell me-2"></i> NGO Requests</a>
                <a href="profile.php" class="nav-link"><i class="fa-solid fa-store me-2"></i> My Profile</a>
            </div>
        </div>
        
        <div class="col-md-10 p-4">
            <h2 class="mb-4">NGO Requests</h2>
            <div class="card dashboard-card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>NGO Name</th>
                                    <th>Food Requested</th>
                                    <th>Message</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $stmt = $conn->prepare("SELECT r.*, u.name as ngo_name, f.food_name FROM requests r JOIN users u ON r.ngo_id = u.id JOIN food_donations f ON r.food_id = f.id WHERE f.restaurant_id = ? ORDER BY r.created_at DESC");
                                $stmt->execute([$restaurant_id]);
                                while($row = $stmt->fetch()):
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['ngo_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['food_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['request_message']); ?></td>
                                    <td>
                                        <?php if($row['status'] == 'pending'): ?>
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        <?php elseif($row['status'] == 'accepted'): ?>
                                            <span class="badge bg-success">Accepted</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Rejected</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($row['status'] == 'pending'): ?>
                                            <a href="ngo_requests.php?action=accept&req_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-success me-1"><i class="fa-solid fa-check"></i> Accept</a>
                                            <a href="ngo_requests.php?action=reject&req_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger"><i class="fa-solid fa-xmark"></i> Reject</a>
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
