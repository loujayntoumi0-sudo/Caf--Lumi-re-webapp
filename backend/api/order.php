<?php
session_start();
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/../models/Order.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($method !== 'POST') {
    jsonResponse(false, 'Method not allowed');
}

$data = json_decode(file_get_contents('php://input'), true);

$customer_name = isset($data['customer_name']) ? sanitize($data['customer_name']) : '';
$customer_email = isset($data['customer_email']) ? sanitize($data['customer_email']) : '';
$items = isset($data['items']) && is_array($data['items']) ? $data['items'] : [];
$total = isset($data['total']) ? floatval($data['total']) : 0;

if (empty($customer_name) || empty($customer_email) || empty($items) || $total <= 0) {
    jsonResponse(false, 'Invalid order payload');
}

if (!validateEmail($customer_email)) {
    jsonResponse(false, 'Invalid email address');
}

$order = new Order($conn);
$orderId = $order->create($customer_name, $customer_email, $total, $items);

if ($orderId) {
    jsonResponse(true, 'Commande enregistrée avec succès', ['order_id' => $orderId]);
}

jsonResponse(false, 'Impossible d\'enregistrer la commande');
?>