<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'cafe_lumiere');
define('DB_PORT', 3306);

// Always report mysqli errors as exceptions first
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Connect to MySQL server first, then create the database if it doesn't exist.
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, '', DB_PORT);
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Database server connection failed: ' . $conn->connect_error]));
}
$conn->set_charset('utf8mb4');

try {
    $conn->select_db(DB_NAME);
} catch (mysqli_sql_exception $e) {
    if (!$conn->query("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
        die(json_encode(['success' => false, 'message' => 'Unable to create database: ' . $conn->error]));
    }

    if (!$conn->select_db(DB_NAME)) {
        die(json_encode(['success' => false, 'message' => 'Unable to select database: ' . $conn->error]));
    }
}

function ensureUsersSchema($conn) {
    $default_email = 'admin@cafe-lumiere.local';
    $default_password = password_hash('admin123', PASSWORD_BCRYPT);

    $tableCheck = $conn->query("SHOW TABLES LIKE 'users'");
    if (!$tableCheck || $tableCheck->num_rows === 0) {
        $conn->query("CREATE TABLE IF NOT EXISTS users (
            id INT PRIMARY KEY AUTO_INCREMENT,
            username VARCHAR(100) NOT NULL UNIQUE,
            email VARCHAR(100) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            role VARCHAR(20) DEFAULT 'user',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }

    $emailCheck = $conn->query("SHOW COLUMNS FROM users LIKE 'email'");
    if ($emailCheck && $emailCheck->num_rows === 0) {
        $conn->query("ALTER TABLE users ADD COLUMN email VARCHAR(100) NULL AFTER username");
        $conn->query("UPDATE users SET email = CONCAT(username, '@cafe-lumiere.local') WHERE email IS NULL OR email = ''");
        $conn->query("UPDATE users SET email = 'admin@cafe-lumiere.local' WHERE username = 'admin'");
        $conn->query("ALTER TABLE users MODIFY COLUMN email VARCHAR(100) NOT NULL");
        $indexCheck = $conn->query("SHOW INDEX FROM users WHERE Column_name = 'email' AND Non_unique = 0");
        if ($indexCheck && $indexCheck->num_rows === 0) {
            $conn->query("ALTER TABLE users ADD UNIQUE KEY email_unique (email)");
        }
    }

    $roleCheck = $conn->query("SHOW COLUMNS FROM users LIKE 'role'");
    if ($roleCheck && $roleCheck->num_rows === 0) {
        $conn->query("ALTER TABLE users ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user' AFTER password");
        $conn->query("UPDATE users SET role = 'admin' WHERE username = 'admin'");
    }

    $adminCheck = $conn->query("SELECT id FROM users WHERE username = 'admin' OR email = '$default_email' LIMIT 1");
    if ($adminCheck && $adminCheck->num_rows === 0) {
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'admin')");
        if ($stmt) {
            $username = 'admin';
            $stmt->bind_param('sss', $username, $default_email, $default_password);
            $stmt->execute();
            $stmt->close();
        }
    }
}

function ensureSupportTables($conn) {
    $contacts = "CREATE TABLE IF NOT EXISTS contacts (
        id INT PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        subject VARCHAR(255) NOT NULL,
        message LONGTEXT NOT NULL,
        status VARCHAR(20) DEFAULT 'new',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    $menuItems = "CREATE TABLE IF NOT EXISTS menu_items (
        id INT PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(100) NOT NULL,
        description TEXT,
        price DECIMAL(10, 2) NOT NULL,
        category VARCHAR(50) NOT NULL,
        image_url VARCHAR(255),
        available TINYINT DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    $conn->query($contacts);
    $conn->query($menuItems);

    $menuTableCheck = $conn->query("SHOW TABLES LIKE 'menu_items'");
    if ($menuTableCheck && $menuTableCheck->num_rows === 1) {
        $imageUrlCheck = $conn->query("SHOW COLUMNS FROM menu_items LIKE 'image_url'");
        $imageCheck = $conn->query("SHOW COLUMNS FROM menu_items LIKE 'image'");
        if ($imageUrlCheck && $imageUrlCheck->num_rows === 0) {
            if ($imageCheck && $imageCheck->num_rows === 1) {
                $conn->query("ALTER TABLE menu_items CHANGE COLUMN image image_url VARCHAR(255)");
            } else {
                $conn->query("ALTER TABLE menu_items ADD COLUMN image_url VARCHAR(255) NULL AFTER category");
            }
        }

        $availableCheck = $conn->query("SHOW COLUMNS FROM menu_items LIKE 'available'");
        if ($availableCheck && $availableCheck->num_rows === 0) {
            $conn->query("ALTER TABLE menu_items ADD COLUMN available TINYINT DEFAULT 1 AFTER image_url");
        }

        $updatedAtCheck = $conn->query("SHOW COLUMNS FROM menu_items LIKE 'updated_at'");
        if ($updatedAtCheck && $updatedAtCheck->num_rows === 0) {
            $conn->query("ALTER TABLE menu_items ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER created_at");
        }
    }
}

function seedMenuItems($conn) {
    $result = $conn->query("SELECT COUNT(*) as count FROM menu_items");
    if ($result) {
        $row = $result->fetch_assoc();
        if (intval($row['count']) === 0) {
            $sampleItems = [
                [
                    'name' => 'Espresso',
                    'description' => 'Un petit café fort et intense.',
                    'price' => 2.50,
                    'category' => 'Boissons',
                    'image_url' => ''
                ],
                [
                    'name' => 'Cappuccino',
                    'description' => 'Café crémeux avec mousse de lait.',
                    'price' => 3.80,
                    'category' => 'Boissons',
                    'image_url' => ''
                ],
                [
                    'name' => 'Croissant',
                    'description' => 'Pâtisserie au beurre feuilletée.',
                    'price' => 2.20,
                    'category' => 'Pâtisseries',
                    'image_url' => ''
                ],
                [
                    'name' => 'Pain au chocolat',
                    'description' => 'Pâtisserie gourmande au chocolat.',
                    'price' => 2.50,
                    'category' => 'Pâtisseries',
                    'image_url' => ''
                ],
                [
                    'name' => 'Sandwich Jambon-Fromage',
                    'description' => 'Pain complet garni de jambon et fromage.',
                    'price' => 4.50,
                    'category' => 'Sandwichs',
                    'image_url' => ''
                ],
                [
                    'name' => 'Cookies',
                    'description' => 'Cookies moelleux aux pépites de chocolat.',
                    'price' => 1.80,
                    'category' => 'Snacks',
                    'image_url' => ''
                ]
            ];

            $stmt = $conn->prepare("INSERT INTO menu_items (name, description, price, category, image_url, available, created_at) VALUES (?, ?, ?, ?, ?, 1, NOW())");
            if ($stmt) {
                foreach ($sampleItems as $item) {
                    $stmt->bind_param('ssdss', $item['name'], $item['description'], $item['price'], $item['category'], $item['image_url']);
                    $stmt->execute();
                }
                $stmt->close();
            }
        }
    }
}

function ensureOrdersSchema($conn) {
    $orders = "CREATE TABLE IF NOT EXISTS orders (
        id INT PRIMARY KEY AUTO_INCREMENT,
        customer_name VARCHAR(100) NOT NULL,
        customer_email VARCHAR(100) NOT NULL,
        total DECIMAL(10, 2) NOT NULL,
        status VARCHAR(50) NOT NULL DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    $orderItems = "CREATE TABLE IF NOT EXISTS order_items (
        id INT PRIMARY KEY AUTO_INCREMENT,
        order_id INT NOT NULL,
        menu_item_id INT NOT NULL,
        item_name VARCHAR(100) NOT NULL,
        unit_price DECIMAL(10, 2) NOT NULL,
        quantity INT NOT NULL,
        total_price DECIMAL(10, 2) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    $conn->query($orders);
    $conn->query($orderItems);
}

ensureUsersSchema($conn);
ensureSupportTables($conn);
seedMenuItems($conn);
ensureOrdersSchema($conn);
?>
