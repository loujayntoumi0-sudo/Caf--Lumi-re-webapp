<?php
session_start();
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/../models/Menu.php';

$method = $_SERVER['REQUEST_METHOD'];

// Handle preflight
if ($method === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$menu = new Menu($conn);

if ($method === 'GET') {
    // Get all menu items or by category
    if (isset($_GET['category'])) {
        $category = sanitize($_GET['category']);
        $items = $menu->getByCategory($category);
    } else {
        $items = $menu->getAll();
    }
    
    jsonResponse(true, 'Menu items retrieved successfully', $items);

} else if ($method === 'POST') {
    // Create menu item (admin only)
    // Check if user is authenticated and is admin
    if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
        jsonResponse(false, 'Unauthorized');
    }

    $data = json_decode(file_get_contents("php://input"), true);

    $name = isset($data['name']) ? sanitize($data['name']) : '';
    $description = isset($data['description']) ? sanitize($data['description']) : '';
    $price = isset($data['price']) ? floatval($data['price']) : 0;
    $category = isset($data['category']) ? sanitize($data['category']) : '';
    $image_url = isset($data['image_url']) ? sanitize($data['image_url']) : '';

    if (empty($name) || empty($category) || $price <= 0) {
        jsonResponse(false, 'Missing required fields');
    }

    $id = $menu->create($name, $description, $price, $category, $image_url);
    
    if ($id) {
        jsonResponse(true, 'Menu item created successfully', ['id' => $id]);
    } else {
        jsonResponse(false, 'Failed to create menu item');
    }

} else if ($method === 'PUT') {
    // Update menu item
    if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
        jsonResponse(false, 'Unauthorized');
    }

    $data = json_decode(file_get_contents("php://input"), true);

    $id = isset($data['id']) ? intval($data['id']) : 0;
    $name = isset($data['name']) ? sanitize($data['name']) : '';
    $description = isset($data['description']) ? sanitize($data['description']) : '';
    $price = isset($data['price']) ? floatval($data['price']) : 0;
    $category = isset($data['category']) ? sanitize($data['category']) : '';
    $image_url = isset($data['image_url']) ? sanitize($data['image_url']) : '';
    $available = isset($data['available']) ? intval($data['available']) : 1;

    if ($id <= 0 || empty($name) || empty($category) || $price <= 0) {
        jsonResponse(false, 'Missing required fields');
    }

    if ($menu->update($id, $name, $description, $price, $category, $image_url, $available)) {
        jsonResponse(true, 'Menu item updated successfully');
    } else {
        jsonResponse(false, 'Failed to update menu item');
    }

} else if ($method === 'DELETE') {
    // Delete menu item
    if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
        jsonResponse(false, 'Unauthorized');
    }

    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;

    if ($id <= 0) {
        jsonResponse(false, 'Invalid ID');
    }

    if ($menu->delete($id)) {
        jsonResponse(true, 'Menu item deleted successfully');
    } else {
        jsonResponse(false, 'Failed to delete menu item');
    }
}
?>
