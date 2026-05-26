<?php
/**
 * Backend API Documentation
 */
header('Content-Type: application/json');

$documentation = [
    'project' => 'Café Lumière Backend',
    'version' => '1.0.0',
    'endpoints' => [
        'contact' => [
            'url' => '/backend/api/contact.php',
            'methods' => ['POST', 'GET'],
            'description' => 'Handle contact form submissions and retrieve messages',
            'examples' => [
                'post' => [
                    'name' => 'John Doe',
                    'email' => 'john@example.com',
                    'subject' => 'Inquiry',
                    'message' => 'Your message here'
                ]
            ]
        ],
        'menu' => [
            'url' => '/backend/api/menu.php',
            'methods' => ['GET', 'POST', 'PUT', 'DELETE'],
            'description' => 'Manage menu items',
            'examples' => [
                'get_all' => 'GET /backend/api/menu.php',
                'get_category' => 'GET /backend/api/menu.php?category=Boissons',
                'post' => [
                    'name' => 'Espresso',
                    'description' => 'Strong coffee',
                    'price' => 2.50,
                    'category' => 'Boissons',
                    'image_url' => 'url'
                ]
            ]
        ],
        'auth' => [
            'url' => '/backend/api/auth.php',
            'methods' => ['POST'],
            'description' => 'User authentication',
            'actions' => ['login', 'register', 'logout'],
            'examples' => [
                'login' => [
                    'action' => 'login',
                    'email' => 'admin@cafe-lumiere.local',
                    'password' => 'password'
                ]
            ]
        ]
    ],
    'admin' => [
        'login_url' => '/backend/admin/login.php',
        'default_email' => 'admin@cafe-lumiere.local',
        'default_password' => 'admin123',
        'note' => 'Change default credentials after first login'
    ],
    'setup' => [
        'url' => '/backend/setup.php',
        'description' => 'Run this script once to initialize the database'
    ],
    'quick_start' => [
        'step_1' => 'Run /backend/setup.php to create database tables',
        'step_2' => 'Access /backend/admin/login.php with default credentials',
        'step_3' => 'Use the API endpoints from your frontend'
    ]
];

echo json_encode($documentation, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
?>
