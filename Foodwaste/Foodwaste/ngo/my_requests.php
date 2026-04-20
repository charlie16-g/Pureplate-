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

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['rate_pickup'])) {
    $request_id = $_POST['request_id'];
    $food_id = $_POST['food_id'];
    $restaurant_id = $_POST['restaurant_id'];
    $rating = $_POST['rating'];
    $review_text = $_POST['review_text'];
    
    try {
        $conn->beginTransaction();
        
        // Ensure rating is valid
        if($rating < 1 || $rating > 5) throw new Exception("Invalid Rating.");
        
        // 1. Mark Request as Completed
        $stmt = $conn->prepare("UPDATE requests SET status='completed' WHERE id = ? AND ngo_id = ?");
        $stmt->execute([$request_id, $ngo_id]);
        
        // 2. Mark Food Donation as Completed
        $stmt = $conn->prepare("UPDATE food_donations SET status='completed' WHERE id = ?");
        $stmt->execute([$food_id]);
        
        // 3. Insert Review
        $stmt = $conn->prepare("INSERT INTO reviews (request_id, restaurant_id, ngo_id, rating, review_text) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$request_id, $restaurant_id, $ngo_id, $rating, $review_text]);
        
        $conn->commit();
        $success = "Pickup successful! Thank you for rating the restaurant.";
    } catch(Exception $e) {
        $conn->rollBack();
        $error = "Failed to process pickup and rating: " . $e->getMessage();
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
                <a href="available_food.php" class="nav-link"><i class="fa-solid fa-map-location-dot me-2"></i> Available Food</a>
                <a href="my_requests.php" class="nav-link active"><i class="fa-solid fa-list-check me-2"></i> My Requests</a>
            </div>
        </div>
        
        <div class="col-md-10 p-4">
            <h2 class="mb-4 fw-bold">My Requests Directory</h2>
            
            <?php if($success): ?><div class="alert alert-success"><i class="fa-solid fa-circle-check me-2"></i> <?php echo $success; ?></div><?php endif; ?>
            <?php if($error): ?><div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation me-2"></i> <?php echo $error; ?></div><?php endif; ?>

            <div class="card dashboard-card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4 py-3">Food Item</th>
                                    <th class="py-3">Restaurant</th>
                                    <th class="py-3">Location</th>
                                    <th class="py-3">Contact</th>
                                    <th class="py-3">Request Date</th>
                                    <th class="py-3">Status / Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $stmt = $conn->prepare("SELECT r.*, f.food_name, f.location, f.restaurant_id, u.name as restaurant_name, u.phone FROM requests r JOIN food_donations f ON r.food_id = f.id JOIN users u ON f.restaurant_id = u.id WHERE r.ngo_id = ? ORDER BY r.created_at DESC");
                                $stmt->execute([$ngo_id]);
                                while($row = $stmt->fetch()):
                                ?>
                                <tr>
                                    <td class="ps-4 fw-bold text-dark"><?php echo htmlspecialchars($row['food_name']); ?></td>
                                    <td><i class="fa-solid fa-store text-muted me-1"></i> <?php echo htmlspecialchars($row['restaurant_name']); ?></td>
                                    <td><small class="text-muted"><?php echo htmlspecialchars($row['location']); ?></small></td>
                                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                                    <td>
                                        <?php if($row['status'] == 'pending'): ?>
                                            <span class="badge bg-warning text-dark"><i class="fa-regular fa-clock me-1"></i> Pending</span>
                                        <?php elseif($row['status'] == 'accepted'): ?>
                                            <button class="btn btn-sm btn-success fw-bold p-2" data-bs-toggle="modal" data-bs-target="#rateModal<?php echo $row['id']; ?>">
                                                <i class="fa-solid fa-box-open me-1"></i> Picked Up? Rate them
                                            </button>
                                        <?php elseif($row['status'] == 'completed'): ?>
                                            <span class="badge bg-secondary"><i class="fa-solid fa-check-double me-1"></i> Completed & Rated</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger"><i class="fa-solid fa-xmark me-1"></i> Rejected</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>

                                <!-- Rating Modal -->
                                <?php if($row['status'] == 'accepted'): ?>
                                <div class="modal fade" id="rateModal<?php echo $row['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form method="POST" action="">
                                            <div class="modal-content border-0 shadow-lg rounded-4">
                                                <div class="modal-header bg-success text-white border-0 rounded-top-4">
                                                    <h5 class="modal-title fw-bold">Rate <?php echo htmlspecialchars($row['restaurant_name']); ?></h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body p-4 text-center">
                                                    <p class="text-muted mb-4">Did you successfully pick up <strong><?php echo htmlspecialchars($row['food_name']); ?></strong>? Let everyone know how it went!</p>
                                                    
                                                    <input type="hidden" name="request_id" value="<?php echo $row['id']; ?>">
                                                    <input type="hidden" name="food_id" value="<?php echo $row['food_id']; ?>">
                                                    <input type="hidden" name="restaurant_id" value="<?php echo $row['restaurant_id']; ?>">
                                                    
                                                    <div class="mb-4">
                                                        <label class="form-label fw-bold d-block">Overall Rating</label>
                                                        <div class="d-flex justify-content-center gap-3 fs-3">
                                                            <div class="form-check form-check-inline m-0">
                                                                <input class="form-check-input d-none star-radio" type="radio" name="rating" id="star1_<?php echo $row['id']; ?>" value="1" required>
                                                                <label class="form-check-label text-warning star-label" for="star1_<?php echo $row['id']; ?>"><i class="fa-regular fa-star"></i> 1</label>
                                                            </div>
                                                            <div class="form-check form-check-inline m-0">
                                                                <input class="form-check-input d-none star-radio" type="radio" name="rating" id="star2_<?php echo $row['id']; ?>" value="2">
                                                                <label class="form-check-label text-warning star-label" for="star2_<?php echo $row['id']; ?>"><i class="fa-regular fa-star"></i> 2</label>
                                                            </div>
                                                            <div class="form-check form-check-inline m-0">
                                                                <input class="form-check-input d-none star-radio" type="radio" name="rating" id="star3_<?php echo $row['id']; ?>" value="3">
                                                                <label class="form-check-label text-warning star-label" for="star3_<?php echo $row['id']; ?>"><i class="fa-regular fa-star"></i> 3</label>
                                                            </div>
                                                            <div class="form-check form-check-inline m-0">
                                                                <input class="form-check-input d-none star-radio" type="radio" name="rating" id="star4_<?php echo $row['id']; ?>" value="4">
                                                                <label class="form-check-label text-warning star-label" for="star4_<?php echo $row['id']; ?>"><i class="fa-regular fa-star"></i> 4</label>
                                                            </div>
                                                            <div class="form-check form-check-inline m-0">
                                                                <input class="form-check-input d-none star-radio" type="radio" name="rating" id="star5_<?php echo $row['id']; ?>" value="5">
                                                                <label class="form-check-label text-warning star-label" for="star5_<?php echo $row['id']; ?>"><i class="fa-regular fa-star"></i> 5</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="mb-1 text-start">
                                                        <label class="form-label fw-bold">Review Comment</label>
                                                        <textarea name="review_text" class="form-control bg-light border-0" rows="3" placeholder="e.g., Great food, perfectly packaged, super friendly!"></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-0 p-4 pt-0">
                                                    <button type="button" class="btn btn-light fw-bold" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" name="rate_pickup" class="btn btn-success fw-bold px-4">Complete & Submit Rating</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <?php endif; ?>

                                <?php endwhile; ?>
                                
                                <?php if($stmt->rowCount() == 0): ?>
                                <tr><td colspan="6" class="text-center py-5 text-muted">You haven't requested any food yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Basic aesthetic toggle for the stars */
.star-radio:checked + .star-label i {
    font-weight: 900;
}
.star-label {
    cursor: pointer;
    transition: transform 0.2s;
}
.star-label:hover {
    transform: scale(1.2);
}
</style>

<script>
// Logic to visually fill all stars up to the chosen one
document.querySelectorAll('.star-radio').forEach(radio => {
    radio.addEventListener('change', function() {
        let name = this.name;
        let form = this.closest('form');
        let val = parseInt(this.value);
        let siblings = Array.from(form.querySelectorAll('.star-radio'));
        
        siblings.forEach(sib => {
            let sibVal = parseInt(sib.value);
            let icon = sib.nextElementSibling.querySelector('i');
            if(sibVal <= val) {
                icon.classList.remove('fa-regular');
                icon.classList.add('fa-solid');
            } else {
                icon.classList.add('fa-regular');
                icon.classList.remove('fa-solid');
            }
        });
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>
