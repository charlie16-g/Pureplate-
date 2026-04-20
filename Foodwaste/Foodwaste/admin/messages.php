<?php
session_start();
require_once '../includes/db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$success = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['resolve_message'])) {
    $msg_id = $_POST['message_id'];
    $stmt = $conn->prepare("UPDATE contact_messages SET status='resolved' WHERE id=?");
    if($stmt->execute([$msg_id])) {
        $success = "Support query marked as resolved.";
    } else {
        $error = "Failed to update status.";
    }
}
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_message'])) {
    $msg_id = $_POST['message_id'];
    $stmt = $conn->prepare("DELETE FROM contact_messages WHERE id=?");
    if($stmt->execute([$msg_id])) {
        $success = "Support query deleted successfully.";
    } else {
        $error = "Failed to delete message.";
    }
}

// Fetch all messages
$stmt = $conn->query("SELECT * FROM contact_messages ORDER BY status ASC, created_at DESC");
$messages = $stmt->fetchAll();

// Count unread
$stmt_unread = $conn->query("SELECT COUNT(*) FROM contact_messages WHERE status='unread'");
$unread_count = $stmt_unread->fetchColumn();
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
                <a href="messages.php" class="nav-link active"><i class="fa-solid fa-envelope me-2"></i> Support Inbox <?php if($unread_count > 0): ?><span class="badge bg-danger rounded-pill ms-1"><?php echo $unread_count; ?></span><?php endif; ?></a>
                <hr class="mx-3 my-2 text-muted">
                <a href="manage_users.php?role=restaurant" class="nav-link"><i class="fa-solid fa-store me-2"></i> Manage Restaurants</a>
                <a href="manage_users.php?role=ngo" class="nav-link"><i class="fa-solid fa-hand-holding-heart me-2"></i> Manage NGOs</a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-10 p-4 bg-light min-vh-100">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-1 fw-bold text-dark">Support Inbox</h2>
                    <p class="text-muted mb-0">Manage and respond to queries sent from the Contact page.</p>
                </div>
            </div>
            
            <?php if($success): ?>
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i> <?php echo $success; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <?php if($error): ?>
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i> <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <div class="row">
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-white">
                                    <tr>
                                        <th class="py-3 px-4 text-muted fw-semibold">Status</th>
                                        <th class="py-3 text-muted fw-semibold">User Details</th>
                                        <th class="py-3 text-muted fw-semibold" style="min-width: 300px;">Subject & Message</th>
                                        <th class="py-3 text-muted fw-semibold">Date</th>
                                        <th class="py-3 px-4 text-end text-muted fw-semibold">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="border-top-0">
                                    <?php foreach($messages as $msg): ?>
                                    <tr class="<?php echo $msg['status'] == 'unread' ? 'bg-light' : 'bg-white opacity-75'; ?>">
                                        <td class="px-4">
                                            <?php if($msg['status'] == 'unread'): ?>
                                                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill"><i class="fa-solid fa-circle-dot me-1" style="font-size: 0.6rem;"></i> Needs Action</span>
                                            <?php else: ?>
                                                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill"><i class="fa-solid fa-check me-1"></i> Resolved</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold me-3" style="width: 40px; height: 40px;">
                                                    <?php echo strtoupper(substr(htmlspecialchars($msg['name']), 0, 1)); ?>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0 fw-bold <?php echo $msg['status'] == 'unread' ? 'text-dark' : 'text-muted'; ?>"><?php echo htmlspecialchars($msg['name']); ?></h6>
                                                    <a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>" class="small text-decoration-none text-muted"><i class="fa-solid fa-envelope me-1"></i><?php echo htmlspecialchars($msg['email']); ?></a>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <h6 class="mb-1 <?php echo $msg['status'] == 'unread' ? 'fw-bold' : ''; ?>"><?php echo htmlspecialchars($msg['subject']); ?></h6>
                                            <p class="mb-0 text-muted small text-truncate" style="max-width: 350px;">
                                                <?php echo htmlspecialchars($msg['message']); ?>
                                            </p>
                                        </td>
                                        <td>
                                            <span class="text-muted small">
                                                <?php echo date('M d, Y', strtotime($msg['created_at'])); ?><br>
                                                <?php echo date('h:i A', strtotime($msg['created_at'])); ?>
                                            </span>
                                        </td>
                                        <td class="px-4 text-end">
                                            <button class="btn btn-sm btn-light border shadow-sm rounded-circle me-1" title="Read Full Message" data-bs-toggle="modal" data-bs-target="#readModal<?php echo $msg['id']; ?>" style="width: 35px; height: 35px;"><i class="fa-solid fa-eye text-primary"></i></button>
                                            
                                            <?php if($msg['status'] == 'unread'): ?>
                                                <form method="POST" class="d-inline">
                                                    <input type="hidden" name="message_id" value="<?php echo $msg['id']; ?>">
                                                    <button type="submit" name="resolve_message" class="btn btn-sm btn-light border shadow-sm rounded-circle" title="Mark as Resolved" style="width: 35px; height: 35px;"><i class="fa-solid fa-check text-success"></i></button>
                                                </form>
                                            <?php else: ?>
                                                <form method="POST" class="d-inline">
                                                    <input type="hidden" name="message_id" value="<?php echo $msg['id']; ?>">
                                                    <button type="submit" name="delete_message" class="btn btn-sm btn-light border shadow-sm rounded-circle" title="Delete Log" onclick="return confirm('Delete this record permanently?');" style="width: 35px; height: 35px;"><i class="fa-solid fa-trash text-danger"></i></button>
                                                </form>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    
                                    <!-- Read full message modal -->
                                    <div class="modal fade" id="readModal<?php echo $msg['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 shadow-lg rounded-4">
                                                <div class="modal-header border-bottom bg-light rounded-top-4 p-4">
                                                    <div class="d-flex align-items-center">
                                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold me-3" style="width: 50px; height: 50px; font-size: 1.2rem;">
                                                            <?php echo strtoupper(substr(htmlspecialchars($msg['name']), 0, 1)); ?>
                                                        </div>
                                                        <div>
                                                            <h5 class="mb-0 fw-bold"><?php echo htmlspecialchars($msg['name']); ?></h5>
                                                            <a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>" class="small text-decoration-none text-muted"><i class="fa-solid fa-envelope me-1"></i><?php echo htmlspecialchars($msg['email']); ?></a>
                                                        </div>
                                                    </div>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body p-4">
                                                    <span class="badge bg-light text-muted border mb-3"><i class="fa-regular fa-clock me-1"></i> <?php echo date('M d, Y h:i A', strtotime($msg['created_at'])); ?></span>
                                                    <h5 class="fw-bold text-dark mb-3">Topic: <?php echo htmlspecialchars($msg['subject']); ?></h5>
                                                    <div class="p-4 bg-light rounded-4 text-dark" style="white-space: pre-wrap;"><?php echo htmlspecialchars($msg['message']); ?></div>
                                                </div>
                                                <div class="modal-footer border-top-0 p-4 pt-0">
                                                    <a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>?subject=Re: <?php echo urlencode($msg['subject']); ?>" class="btn btn-primary-custom flex-grow-1"><i class="fa-solid fa-reply me-2"></i> Reply directly via Email</a>
                                                    <?php if($msg['status'] == 'unread'): ?>
                                                    <form method="POST" class="m-0">
                                                        <input type="hidden" name="message_id" value="<?php echo $msg['id']; ?>">
                                                        <button type="submit" name="resolve_message" class="btn btn-success"><i class="fa-solid fa-check me-1"></i> Mark Resolved</button>
                                                    </form>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                    
                                    <?php if(count($messages) == 0): ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <div class="text-muted mb-3"><i class="fa-solid fa-inbox display-4 opacity-50"></i></div>
                                            <h5 class="text-dark fw-bold">Inbox Empty</h5>
                                            <p class="text-muted">You have no support messages currently.</p>
                                        </td>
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
</div>

<?php require_once '../includes/footer.php'; ?>
