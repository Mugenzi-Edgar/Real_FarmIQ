<?php
// Check and create database tables
require_once 'config/database.php';

$conn = getDBConnection();

// Check if purchase_requests table exists
$result = $conn->query("SHOW TABLES LIKE 'purchase_requests'");
if ($result->num_rows == 0) {
    echo "Purchase_requests table doesn't exist. Creating it...<br>";
    
    $sql = "CREATE TABLE purchase_requests (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        product_id INT(6) UNSIGNED,
        farmer_id INT(6) UNSIGNED,
        buyer_name VARCHAR(100) NOT NULL,
        buyer_email VARCHAR(100) NOT NULL,
        buyer_phone VARCHAR(20),
        quantity INT(6) NOT NULL,
        message TEXT,
        status VARCHAR(20) DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "Purchase_requests table created successfully<br>";
    } else {
        echo "Error creating table: " . $conn->error . "<br>";
    }
} else {
    echo "Purchase_requests table already exists<br>";
}

// Check if we can insert a test record
$sql = "INSERT INTO purchase_requests (product_id, farmer_id, buyer_name, buyer_email, quantity, message) 
        VALUES (1, 1, 'Test Buyer', 'test@example.com', 1, 'Test message')";
        
if ($conn->query($sql) === TRUE) {
    echo "Test record inserted successfully<br>";
    
    // Clean up
    $conn->query("DELETE FROM purchase_requests WHERE buyer_email = 'test@example.com'");
} else {
    echo "Error inserting test record: " . $conn->error . "<br>";
}

$conn->close();
echo "Database check completed";
?>