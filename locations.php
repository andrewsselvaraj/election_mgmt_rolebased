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
        $location_type = $_POST['location_type'] ?? '';
        $location_name = $_POST['location_name'] ?? '';
        $parent_id = $_POST['parent_id'] ?? null;
        
        if ($location_type && $location_name) {
            $query = "INSERT INTO locations (location_type, location_name, parent_id) VALUES (?, ?, ?)";
            $stmt = $db->prepare($query);
            if ($stmt->execute([$location_type, $location_name, $parent_id ?: null])) {
                $message = 'Location added successfully!';
                $message_type = 'success';
            } else {
                $message = 'Error adding location. Please try again.';
                $message_type = 'danger';
            }
        } else {
            $message = 'Please fill in all required fields.';
            $message_type = 'warning';
        }
    } elseif ($action === 'edit') {
        $id = $_POST['id'] ?? 0;
        $location_type = $_POST['location_type'] ?? '';
        $location_name = $_POST['location_name'] ?? '';
        $parent_id = $_POST['parent_id'] ?? null;
        
        if ($id && $location_type && $location_name) {
            $query = "UPDATE locations SET location_type=?, location_name=?, parent_id=? WHERE location_id=?";
            $stmt = $db->prepare($query);
            if ($stmt->execute([$location_type, $location_name, $parent_id ?: null, $id])) {
                $message = 'Location updated successfully!';
                $message_type = 'success';
            } else {
                $message = 'Error updating location. Please try again.';
                $message_type = 'danger';
            }
        }
    } elseif ($action === 'delete') {
        $id = $_POST['id'] ?? 0;
        if ($id) {
            // Check if location has children
            $query = "SELECT COUNT(*) as count FROM locations WHERE parent_id = ?";
            $stmt = $db->prepare($query);
            $stmt->execute([$id]);
            $children = $stmt->fetch();
            
            if ($children['count'] > 0) {
                $message = 'Cannot delete location. It has child locations.';
                $message_type = 'warning';
            } else {
                $query = "DELETE FROM locations WHERE location_id = ?";
                $stmt = $db->prepare($query);
                if ($stmt->execute([$id])) {
                    $message = 'Location deleted successfully!';
                    $message_type = 'success';
                } else {
                    $message = 'Error deleting location. Please try again.';
                    $message_type = 'danger';
                }
            }
        }
    }
}

// Get locations list with hierarchy
$query = "SELECT l.*, p.location_name as parent_name 
          FROM locations l 
          LEFT JOIN locations p ON l.parent_id = p.location_id 
          ORDER BY l.location_type, l.location_name";
$stmt = $db->prepare($query);
$stmt->execute();
$locations = $stmt->fetchAll();

// Get parent locations for dropdown
$query = "SELECT location_id, location_name, location_type FROM locations ORDER BY location_type, location_name";
$stmt = $db->prepare($query);
$stmt->execute();
$parent_locations = $stmt->fetchAll();

// Get location for editing
$edit_location = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $query = "SELECT * FROM locations WHERE location_id = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$id]);
    $edit_location = $stmt->fetch();
}

