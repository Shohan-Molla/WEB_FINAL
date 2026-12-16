<?php
// Model: customer accounts (table: users, role = 'customer')
class Customer {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // true if this email is already in the users table
    public function emailExists($email) {
        $stmt = $this->conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    // save a new customer (password is saved as a hash)
    public function register($fullName, $email, $phone, $gender, $address, $password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $role = "customer";

        $stmt = $this->conn->prepare(
            "INSERT INTO users (full_name, email, phone, gender, address, password, role) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $fullName, $email, $phone, $gender, $address, $hash, $role);
        $stmt->execute();
    }

    // returns the customer row if email and password are right, otherwise null
    public function login($email, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ? AND role = 'customer'");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $customer = $stmt->get_result()->fetch_assoc();

        if ($customer && password_verify($password, $customer["password"])) {
            return $customer;
        }
        return null;
    }
}
?>
