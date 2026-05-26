<?php
class Contact {
    private $conn;
    private $table = 'contacts';

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create contact message
    public function create($name, $email, $subject, $message) {
        $query = "INSERT INTO " . $this->table . " (name, email, subject, message, created_at, status) 
                 VALUES (?, ?, ?, ?, NOW(), 'new')";
        
        $stmt = $this->conn->prepare($query);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("ssss", $name, $email, $subject, $message);
        
        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }
        return false;
    }

    // Get all messages
    public function getAll($limit = 50, $offset = 0) {
        $query = "SELECT id, name, email, subject, message, status, created_at FROM " . $this->table . " 
                 ORDER BY created_at DESC LIMIT ? OFFSET ?";
        
        $stmt = $this->conn->prepare($query);
        if (!$stmt) {
            return [];
        }

        $stmt->bind_param("ii", $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();

        $messages = [];
        while ($row = $result->fetch_assoc()) {
            $messages[] = $row;
        }
        return $messages;
    }

    // Get message by ID
    public function getById($id) {
        $query = "SELECT id, name, email, subject, message, status, created_at FROM " . $this->table . " WHERE id = ?";
        
        $stmt = $this->conn->prepare($query);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_assoc();
    }

    // Update status
    public function updateStatus($id, $status) {
        $query = "UPDATE " . $this->table . " SET status = ? WHERE id = ?";
        
        $stmt = $this->conn->prepare($query);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("si", $status, $id);
        
        return $stmt->execute();
    }

    // Get total count
    public function getCount() {
        $query = "SELECT COUNT(*) as count FROM " . $this->table;
        $result = $this->conn->query($query);
        $row = $result->fetch_assoc();
        return $row['count'];
    }
}
?>
