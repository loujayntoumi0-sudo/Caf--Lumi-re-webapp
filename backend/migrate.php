<?php
/**
 * Database Migration Script
 * Adds the email column to users table if it doesn't exist
 */

require_once __DIR__ . '/config/db.php';

$messages = [];
$success = false;

try {
    // Check if email column exists
    $result = $conn->query("SHOW COLUMNS FROM users LIKE 'email'");
    
    if ($result->num_rows === 0) {
        // Column doesn't exist, add it
        $conn->query("ALTER TABLE users ADD COLUMN email VARCHAR(100) NOT NULL UNIQUE AFTER username");
        $messages[] = "✓ Email column added to users table";
        
        // Update existing users with default email addresses
        $conn->query("UPDATE users SET email = CONCAT(username, '@cafe-lumiere.local') WHERE email = '' OR email IS NULL");
        $messages[] = "✓ Updated existing users with default email addresses";
        
        // Ensure admin user has the correct email
        $conn->query("UPDATE users SET email = 'admin@cafe-lumiere.local' WHERE username = 'admin'");
        $messages[] = "✓ Admin user email set to admin@cafe-lumiere.local";
        
        $success = true;
        $messages[] = "Migration completed successfully!";
    } else {
        $messages[] = "Email column already exists";
        $success = true;
    }
} catch (Exception $e) {
    $messages[] = "Error: " . $e->getMessage();
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Database Migration</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 20px; border-radius: 5px; }
        .success { color: green; }
        .error { color: red; }
        .info { color: #333; margin: 10px 0; padding: 10px; background: #f0f0f0; border-left: 3px solid #0066cc; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Database Migration</h1>
        <?php foreach ($messages as $msg): ?>
            <div class="info <?php echo $success ? 'success' : 'error'; ?>">
                <?php echo htmlspecialchars($msg); ?>
            </div>
        <?php endforeach; ?>
        
        <?php if ($success): ?>
            <p style="margin-top: 20px;">
                <strong>Migration Status:</strong> ✓ Complete<br>
                You can now <a href="admin/login.php">login</a> with:<br>
                Email: <strong>admin@cafe-lumiere.local</strong><br>
                Password: <strong>admin123</strong>
            </p>
        <?php endif; ?>
    </div>
</body>
</html>
