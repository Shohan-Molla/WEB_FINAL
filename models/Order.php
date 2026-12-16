<?php
// Model: orders (tables: orders and order_items)
class Order {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // new order, returns the new order id (Place Order)
    public function create($userId, $totalPrice, $note) {
        $stmt = $this->conn->prepare(
            "INSERT INTO orders (user_id, total_price, status, note, order_date, order_time)
             VALUES (?, ?, 'Pending', ?, CURDATE(), CURTIME())");
        $stmt->bind_param("ids", $userId, $totalPrice, $note);
        $stmt->execute();
        return $this->conn->insert_id;
    }

    // one food line inside an order
    public function addItem($orderId, $foodId, $foodName, $price, $qty) {
        $stmt = $this->conn->prepare(
            "INSERT INTO order_items (order_id, food_id, food_name, price, qty) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iisdi", $orderId, $foodId, $foodName, $price, $qty);
        $stmt->execute();
    }

    // orders of one customer, newest first (My Orders)
    public function byCustomer($userId) {
        $stmt = $this->conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // one order of this customer, or null (Order Success page)
    public function findForCustomer($id, $userId) {
        $stmt = $this->conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $id, $userId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // the foods inside one order
    public function items($orderId) {
        $stmt = $this->conn->prepare("SELECT food_name, qty FROM order_items WHERE order_id = ?");
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
?>
