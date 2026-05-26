<?php
class Order {
    private $conn;
    private $ordersTable = 'orders';
    private $orderItemsTable = 'order_items';

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($customer_name, $customer_email, $total, $items) {
        $query = "INSERT INTO " . $this->ordersTable . " (customer_name, customer_email, total, status, created_at) VALUES (?, ?, ?, 'pending', NOW())";
        $stmt = $this->conn->prepare($query);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param('ssd', $customer_name, $customer_email, $total);
        if (!$stmt->execute()) {
            return false;
        }

        $orderId = $this->conn->insert_id;
        $itemQuery = "INSERT INTO " . $this->orderItemsTable . " (order_id, menu_item_id, item_name, unit_price, quantity, total_price, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())";
        $itemStmt = $this->conn->prepare($itemQuery);
        if (!$itemStmt) {
            return false;
        }

        foreach ($items as $item) {
            $itemStmt->bind_param('iisdid', $orderId, $item['id'], $item['name'], $item['price'], $item['quantity'], $item['total_price']);
            if (!$itemStmt->execute()) {
                return false;
            }
        }

        return $orderId;
    }
}
?>