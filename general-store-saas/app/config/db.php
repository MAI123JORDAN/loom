<?php
    // This is the connection file to the database
    $host = "localhost";
    $username = "mai";
    $password = "mai";
    $db = "storeflow_db";

    try {
        $conn = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $username, $password);

        // display errors
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    } catch (PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }
