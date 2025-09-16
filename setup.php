<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Sample Data - Election Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0">
                            <i class="fas fa-database me-2"></i>Setup Sample Data
                        </h3>
                    </div>
                    <div class="card-body">
                        <?php
                        if ($_POST && isset($_POST['setup'])) {
                            require_once 'config/database.php';
                            
                            $database = new Database();
                            $db = $database->getConnection();
                            
                            try {
                                // Insert sample roles
                                $roles = [
                                    ['Super Admin'],
                                    ['Admin'],
                                    ['Manager'],
                                    ['Data Entry'],
                                    ['Viewer']
                                ];
                                
                                $query = "INSERT IGNORE INTO roles (role_name) VALUES (?)";
                                $stmt = $db->prepare($query);
                                foreach ($roles as $role) {
                                    $stmt->execute($role);
                                }
                                echo '<div class="alert alert-success">✓ Roles inserted successfully</div>';
                                
                                // Insert sample locations
                                $locations = [
                                    ['MP', 'Maharashtra', null],
                                    ['MP', 'Delhi', null],
                                    ['MP', 'Karnataka', null],
                                    ['MLA', 'Mumbai North', 1],
                                    ['MLA', 'Mumbai South', 1],
                                    ['MLA', 'New Delhi', 2],
                                    ['BOOTH', 'Booth 001 - Mumbai North', 4],
                                    ['BOOTH', 'Booth 002 - Mumbai North', 4],
                                    ['BOOTH', 'Booth 001 - New Delhi', 6]
                                ];
                                
                                $query = "INSERT IGNORE INTO locations (location_type, location_name, parent_id) VALUES (?, ?, ?)";
                                $stmt = $db->prepare($query);
                                foreach ($locations as $location) {
                                    $stmt->execute($location);
                                }
                                echo '<div class="alert alert-success">✓ Locations inserted successfully</div>';
                                
                                // Insert sample users
                                $users = [
                                    ['admin', 'admin@election.com', password_hash('admin123', PASSWORD_DEFAULT), 1],
                                    ['manager', 'manager@election.com', password_hash('manager123', PASSWORD_DEFAULT), 1],
                                    ['viewer', 'viewer@election.com', password_hash('viewer123', PASSWORD_DEFAULT), 1]
                                ];
                                
                                $query = "INSERT IGNORE INTO users (username, email, password_hash, status) VALUES (?, ?, ?, ?)";
                                $stmt = $db->prepare($query);
                                foreach ($users as $user) {
                                    $stmt->execute($user);
                                }
                                echo '<div class="alert alert-success">✓ Users inserted successfully</div>';
                                
                                // Insert sample MP data
                                $mps = [
                                    ['Rajesh Kumar', 'Mumbai North', 'BJP', 'Maharashtra', 'Mumbai', 'active', 'elected', 'verified', 'approved'],
                                    ['Priya Sharma', 'Delhi South', 'Congress', 'Delhi', 'New Delhi', 'active', 'contesting', 'verified', 'pending'],
                                    ['Amit Patel', 'Bangalore Central', 'AAP', 'Karnataka', 'Bangalore', 'inactive', 'defeated', 'verified', 'approved'],
                                    ['Sunita Singh', 'Chennai East', 'DMK', 'Tamil Nadu', 'Chennai', 'pending', 'contesting', 'pending', 'pending'],
                                    ['Vikram Reddy', 'Hyderabad West', 'TRS', 'Telangana', 'Hyderabad', 'active', 'elected', 'verified', 'approved']
                                ];
                                
                                $query = "INSERT IGNORE INTO mp_master (mp_name, constituency, party, state, district, status, election_status, verification_status, approval_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                                $stmt = $db->prepare($query);
                                foreach ($mps as $mp) {
                                    $stmt->execute($mp);
                                }
                                echo '<div class="alert alert-success">✓ MP data inserted successfully</div>';
                                
                                // Insert role data access permissions
                                $permissions = [
                                    [1, 'MP_MASTER', 'READ,WRITE,DELETE,UPDATE'],
                                    [1, 'USERS', 'READ,WRITE,DELETE,UPDATE'],
                                    [1, 'ROLES', 'READ,WRITE,DELETE,UPDATE'],
                                    [1, 'LOCATIONS', 'READ,WRITE,DELETE,UPDATE'],
                                    [2, 'MP_MASTER', 'READ,WRITE,UPDATE'],
                                    [2, 'USERS', 'READ,WRITE'],
                                    [2, 'ROLES', 'READ'],
                                    [2, 'LOCATIONS', 'READ,WRITE'],
                                    [3, 'MP_MASTER', 'READ,WRITE'],
                                    [3, 'USERS', 'READ'],
                                    [3, 'ROLES', 'READ'],
                                    [3, 'LOCATIONS', 'READ'],
                                    [4, 'MP_MASTER', 'READ,WRITE'],
                                    [4, 'USERS', 'READ'],
                                    [4, 'ROLES', 'READ'],
                                    [4, 'LOCATIONS', 'READ'],
                                    [5, 'MP_MASTER', 'READ'],
                                    [5, 'USERS', 'READ'],
                                    [5, 'ROLES', 'READ'],
                                    [5, 'LOCATIONS', 'READ']
                                ];
                                
                                $query = "INSERT IGNORE INTO role_data_access (role_id, entity, permissions) VALUES (?, ?, ?)";
                                $stmt = $db->prepare($query);
                                foreach ($permissions as $permission) {
                                    $stmt->execute($permission);
                                }
                                echo '<div class="alert alert-success">✓ Role permissions inserted successfully</div>';
                                
                                echo '<div class="alert alert-info mt-3">
                                    <h5><i class="fas fa-check-circle me-2"></i>Setup Complete!</h5>
                                    <p>Sample data has been successfully inserted into the database.</p>
                                    <p><strong>Login Credentials:</strong></p>
                                    <ul>
                                        <li>Username: <code>admin</code>, Password: <code>admin123</code> (Super Admin)</li>
                                        <li>Username: <code>manager</code>, Password: <code>manager123</code> (Manager)</li>
                                        <li>Username: <code>viewer</code>, Password: <code>viewer123</code> (Viewer)</li>
                                    </ul>
                                    <a href="login.php" class="btn btn-primary">Go to Login</a>
                                </div>';
                                
                            } catch (Exception $e) {
                                echo '<div class="alert alert-danger">Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
                            }
                        } else {
                        ?>
                        <div class="text-center mb-4">
                            <i class="fas fa-database fa-4x text-primary mb-3"></i>
                            <h4>Setup Sample Data</h4>
                            <p class="text-muted">This will populate your database with sample data including users, roles, locations, and MP records.</p>
                        </div>
                        
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Warning:</strong> This will add sample data to your database. Make sure you want to proceed.
                        </div>
                        
                        <form method="POST">
                            <div class="d-grid">
                                <button type="submit" name="setup" class="btn btn-primary btn-lg">
                                    <i class="fas fa-play me-2"></i>Setup Sample Data
                                </button>
                            </div>
                        </form>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
