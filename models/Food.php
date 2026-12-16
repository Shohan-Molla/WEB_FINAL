<?php
// Model: food menu (table: foods)
class Food {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // only foods that are available (customer menu)
    public function available() {
        $result = $this->conn->query("SELECT * FROM foods WHERE available = 1 ORDER BY id");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // a few available items for the home page
    public function popular($limit) {
        $stmt = $this->conn->prepare("SELECT * FROM foods WHERE available = 1 ORDER BY id LIMIT ?");
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // one food item, or null
    public function find($id) {
        $stmt = $this->conn->prepare("SELECT * FROM foods WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
?>
