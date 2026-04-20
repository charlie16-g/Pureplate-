<?php
session_start();
require_once '../includes/db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'restaurant') {
    header("Location: ../login.php");
    exit();
}

$success = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $food_name = $_POST['food_name'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];
    $expiry_time = $_POST['expiry_time'];
    $location = $_POST['location'];
    $lat = isset($_POST['lat']) && is_numeric($_POST['lat']) ? $_POST['lat'] : 0;
    $lng = isset($_POST['lng']) && is_numeric($_POST['lng']) ? $_POST['lng'] : 0;
    
    $image_url = 'https://images.unsplash.com/photo-1579113800032-c38bd7635818?auto=format&fit=crop&w=500&q=80';

    $stmt = $conn->prepare("INSERT INTO food_donations (restaurant_id, food_name, category, quantity, expiry_time, location, lat, lng, image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if($stmt->execute([$_SESSION['user_id'], $food_name, $category, $quantity, $expiry_time, $location, $lat, $lng, $image_url])) {
        $success = "Food listed successfully!";
    } else {
        $error = "Failed to list food.";
    }
}
?>
<?php require_once '../includes/header.php'; ?>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar p-0">
            <div class="d-flex flex-column mt-4">
                <a href="dashboard.php" class="nav-link"><i class="fa-solid fa-chart-line me-2"></i> Dashboard</a>
                <a href="add_food.php" class="nav-link active"><i class="fa-solid fa-plus-circle me-2"></i> Add Food</a>
                <a href="view_donations.php" class="nav-link"><i class="fa-solid fa-list me-2"></i> My Donations</a>
                <a href="ngo_requests.php" class="nav-link"><i class="fa-solid fa-bell me-2"></i> NGO Requests</a>
                <a href="profile.php" class="nav-link"><i class="fa-solid fa-store me-2"></i> My Profile</a>
            </div>
        </div>
        
        <div class="col-md-10 p-4">
            <h2 class="mb-4">Add Surplus Food</h2>
            <div class="card dashboard-card">
                <div class="card-body p-4">
                    <?php if($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
                    <?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Food Name</label>
                                <input type="text" name="food_name" class="form-control" required placeholder="e.g., 50 plates of Veg Biryani">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Category</label>
                                <select name="category" class="form-select" required>
                                    <option value="Cooked Food">Cooked Food</option>
                                    <option value="Raw Materials">Raw Materials</option>
                                    <option value="Packaged Food">Packaged Food</option>
                                    <option value="Beverages">Beverages</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Quantity</label>
                                <input type="text" name="quantity" class="form-control" required placeholder="e.g., 50 kgs, 20 packets">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Expiry Time</label>
                                <input type="datetime-local" name="expiry_time" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Pickup Location</label>
                            <textarea name="location" class="form-control bg-light border-0" rows="3" required placeholder="Enter precise pickup instructions or address..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary-custom px-4 shadow-sm">List Food</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
