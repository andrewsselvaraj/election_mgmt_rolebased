<?php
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
    echo "✓ Roles inserted successfully\n";
    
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
    echo "✓ Locations inserted successfully\n";
    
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
    echo "✓ Users inserted successfully\n";
    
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
    echo "✓ MP data inserted successfully\n";
    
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
    echo "✓ Role permissions inserted successfully\n";
    
    echo "\n🎉 Sample data setup completed successfully!\n";
    echo "You can now login with:\n";
    echo "Username: admin, Password: admin123\n";
    echo "Username: manager, Password: manager123\n";
    echo "Username: viewer, Password: viewer123\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
