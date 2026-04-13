<?php
require_once 'config/db.php';

try {
    $db = new PDO("mysql:host=" . DB_HOST . ";charset=utf8mb4", DB_USER, DB_PASS);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database
    $db->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME);
    $db->exec("USE " . DB_NAME);
    
    // Read schema.sql
    $sql = file_get_contents('schema.sql');
    $db->exec($sql);
    
    echo "<h1>Database Setup Successful</h1>";
    echo "<p>Table 'users', 'leads', 'projects', 'commissions', and 'activities' created.</p>";
    
    // Add admin and demo team members
    $admin_pass = password_hash('admin123', PASSWORD_DEFAULT);
    $member_pass = password_hash('password123', PASSWORD_DEFAULT);
    
    $db->prepare("INSERT INTO users (name, email, phone, password, role) VALUES 
        ('Admin User', 'admin@isoftro.com', '9800000000', ?, 'admin'),
        ('Marcus Thorne', 'marcus@isoftro.com', '9811111111', ?, 'member'),
        ('Elena Vance', 'elena@isoftro.com', '9822222222', ?, 'member'),
        ('David Chen', 'david@isoftro.com', '9833333333', ?, 'member')
        ON DUPLICATE KEY UPDATE password = VALUES(password)
    ")->execute([$admin_pass, $member_pass, $member_pass, $member_pass]);

    // Add some demo leads
    $db->prepare("INSERT IGNORE INTO leads (name, phone, business_type, location, problem_note, source, added_by, status) VALUES 
        ('Everest Tech Solutions', '014444444', 'IT Services', 'Kathmandu', 'Need modern ERP solution.', 'admin', 1, 'closed'),
        ('Annapurna Hotel', '015555555', 'Hospitality', 'Pokhara', 'Weak digital presence.', 'member', 2, 'approved'),
        ('Pokhara Fitness Club', '016666666', 'Gym', 'Lakeside', 'Manual attendance.', 'member', 3, 'pending')
    ")->execute();

    // Add a demo project for revenue
    $db->exec("INSERT IGNORE INTO projects (lead_id, project_name, value, closed_by) VALUES (1, 'ERP Deployment', 1250000, 1)");

    echo "<p>Demo data injected.</p>";
    echo "<a href='login.php'>Go to Login</a> (Admin: admin@isoftro.com / admin123)";
    
} catch (PDOException $e) {
    die("Setup failed: " . $e->getMessage());
}
?>
