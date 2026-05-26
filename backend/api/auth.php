<?php
session_start();
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/../models/User.php';

$method = $_SERVER['REQUEST_METHOD'];

// Handle preflight
if ($method === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$user = new User($conn);

if ($method === 'POST') {
    $action = isset($_GET['action']) ? $_GET['action'] : '';

    if ($action === 'login') {
        // Login
        $data = json_decode(file_get_contents("php://input"), true);

        $email = isset($data['email']) ? sanitize($data['email']) : '';
        $password = isset($data['password']) ? $data['password'] : '';

        if (empty($email) || empty($password)) {
            jsonResponse(false, 'Email and password are required');
        }

        $result = $user->login($email, $password);
        
        if ($result) {
            $_SESSION['user_id'] = $result['id'];
            $_SESSION['username'] = $result['username'];
            $_SESSION['user_role'] = $result['role'];
            
            jsonResponse(true, 'Login successful', [
                'id' => $result['id'],
                'username' => $result['username'],
                'role' => $result['role']
            ]);
        } else {
            jsonResponse(false, 'Invalid email or password');
        }

    } else if ($action === 'register') {
        // Register
        $data = json_decode(file_get_contents("php://input"), true);

        $username = isset($data['username']) ? sanitize($data['username']) : '';
        $email = isset($data['email']) ? sanitize($data['email']) : '';
        $password = isset($data['password']) ? $data['password'] : '';
        $confirm_password = isset($data['confirm_password']) ? $data['confirm_password'] : '';

        if (empty($username) || empty($email) || empty($password)) {
            jsonResponse(false, 'All fields are required');
        }

        if ($password !== $confirm_password) {
            jsonResponse(false, 'Passwords do not match');
        }

        if (strlen($password) < 6) {
            jsonResponse(false, 'Password must be at least 6 characters');
        }

        if (!validateEmail($email)) {
            jsonResponse(false, 'Invalid email address');
        }

        if ($user->emailExists($email)) {
            jsonResponse(false, 'Email already registered');
        }

        if ($user->create($username, $email, $password)) {
            jsonResponse(true, 'Registration successful. Please log in.');
        } else {
            jsonResponse(false, 'Registration failed');
        }

    } else if ($action === 'logout') {
        // Logout
        session_destroy();
        jsonResponse(true, 'Logged out successfully');

    } else {
        jsonResponse(false, 'Invalid action');
    }
}
?>