include 'includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1><i class="fas fa-map-marker-alt me-3"></i>Location Management</h1>
        <p>Manage hierarchical locations (MP, MLA, BOOTH) for the election system.</p>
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
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#location-form-tab" type="button">
                <i class="fas fa-<?php echo $edit_location ? 'edit' : 'plus'; ?>"></i>
                <span><?php echo $edit_location ? 'Edit' : 'Add'; ?></span>
            </button>
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#location-list-tab" type="button">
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
                        <i class="fas fa-<?php echo $edit_location ? 'edit' : 'plus'; ?> me-2"></i>
                        <?php echo $edit_location ? 'Edit Location' : 'Add New Location'; ?>
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="<?php echo $edit_location ? 'edit' : 'add'; ?>">
                        <?php if ($edit_location): ?>
                            <input type="hidden" name="id" value="<?php echo $edit_location['location_id']; ?>">
                        <?php endif; ?>
                        
                        <div class="mb-3">
                            <label for="location_type" class="form-label">Location Type *</label>
                            <select class="form-select" id="location_type" name="location_type" required>
                                <option value="">Select Type</option>
                                <option value="MP" <?php echo ($edit_location['location_type'] ?? '') === 'MP' ? 'selected' : ''; ?>>MP (Member of Parliament)</option>
                                <option value="MLA" <?php echo ($edit_location['location_type'] ?? '') === 'MLA' ? 'selected' : ''; ?>>MLA (Member of Legislative Assembly)</option>
                                <option value="BOOTH" <?php echo ($edit_location['location_type'] ?? '') === 'BOOTH' ? 'selected' : ''; ?>>BOOTH (Polling Booth)</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="location_name" class="form-label">Location Name *</label>
                            <input type="text" class="form-control" id="location_name" name="location_name" 
                                   value="<?php echo htmlspecialchars($edit_location['location_name'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="parent_id" class="form-label">Parent Location</label>
                            <select class="form-select" id="parent_id" name="parent_id">
                                <option value="">No Parent (Top Level)</option>
                                <?php foreach ($parent_locations as $parent): ?>
                                    <?php if (!$edit_location || $parent['location_id'] != $edit_location['location_id']): ?>
                                        <option value="<?php echo $parent['location_id']; ?>" 
                                                <?php echo ($edit_location['parent_id'] ?? '') == $parent['location_id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($parent['location_name'] . ' (' . $parent['location_type'] . ')'); ?>
                                        </option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">Select a parent location to create hierarchy</div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-<?php echo $edit_location ? 'save' : 'plus'; ?> me-2"></i>
                                <?php echo $edit_location ? 'Update Location' : 'Add Location'; ?>
                            </button>
                            <?php if ($edit_location): ?>
                                <a href="locations.php" class="btn btn-secondary">
                                    <i class="fas fa-times me-2"></i>Cancel
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Hierarchy Info -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Hierarchy Structure
                    </h6>
                </div>
                <div class="card-body">
                    <div class="small">
                        <div class="mb-2">
                            <strong>MP</strong> - Member of Parliament (Top Level)
                        </div>
                        <div class="mb-2">
                            <strong>MLA</strong> - Member of Legislative Assembly (Can be under MP)
                        </div>
                        <div class="mb-2">
                            <strong>BOOTH</strong> - Polling Booth (Can be under MP or MLA)
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i>Location Hierarchy
                    </h5>
                    <span class="badge bg-primary"><?php echo count($locations); ?> Total</span>
                </div>
                <div class="card-body">
                    <?php if (empty($locations)): ?>
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-inbox fa-3x mb-3"></i>
                            <p>No locations found. Add your first location using the form on the left.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Type</th>
                                        <th>Name</th>
                                        <th>Parent</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($locations as $location): ?>
                                        <tr>
                                            <td>
                                                <span class="badge bg-<?php echo $location['location_type'] === 'MP' ? 'primary' : ($location['location_type'] === 'MLA' ? 'success' : 'info'); ?>">
                                                    <?php echo $location['location_type']; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($location['location_name']); ?></strong>
                                            </td>
                                            <td>
                                                <?php if ($location['parent_name']): ?>
                                                    <span class="text-muted">
                                                        <?php echo htmlspecialchars($location['parent_name']); ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="text-muted">Top Level</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="locations.php?edit=<?php echo $location['location_id']; ?>" class="btn btn-outline-primary">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-outline-danger" 
                                                            onclick="deleteLocation(<?php echo $location['location_id']; ?>, '<?php echo htmlspecialchars($location['location_name']); ?>')">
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
                <p>Are you sure you want to delete location: <strong id="deleteLocationName"></strong>?</p>
                <p class="text-danger"><small>This action cannot be undone.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" id="deleteLocationId">
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function deleteLocation(id, name) {
    document.getElementById('deleteLocationId').value = id;
    document.getElementById('deleteLocationName').textContent = name;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>

<?php include 'includes/footer.php'; ?>
