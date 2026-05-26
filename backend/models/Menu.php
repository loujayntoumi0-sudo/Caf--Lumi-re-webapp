<?php
class Menu {
    private $conn;
    private $table = 'menu_items';

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get all menu items
    public function getAll($availableOnly = true) {
        if ($availableOnly) {
            $query = "SELECT id, name, description, price, category, image_url, available FROM " . $this->table . " 
                     WHERE available = 1 ORDER BY category, name";
        } else {
            $query = "SELECT id, name, description, price, category, image_url, available FROM " . $this->table . " 
                     ORDER BY category, name";
        }
        
        $result = $this->conn->query($query);
        
        $items = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $items[] = $row;
            }
        }
        return $items;
    }

    // Get items by category
    public function getByCategory($category) {
        $query = "SELECT id, name, description, price, category, image_url, available FROM " . $this->table . " 
                 WHERE category = ? AND available = 1 ORDER BY name";
        
        $stmt = $this->conn->prepare($query);
        if (!$stmt) {
            return [];
        }

        $stmt->bind_param("s", $category);
        $stmt->execute();
        $result = $stmt->get_result();

        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
        return $items;
    }

    // Create menu item (admin)
    public function create($name, $description, $price, $category, $image_url) {
        $query = "INSERT INTO " . $this->table . " (name, description, price, category, image_url, available, created_at) 
                 VALUES (?, ?, ?, ?, ?, 1, NOW())";
        
        $stmt = $this->conn->prepare($query);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("ssdss", $name, $description, $price, $category, $image_url);
        
        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }
        return false;
    }

    // Update menu item
    public function update($id, $name, $description, $price, $category, $image_url, $available) {
        $query = "UPDATE " . $this->table . " SET name = ?, description = ?, price = ?, category = ?, image_url = ?, available = ? WHERE id = ?";
        
        $stmt = $this->conn->prepare($query);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("ssdssi", $name, $description, $price, $category, $image_url, $available, $id);
        
        return $stmt->execute();
    }

    // Delete menu item
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        
        $stmt = $this->conn->prepare($query);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $id);
        
        return $stmt->execute();
    }
}
?>
