<?php
// inc/setup_admin.php
// CLI-only one-time script to create the initial administrator account.
// Usage: docker compose exec -e ADMIN_PASSWORD="YourStrongPassword123!" web php /var/www/html/inc/setup_admin.php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Forbidden: This setup script can only be executed from the command line.');
}

require_once __DIR__ . '/db.php';
$db = db_connect();

$username  = trim((string)(getenv('ADMIN_USERNAME') ?: 'admin'));
$password  = (string)(getenv('ADMIN_PASSWORD') ?: '');
$full_name = trim((string)(getenv('ADMIN_FULL_NAME') ?: 'System Administrator'));
$email     = trim((string)(getenv('ADMIN_EMAIL') ?: 'admin@barangay.local'));
$phone     = trim((string)(getenv('ADMIN_PHONE') ?: '09171234567'));

if ($username === '') {
    fwrite(STDERR, "Error: ADMIN_USERNAME cannot be empty.\n");
    exit(1);
}

if (strlen($password) < 12) {
    fwrite(STDERR, "Error: Set ADMIN_PASSWORD environment variable (minimum 12 characters).\n");
    exit(1);
}

// Prevent repeated initialization if any admin account or the target username already exists
$checkStmt = $db->prepare("SELECT user_id FROM users WHERE role = 'admin' OR username = ? LIMIT 1");
$checkStmt->bind_param('s', $username);
$checkStmt->execute();
$checkStmt->store_result();

if ($checkStmt->num_rows > 0) {
    fwrite(STDOUT, "An administrator account already exists. Initialization skipped.\n");
    exit(0);
}
$checkStmt->close();

$hash = password_hash($password, PASSWORD_DEFAULT);
$role = 'admin';

$stmt = $db->prepare("INSERT INTO users (username, password_hash, full_name, role, contact_number, email) VALUES (?,?,?,?,?,?)");
$stmt->bind_param('ssssss', $username, $hash, $full_name, $role, $phone, $email);

if ($stmt->execute()) {
    fwrite(STDOUT, "Administrator account '{$username}' created successfully.\n");
    exit(0);
}

error_log('setup_admin failed: ' . $stmt->error);
fwrite(STDERR, "Error: Failed to create administrator account.\n");
exit(1);
