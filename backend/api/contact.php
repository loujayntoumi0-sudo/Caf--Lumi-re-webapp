<?php
session_start();
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/../models/Contact.php';

$method = $_SERVER['REQUEST_METHOD'];

// Handle preflight
if ($method === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$contact = new Contact($conn);

if ($method === 'POST') {
    // Create contact message
    $data = json_decode(file_get_contents("php://input"), true);

    // Validate input
    $name = isset($data['name']) ? sanitize($data['name']) : '';
    $email = isset($data['email']) ? sanitize($data['email']) : '';
    $subject = isset($data['subject']) ? sanitize($data['subject']) : '';
    $message = isset($data['message']) ? sanitize($data['message']) : '';

    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        jsonResponse(false, 'All fields are required');
    }

    if (!validateEmail($email)) {
        jsonResponse(false, 'Invalid email address');
    }

    $id = $contact->create($name, $email, $subject, $message);
    
    if ($id) {
        jsonResponse(true, 'Message sent successfully', ['id' => $id]);
    } else {
        jsonResponse(false, 'Failed to send message');
    }

} else if ($method === 'GET') {
    // Get all messages (admin only)
    $messages = $contact->getAll();
    jsonResponse(true, 'Messages retrieved successfully', $messages);
}
?>
