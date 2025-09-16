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
        $role_name = $_POST['role_name'] ?? '';
        
        if ($role_name) {
            $query = "INSERT INTO roles (role_name) VALUES (?)";
            $stmt = $db->prepare($query);
            if ($stmt->execute([$role_name])) {
                $message = 'Role added successfully!';
                $message_type = 'success';
            } else {
                $message = 'Error adding role. Role name may already exist.';
                $message_type = 'danger';
            }
        } else {
            $message = 'Please enter a role name.';
            $message_type = 'warning';
        }
    } elseif ($action === 'edit') {
        $id = $_POST['id'] ?? 0;
        $role_name = $_POST['role_name'] ?? '';
        
        if ($id && $role_name) {
            $query = "UPDATE roles SET role_name=? WHERE role_id=?";
            $stmt = $db->prepare($query);
            if ($stmt->execute([$role_name, $id])) {
                $message = 'Role updated successfully!';
                $message_type = 'success';
            } else {
                $message = 'Error updating role. Role name may already exist.';
                $message_type = 'danger';
            }
        }
    } elseif ($action === 'delete') {
        $id = $_POST['id'] ?? 0;
        if ($id) {
            // Check if role is being used
            $query = "SELECT COUNT(*) as count FROM user_roles WHERE role_id = ?";
            $stmt = $db->prepare($query);
            $stmt->execute([$id]);
            $usage = $stmt->fetch();
            
            if ($usage['count'] > 0) {
                $message = 'Cannot delete role. It is currently assigned to users.';
                $message_type = 'warning';
            } else {
                $query = "DELETE FROM roles WHERE role_id = ?";
                $stmt = $db->prepare($query);
                if ($stmt->execute([$id])) {
                    $message = 'Role deleted successfully!';
                    $message_type = 'success';
                } else {
                    $message = 'Error deleting role. Please try again.';
                    $message_type = 'danger';
                }
            }
        }
    }
}

// Get roles list
$query = "SELECT r.*, COUNT(ur.user_id) as user_count 
          FROM roles r 
          LEFT JOIN user_roles ur ON r.role_id = ur.role_id 
          GROUP BY r.role_id 
          ORDER BY r.role_name";
$stmt = $db->prepare($query);
$stmt->execute();
$roles = $stmt->fetchAll();

// Get role for editing
$edit_role = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $query = "SELECT * FROM roles WHERE role_id = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$id]);
    $edit_role = $stmt->fetch();
}

include 'includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1><i class="fas fa-user-tag me-3"></i>Role Management</h1>
        <p>Manage system roles and their permissions.</p>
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
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#role-form-tab" type="button">
                <i class="fas fa-<?php echo $edit_role ? 'edit' : 'plus'; ?>"></i>
                <span><?php echo $edit_role ? 'Edit' : 'Add'; ?></span>
            </button>
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#role-list-tab" type="button">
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
                        <i class="fas fa-<?php echo $edit_role ? 'edit' : 'plus'; ?> me-2"></i>
                        <?php echo $edit_role ? 'Edit Role' : 'Add New Role'; ?>
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="<?php echo $edit_role ? 'edit' : 'add'; ?>">
                        <?php if ($edit_role): ?>
                            <input type="hidden" name="id" value="<?php echo $edit_role['role_id']; ?>">
                        <?php endif; ?>
                        
                        <div class="mb-3">
                            <label for="role_name" class="form-label">Role Name *</label>
                            <input type="text" class="form-control" id="role_name" name="role_name" 
                                   value="<?php echo htmlspecialchars($edit_role['role_name'] ?? ''); ?>" required>
                            <div class="form-text">Enter a descriptive role name (e.g., Admin, Manager, Viewer)</div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-<?php echo $edit_role ? 'save' : 'plus'; ?> me-2"></i>
                                <?php echo $edit_role ? 'Update Role' : 'Add Role'; ?>
                            </button>
                            <?php if ($edit_role): ?>
                                <a href="roles.php" class="btn btn-secondary">
                                    <i class="fas fa-times me-2"></i>Cancel
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Quick Role Suggestions -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-lightbulb me-2"></i>Common Roles
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="setRoleName('Super Admin')">
                            Super Admin
                        </button>
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="setRoleName('Admin')">
                            Admin
                        </button>
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="setRoleName('Manager')">
                            Manager
                        </button>
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="setRoleName('Viewer')">
                            Viewer
                        </button>
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="setRoleName('Data Entry')">
                            Data Entry
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i>System Roles
                    </h5>
                    <span class="badge bg-primary"><?php echo count($roles); ?> Total</span>
                </div>
                <div class="card-body">
                    <?php if (empty($roles)): ?>
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-inbox fa-3x mb-3"></i>
                            <p>No roles found. Add your first role using the form on the left.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Role Name</th>
                                        <th>Users Assigned</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($roles as $role): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($role['role_name']); ?></strong>
                                            </td>
                                            <td>
                                                <span class="badge bg-info"><?php echo $role['user_count']; ?> users</span>
                                            </td>
                                            <td><?php echo date('M j, Y', strtotime($role['created_at'] ?? 'now')); ?></td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="roles.php?edit=<?php echo $role['role_id']; ?>" class="btn btn-outline-primary">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <?php if ($role['user_count'] == 0): ?>
                                                        <button type="button" class="btn btn-outline-danger" 
                                                                onclick="deleteRole(<?php echo $role['role_id']; ?>, '<?php echo htmlspecialchars($role['role_name']); ?>')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    <?php else: ?>
                                                        <button type="button" class="btn btn-outline-secondary" disabled 
                                                                title="Cannot delete - role is assigned to users">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    <?php endif; ?>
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
                <p>Are you sure you want to delete role: <strong id="deleteRoleName"></strong>?</p>
                <p class="text-danger"><small>This action cannot be undone.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" id="deleteRoleId">
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function deleteRole(id, name) {
    document.getElementById('deleteRoleId').value = id;
    document.getElementById('deleteRoleName').textContent = name;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

function setRoleName(name) {
    document.getElementById('role_name').value = name;
}
</script>

<?php include 'includes/footer.php'; ?>
