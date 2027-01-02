<?php
// models/User.php

class User {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Fetch user by email for login
    public function findByEmail($email) {
        $sql = "SELECT user_id, first_name, last_name, email, password_hash, business_name, business_type 
                FROM users 
                WHERE email = :email 
                LIMIT 1";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':email' => $email]);
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Register a new user
    public function create($firstname, $lastname, $email, $plainPassword, $businessName, $businessType) {
        $passwordHash = password_hash($plainPassword, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (first_name, last_name, email, password_hash, business_name, business_type, terms_accepted_at) 
                VALUES (:first_name, :last_name, :email, :password_hash, :business_name, :business_type, NOW())";
        
        $stmt = $this->conn->prepare($sql);

        try {
            return $stmt->execute([
                ':first_name'    => $firstname,
                ':last_name'     => $lastname,
                ':email'         => $email,
                ':password_hash' => $passwordHash,
                ':business_name' => $businessName,
                ':business_type' => $businessType
            ]);
        } catch (PDOException $e) {
            // SQLSTATE 23000 = Duplicate entry (email already exists)
            if ($e->getCode() == 23000) {
                return false;
            }
            throw $e; // Re-throw any unexpected database error
        }
    }
}
