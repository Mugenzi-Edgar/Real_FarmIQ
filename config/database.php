<?php
function getDBConnection() {
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "farmiq_db";
    
    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    return $conn;
}

// Create database and tables if they don't exist
function initializeDatabase() {
    $conn = new mysqli("localhost", "root", "");
    
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Create database if it doesn't exist
    $sql = "CREATE DATABASE IF NOT EXISTS farmiq_db";
    if ($conn->query($sql)) {
        $conn->select_db("farmiq_db");
        
        // Create farmers table
        $sql = "CREATE TABLE IF NOT EXISTS farmers (
            id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            farm_name VARCHAR(100) NOT NULL,
            email VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        
        if (!$conn->query($sql)) {
            error_log("Error creating farmers table: " . $conn->error);
        }
        
        // Create products table
        $sql = "CREATE TABLE IF NOT EXISTS products (
            id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            farmer_id INT(6) UNSIGNED,
            name VARCHAR(100) NOT NULL,
            description TEXT,
            price DECIMAL(10,2) NOT NULL,
            quantity INT(6) NOT NULL,
            image_path VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (farmer_id) REFERENCES farmers(id) ON DELETE CASCADE
        )";
        
        if (!$conn->query($sql)) {
            error_log("Error creating products table: " . $conn->error);
        }
        
        // Create purchase_requests table
        $sql = "CREATE TABLE IF NOT EXISTS purchase_requests (
            id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            product_id INT(6) UNSIGNED,
            farmer_id INT(6) UNSIGNED,
            buyer_name VARCHAR(100) NOT NULL,
            buyer_email VARCHAR(100) NOT NULL,
            buyer_phone VARCHAR(20),
            quantity INT(6) NOT NULL,
            message TEXT,
            status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
            FOREIGN KEY (farmer_id) REFERENCES farmers(id) ON DELETE CASCADE
        )";
        
        if (!$conn->query($sql)) {
            error_log("Error creating purchase_requests table: " . $conn->error);
            
            // If foreign key constraints are causing issues, try creating without them
            $sql = "CREATE TABLE IF NOT EXISTS purchase_requests (
                id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                product_id INT(6) UNSIGNED,
                farmer_id INT(6) UNSIGNED,
                buyer_name VARCHAR(100) NOT NULL,
                buyer_email VARCHAR(100) NOT NULL,
                buyer_phone VARCHAR(20),
                quantity INT(6) NOT NULL,
                message TEXT,
                status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )";
            
            if (!$conn->query($sql)) {
                error_log("Error creating purchase_requests table (without foreign keys): " . $conn->error);
            }
        }
    } else {
        error_log("Error creating database: " . $conn->error);
    }
    
    $conn->close();
}

// Initialize the database when this file is included
initializeDatabase();
?>