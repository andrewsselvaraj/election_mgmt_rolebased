<?php
session_start();
require_once 'config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$database = new Database();
$db = $database->getConnection();

$message = '';
$message_type = '';

// Handle form submissions
if ($_POST) {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $mp_name = $_POST['mp_name'] ?? '';
        $constituency = $_POST['constituency'] ?? '';
        $party = $_POST['party'] ?? '';
        $state = $_POST['state'] ?? '';
        $district = $_POST['district'] ?? '';
        $status = $_POST['status'] ?? 'pending';
        $election_status = $_POST['election_status'] ?? 'contesting';
        $verification_status = $_POST['verification_status'] ?? 'pending';
        $approval_status = $_POST['approval_status'] ?? 'pending';
        
        if ($mp_name && $constituency) {
            $query = "INSERT INTO mp_master (mp_name, constituency, party, state, district, status, election_status, verification_status, approval_status) 
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $db->prepare($query);
            if ($stmt->execute([$mp_name, $constituency, $party, $state, $district, $status, $election_status, $verification_status, $approval_status])) {
                $message = 'MP added successfully!';
                $message_type = 'success';
            } else {
                $message = 'Error adding MP. Please try again.';
                $message_type = 'danger';
            }
        } else {
            $message = 'Please fill in all required fields.';
            $message_type = 'warning';
        }
    } elseif ($action === 'edit') {
        $id = $_POST['id'] ?? 0;
        $mp_name = $_POST['mp_name'] ?? '';
        $constituency = $_POST['constituency'] ?? '';
        $party = $_POST['party'] ?? '';
        $state = $_POST['state'] ?? '';
        $district = $_POST['district'] ?? '';
        $status = $_POST['status'] ?? 'pending';
        $election_status = $_POST['election_status'] ?? 'contesting';
        $verification_status = $_POST['verification_status'] ?? 'pending';
        $approval_status = $_POST['approval_status'] ?? 'pending';
        
        if ($id && $mp_name && $constituency) {
            $query = "UPDATE mp_master SET mp_name=?, constituency=?, party=?, state=?, district=?, status=?, election_status=?, verification_status=?, approval_status=? WHERE id=?";
            $stmt = $db->prepare($query);
            if ($stmt->execute([$mp_name, $constituency, $party, $state, $district, $status, $election_status, $verification_status, $approval_status, $id])) {
                $message = 'MP updated successfully!';
                $message_type = 'success';
            } else {
                $message = 'Error updating MP. Please try again.';
                $message_type = 'danger';
            }
        }
    } elseif ($action === 'delete') {
        $id = $_POST['id'] ?? 0;
        if ($id) {
            $query = "DELETE FROM mp_master WHERE id = ?";
            $stmt = $db->prepare($query);
            if ($stmt->execute([$id])) {
                $message = 'MP deleted successfully!';
                $message_type = 'success';
            } else {
                $message = 'Error deleting MP. Please try again.';
                $message_type = 'danger';
            }
        }
    }
}

// Get MPs list
$query = "SELECT * FROM mp_master ORDER BY created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$mps = $stmt->fetchAll();

// Get MP for editing
$edit_mp = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $query = "SELECT * FROM mp_master WHERE id = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$id]);
    $edit_mp = $stmt->fetch();
}

include 'includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1><i class="fas fa-users me-3"></i>MP Master Management</h1>
        <p>Manage Member of Parliament records and their status information.</p>
    </div>
</div>

