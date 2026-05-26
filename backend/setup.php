<?php
/**
 * Database Setup Script
 * Run this script once to create all necessary tables
 * Access via: http://localhost/projet-web/backend/setup.php
 */

session_start();
require_once __DIR__ . '/config/db.php';

// Create tables
$tables = [
    // Users table
    "CREATE TABLE IF NOT EXISTS users (
        id INT PRIMARY KEY AUTO_INCREMENT,
        username VARCHAR(100) NOT NULL UNIQUE,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role VARCHAR(20) DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    
    // Contact messages table
    "CREATE TABLE IF NOT EXISTS contacts (
        id INT PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        subject VARCHAR(255) NOT NULL,
        message LONGTEXT NOT NULL,
        status VARCHAR(20) DEFAULT 'new',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    
    // Menu items table
    "CREATE TABLE IF NOT EXISTS menu_items (
        id INT PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(100) NOT NULL,
        description TEXT,
        price DECIMAL(10, 2) NOT NULL,
        category VARCHAR(50) NOT NULL,
        image_url VARCHAR(255),
        available TINYINT DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )"
];

$setup_complete = false;
$messages = [];

// Execute table creation
foreach ($tables as $sql) {
    if (!$conn->query($sql)) {
        $messages[] = "Error creating table: " . $conn->error;
    }
}

// Create default admin user if it doesn't exist
$default_email = 'admin@cafe-lumiere.local';
$check_query = "SELECT id FROM users WHERE email = '$default_email'";
$result = $conn->query($check_query);

if ($result->num_rows === 0) {
    $admin_username = 'admin';
    $admin_password = password_hash('admin123', PASSWORD_BCRYPT);
    
    $insert_query = "INSERT INTO users (username, email, password, role) 
                    VALUES ('$admin_username', '$default_email', '$admin_password', 'admin')";
    
    if ($conn->query($insert_query)) {
        $messages[] = "Default admin user created (Email: admin@cafe-lumiere.local, Password: admin123)";
    }
}

// Add sample menu items if table is empty
$menu_check = "SELECT COUNT(*) as count FROM menu_items";
$result = $conn->query($menu_check);
$row = $result->fetch_assoc();

if ($row['count'] == 0) {
    $sample_items = [
        "('Espresso', 'Café court intense', 2.50, 'Boissons', '', 1)",
        "('Cappuccino', 'Café avec mousse de lait', 3.50, 'Boissons', '', 1)",
        "('Croissant', 'Croissant beurre frais', 2.00, 'Pâtisseries', '', 1)",
        "('Pain au chocolat', 'Pain au chocolat chaud', 2.50, 'Pâtisseries', '', 1)",
        "('Sandwich Jambon-Fromage', 'Pain complet avec jambon et fromage', 4.50, 'Sandwichs', '', 1)",
        "('Cookies', 'Cookies aux pépites de chocolat', 1.50, 'Snacks', '', 1)"
    ];
    
    $insert_menu = "INSERT INTO menu_items (name, description, price, category, image_url, available) VALUES " 
                 . implode(',', $sample_items);
    
    if ($conn->query($insert_menu)) {
        $messages[] = "Sample menu items added";
    }
}

$setup_complete = true;
$messages[] = "Setup completed successfully!";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Setup - Café Lumière</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .setup-container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 600px;
        }
        .setup-container h1 {
            color: #2c3e50;
            margin-bottom: 30px;
        }
        .message {
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
        }
        .message.success {
            background-color: #d4edda;
            color: #155724;
        }
        .message.error {
            background-color: #f8d7da;
            color: #721c24;
        }
        .setup-note {
            background-color: #e7f3ff;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            color: #004085;
        }
    </style>
</head>
<body>
    <div class="setup-container">
        <h1>☕ Café Lumière - Database Setup</h1>
        
        <?php if ($setup_complete): ?>
            <div class="alert alert-success">
                <strong>Setup Complete!</strong>
            </div>
        <?php endif; ?>

        <div>
            <?php foreach ($messages as $msg): ?>
                <div class="message success">✓ <?php echo htmlspecialchars($msg); ?></div>
            <?php endforeach; ?>
        </div>

        <div class="setup-note">
            <strong>Default Admin Account:</strong><br>
            Email: admin@cafe-lumiere.local<br>
            Password: admin123<br><br>
            <strong>⚠️ Important:</strong> Change the default password after first login!
        </div>

        <div style="margin-top: 30px; text-align: center;">
            <a href="admin/login.php" class="btn btn-primary btn-lg">Go to Admin Login</a>
        </div>
    </div>
</body>
</html>
