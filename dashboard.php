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

// Get statistics
$stats = [];

// Total MPs
$query = "SELECT COUNT(*) as total FROM mp_master";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['total_mps'] = $stmt->fetch()['total'];

// Active MPs
$query = "SELECT COUNT(*) as total FROM mp_master WHERE status = 'active'";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['active_mps'] = $stmt->fetch()['total'];

// Elected MPs
$query = "SELECT COUNT(*) as total FROM mp_master WHERE election_status = 'elected'";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['elected_mps'] = $stmt->fetch()['total'];

// Total Users
$query = "SELECT COUNT(*) as total FROM users WHERE status = 1";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['total_users'] = $stmt->fetch()['total'];

// Recent MPs
$query = "SELECT mp_name, constituency, party, status, election_status, created_at 
          FROM mp_master 
          ORDER BY created_at DESC 
          LIMIT 5";
$stmt = $db->prepare($query);
$stmt->execute();
$recent_mps = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1><i class="fas fa-tachometer-alt me-3"></i>Dashboard</h1>
        <p>Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>! Here's an overview of your election management system.</p>
    </div>
</div>

<div class="container">
    <!-- Mobile Tab Navigation -->
    <div class="mobile-tabs">
        <div class="mobile-tab-nav nav nav-tabs" role="tablist">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#overview-tab" type="button">
                <i class="fas fa-chart-pie"></i>
                <span>Overview</span>
            </button>
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#recent-tab" type="button">
                <i class="fas fa-clock"></i>
                <span>Recent</span>
            </button>
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#actions-tab" type="button">
                <i class="fas fa-bolt"></i>
                <span>Actions</span>
            </button>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4 desktop-only">
        <div class="col-md-3 mb-3">
            <div class="card dashboard-card">
                <div class="card-body text-center">
                    <i class="fas fa-users fa-3x mb-3"></i>
                    <h3><?php echo $stats['total_mps']; ?></h3>
                    <p>Total MPs</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card dashboard-card">
                <div class="card-body text-center">
                    <i class="fas fa-user-check fa-3x mb-3"></i>
                    <h3><?php echo $stats['active_mps']; ?></h3>
                    <p>Active MPs</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card dashboard-card">
                <div class="card-body text-center">
                    <i class="fas fa-crown fa-3x mb-3"></i>
                    <h3><?php echo $stats['elected_mps']; ?></h3>
                    <p>Elected MPs</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card dashboard-card">
                <div class="card-body text-center">
                    <i class="fas fa-user-friends fa-3x mb-3"></i>
                    <h3><?php echo $stats['total_users']; ?></h3>
                    <p>System Users</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Tab Content -->
    <div class="tab-content mobile-tabs">
        <!-- Overview Tab -->
        <div class="tab-pane fade show active mobile-tab-content" id="overview-tab">
            <div class="row">
                <div class="col-6 mb-3">
                    <div class="card dashboard-card">
                        <div class="card-body text-center">
                            <i class="fas fa-users fa-2x mb-2"></i>
                            <h4><?php echo $stats['total_mps']; ?></h4>
                            <p class="mb-0">Total MPs</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 mb-3">
                    <div class="card dashboard-card">
                        <div class="card-body text-center">
                            <i class="fas fa-user-check fa-2x mb-2"></i>
                            <h4><?php echo $stats['active_mps']; ?></h4>
                            <p class="mb-0">Active MPs</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 mb-3">
                    <div class="card dashboard-card">
                        <div class="card-body text-center">
                            <i class="fas fa-crown fa-2x mb-2"></i>
                            <h4><?php echo $stats['elected_mps']; ?></h4>
                            <p class="mb-0">Elected MPs</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 mb-3">
                    <div class="card dashboard-card">
                        <div class="card-body text-center">
                            <i class="fas fa-user-friends fa-2x mb-2"></i>
                            <h4><?php echo $stats['total_users']; ?></h4>
                            <p class="mb-0">System Users</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Tab -->
        <div class="tab-pane fade mobile-tab-content" id="recent-tab">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-clock me-2"></i>Recent MP Additions
                    </h6>
                </div>
                <div class="card-body">
                    <?php if (empty($recent_mps)): ?>
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-inbox fa-2x mb-3"></i>
                            <p>No MPs found. <a href="mp_master.php">Add your first MP</a></p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive mobile-table">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Constituency</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_mps as $mp): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($mp['mp_name']); ?></strong>
                                                <br><small class="text-muted"><?php echo htmlspecialchars($mp['party']); ?></small>
                                            </td>
                                            <td><?php echo htmlspecialchars($mp['constituency']); ?></td>
                                            <td>
                                                <span class="status-badge status-<?php echo $mp['status']; ?>">
                                                    <?php echo ucfirst($mp['status']); ?>
                                                </span>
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

        <!-- Actions Tab -->
        <div class="tab-pane fade mobile-tab-content" id="actions-tab">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-bolt me-2"></i>Quick Actions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="mp_master.php?action=add" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Add New MP
                        </a>
                        <a href="users.php?action=add" class="btn btn-success">
                            <i class="fas fa-user-plus me-2"></i>Add New User
                        </a>
                        <a href="locations.php?action=add" class="btn btn-info">
                            <i class="fas fa-map-marker-plus me-2"></i>Add Location
                        </a>
                        <a href="roles.php?action=add" class="btn btn-warning">
                            <i class="fas fa-user-tag me-2"></i>Add New Role
                        </a>
                    </div>
                </div>
            </div>

            <!-- System Status -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>System Status
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>Database Connection</span>
                        <span class="badge bg-success">Online</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>System Status</span>
                        <span class="badge bg-success">Active</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Last Updated</span>
                        <small class="text-muted"><?php echo date('M j, Y H:i'); ?></small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent MPs -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-clock me-2"></i>Recent MP Additions
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (empty($recent_mps)): ?>
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-inbox fa-3x mb-3"></i>
                            <p>No MPs found. <a href="mp_master.php">Add your first MP</a></p>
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
                                        <th>Election Status</th>
                                        <th>Added</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_mps as $mp): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($mp['mp_name']); ?></td>
                                            <td><?php echo htmlspecialchars($mp['constituency']); ?></td>
                                            <td><?php echo htmlspecialchars($mp['party']); ?></td>
                                            <td>
                                                <span class="status-badge status-<?php echo $mp['status']; ?>">
                                                    <?php echo ucfirst($mp['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="status-badge election-<?php echo str_replace('_', '-', $mp['election_status']); ?>">
                                                    <?php echo ucfirst(str_replace('_', ' ', $mp['election_status'])); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('M j, Y', strtotime($mp['created_at'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-bolt me-2"></i>Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="mp_master.php?action=add" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Add New MP
                        </a>
                        <a href="users.php?action=add" class="btn btn-success">
                            <i class="fas fa-user-plus me-2"></i>Add New User
                        </a>
                        <a href="locations.php?action=add" class="btn btn-info">
                            <i class="fas fa-map-marker-plus me-2"></i>Add Location
                        </a>
                        <a href="roles.php?action=add" class="btn btn-warning">
                            <i class="fas fa-user-tag me-2"></i>Add New Role
                        </a>
                    </div>
                </div>
            </div>

            <!-- System Status -->
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>System Status
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>Database Connection</span>
                        <span class="badge bg-success">Online</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>System Status</span>
                        <span class="badge bg-success">Active</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Last Updated</span>
                        <small class="text-muted"><?php echo date('M j, Y H:i'); ?></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