<div class="container">
    <?php if ($message): ?>
        <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
            <i class="fas fa-<?php echo $message_type === 'success' ? 'check-circle' : 'exclamation-circle'; ?> me-2"></i>
            <?php echo htmlspecialchars($message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Mobile Tab Navigation -->
    <div class="mobile-tabs">
        <div class="mobile-tab-nav nav nav-tabs" role="tablist">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#form-tab" type="button">
                <i class="fas fa-<?php echo $edit_mp ? 'edit' : 'plus'; ?>"></i>
                <span><?php echo $edit_mp ? 'Edit' : 'Add'; ?></span>
            </button>
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#list-tab" type="button">
                <i class="fas fa-list"></i>
                <span>List</span>
            </button>
        </div>
    </div>

    <div class="row mobile-form">
        <div class="col-md-4 desktop-only">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-<?php echo $edit_mp ? 'edit' : 'plus'; ?> me-2"></i>
                        <?php echo $edit_mp ? 'Edit MP' : 'Add New MP'; ?>
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="<?php echo $edit_mp ? 'edit' : 'add'; ?>">
                        <?php if ($edit_mp): ?>
                            <input type="hidden" name="id" value="<?php echo $edit_mp['id']; ?>">
                        <?php endif; ?>
                        
                        <div class="mb-3">
                            <label for="mp_name" class="form-label">MP Name *</label>
                            <input type="text" class="form-control" id="mp_name" name="mp_name" 
                                   value="<?php echo htmlspecialchars($edit_mp['mp_name'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="constituency" class="form-label">Constituency *</label>
                            <input type="text" class="form-control" id="constituency" name="constituency" 
                                   value="<?php echo htmlspecialchars($edit_mp['constituency'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="party" class="form-label">Party</label>
                            <input type="text" class="form-control" id="party" name="party" 
                                   value="<?php echo htmlspecialchars($edit_mp['party'] ?? ''); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="state" class="form-label">State</label>
                            <input type="text" class="form-control" id="state" name="state" 
                                   value="<?php echo htmlspecialchars($edit_mp['state'] ?? ''); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="district" class="form-label">District</label>
                            <input type="text" class="form-control" id="district" name="district" 
                                   value="<?php echo htmlspecialchars($edit_mp['district'] ?? ''); ?>">
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="active" <?php echo ($edit_mp['status'] ?? '') === 'active' ? 'selected' : ''; ?>>Active</option>
                                    <option value="inactive" <?php echo ($edit_mp['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                    <option value="suspended" <?php echo ($edit_mp['status'] ?? '') === 'suspended' ? 'selected' : ''; ?>>Suspended</option>
                                    <option value="pending" <?php echo ($edit_mp['status'] ?? '') === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="election_status" class="form-label">Election Status</label>
                                <select class="form-select" id="election_status" name="election_status">
                                    <option value="contesting" <?php echo ($edit_mp['election_status'] ?? '') === 'contesting' ? 'selected' : ''; ?>>Contesting</option>
                                    <option value="elected" <?php echo ($edit_mp['election_status'] ?? '') === 'elected' ? 'selected' : ''; ?>>Elected</option>
                                    <option value="defeated" <?php echo ($edit_mp['election_status'] ?? '') === 'defeated' ? 'selected' : ''; ?>>Defeated</option>
                                    <option value="withdrawn" <?php echo ($edit_mp['election_status'] ?? '') === 'withdrawn' ? 'selected' : ''; ?>>Withdrawn</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="verification_status" class="form-label">Verification Status</label>
                                <select class="form-select" id="verification_status" name="verification_status">
                                    <option value="verified" <?php echo ($edit_mp['verification_status'] ?? '') === 'verified' ? 'selected' : ''; ?>>Verified</option>
                                    <option value="pending" <?php echo ($edit_mp['verification_status'] ?? '') === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="rejected" <?php echo ($edit_mp['verification_status'] ?? '') === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="approval_status" class="form-label">Approval Status</label>
                                <select class="form-select" id="approval_status" name="approval_status">
                                    <option value="approved" <?php echo ($edit_mp['approval_status'] ?? '') === 'approved' ? 'selected' : ''; ?>>Approved</option>
                                    <option value="pending" <?php echo ($edit_mp['approval_status'] ?? '') === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="rejected" <?php echo ($edit_mp['approval_status'] ?? '') === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-<?php echo $edit_mp ? 'save' : 'plus'; ?> me-2"></i>
                                <?php echo $edit_mp ? 'Update MP' : 'Add MP'; ?>
                            </button>
                            <?php if ($edit_mp): ?>
                                <a href="mp_master.php" class="btn btn-secondary">
                                    <i class="fas fa-times me-2"></i>Cancel
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Mobile Tab Content -->
        <div class="tab-content mobile-tabs">
            <!-- Form Tab -->
            <div class="tab-pane fade show active mobile-tab-content" id="form-tab">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">
                            <i class="fas fa-<?php echo $edit_mp ? 'edit' : 'plus'; ?> me-2"></i>
                            <?php echo $edit_mp ? 'Edit MP' : 'Add New MP'; ?>
                        </h6>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="action" value="<?php echo $edit_mp ? 'edit' : 'add'; ?>">
                            <?php if ($edit_mp): ?>
                                <input type="hidden" name="id" value="<?php echo $edit_mp['id']; ?>">
                            <?php endif; ?>
                            
                            <div class="mb-3">
                                <label for="mp_name" class="form-label">MP Name *</label>
                                <input type="text" class="form-control" id="mp_name" name="mp_name" 
                                       value="<?php echo htmlspecialchars($edit_mp['mp_name'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="constituency" class="form-label">Constituency *</label>
                                <input type="text" class="form-control" id="constituency" name="constituency" 
                                       value="<?php echo htmlspecialchars($edit_mp['constituency'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="party" class="form-label">Party</label>
                                <input type="text" class="form-control" id="party" name="party" 
                                       value="<?php echo htmlspecialchars($edit_mp['party'] ?? ''); ?>">
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="state" class="form-label">State</label>
                                    <input type="text" class="form-control" id="state" name="state" 
                                           value="<?php echo htmlspecialchars($edit_mp['state'] ?? ''); ?>">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="district" class="form-label">District</label>
                                    <input type="text" class="form-control" id="district" name="district" 
                                           value="<?php echo htmlspecialchars($edit_mp['district'] ?? ''); ?>">
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" name="status">
                                        <option value="active" <?php echo ($edit_mp['status'] ?? '') === 'active' ? 'selected' : ''; ?>>Active</option>
                                        <option value="inactive" <?php echo ($edit_mp['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                        <option value="suspended" <?php echo ($edit_mp['status'] ?? '') === 'suspended' ? 'selected' : ''; ?>>Suspended</option>
                                        <option value="pending" <?php echo ($edit_mp['status'] ?? '') === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    </select>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="election_status" class="form-label">Election Status</label>
                                    <select class="form-select" id="election_status" name="election_status">
                                        <option value="contesting" <?php echo ($edit_mp['election_status'] ?? '') === 'contesting' ? 'selected' : ''; ?>>Contesting</option>
                                        <option value="elected" <?php echo ($edit_mp['election_status'] ?? '') === 'elected' ? 'selected' : ''; ?>>Elected</option>
                                        <option value="defeated" <?php echo ($edit_mp['election_status'] ?? '') === 'defeated' ? 'selected' : ''; ?>>Defeated</option>
                                        <option value="withdrawn" <?php echo ($edit_mp['election_status'] ?? '') === 'withdrawn' ? 'selected' : ''; ?>>Withdrawn</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="verification_status" class="form-label">Verification Status</label>
                                    <select class="form-select" id="verification_status" name="verification_status">
                                        <option value="verified" <?php echo ($edit_mp['verification_status'] ?? '') === 'verified' ? 'selected' : ''; ?>>Verified</option>
                                        <option value="pending" <?php echo ($edit_mp['verification_status'] ?? '') === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="rejected" <?php echo ($edit_mp['verification_status'] ?? '') === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                    </select>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="approval_status" class="form-label">Approval Status</label>
                                    <select class="form-select" id="approval_status" name="approval_status">
                                        <option value="approved" <?php echo ($edit_mp['approval_status'] ?? '') === 'approved' ? 'selected' : ''; ?>>Approved</option>
                                        <option value="pending" <?php echo ($edit_mp['approval_status'] ?? '') === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="rejected" <?php echo ($edit_mp['approval_status'] ?? '') === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-<?php echo $edit_mp ? 'save' : 'plus'; ?> me-2"></i>
                                    <?php echo $edit_mp ? 'Update MP' : 'Add MP'; ?>
                                </button>
                                <?php if ($edit_mp): ?>
                                    <a href="mp_master.php" class="btn btn-secondary">
                                        <i class="fas fa-times me-2"></i>Cancel
                                    </a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- List Tab -->
            <div class="tab-pane fade mobile-tab-content" id="list-tab">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">
                            <i class="fas fa-list me-2"></i>MP Records
                        </h6>
                        <span class="badge bg-primary"><?php echo count($mps); ?> Total</span>
                    </div>
                <div class="card-body">
                    <?php if (empty($mps)): ?>
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-inbox fa-3x mb-3"></i>
                            <p>No MP records found. Add your first MP using the form on the left.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Constituency</th>
                                        <th>Party</th>
                                        <th>Status</th>
                                        <th>Election</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($mps as $mp): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($mp['mp_name']); ?></strong>
                                                <br><small class="text-muted"><?php echo htmlspecialchars($mp['state'] . ', ' . $mp['district']); ?></small>
                                            </td>
                                            <td><?php echo htmlspecialchars($mp['constituency']); ?></td>
                                            <td><?php echo htmlspecialchars($mp['party']); ?></td>
                                            <td>
                                                <span class="status-badge status-<?php echo $mp['status']; ?>">
                                                    <?php echo ucfirst($mp['status']); ?>
                                                </span>
                                                <br>
                                                <small class="text-muted">
                                                    V: <?php echo ucfirst($mp['verification_status']); ?> | 
                                                    A: <?php echo ucfirst($mp['approval_status']); ?>
                                                </small>
                                            </td>
                                            <td>
                                                <span class="status-badge election-<?php echo str_replace('_', '-', $mp['election_status']); ?>">
                                                    <?php echo ucfirst(str_replace('_', ' ', $mp['election_status'])); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="mp_master.php?edit=<?php echo $mp['id']; ?>" class="btn btn-outline-primary">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-outline-danger" 
                                                            onclick="deleteMP(<?php echo $mp['id']; ?>, '<?php echo htmlspecialchars($mp['mp_name']); ?>')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete MP: <strong id="deleteMPName"></strong>?</p>
                <p class="text-danger"><small>This action cannot be undone.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" id="deleteMPId">
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function deleteMP(id, name) {
    document.getElementById('deleteMPId').value = id;
    document.getElementById('deleteMPName').textContent = name;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>

<?php include 'includes/footer.php'; ?>
