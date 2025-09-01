<?php
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $product_id = isset($_POST['product_id']) ? $_POST['product_id'] : '';
    $product_name = isset($_POST['product_name']) ? $_POST['product_name'] : '';
    $farm_name = isset($_POST['farm_name']) ? $_POST['farm_name'] : '';
    $buyer_name = isset($_POST['buyer_name']) ? $_POST['buyer_name'] : '';
    $buyer_email = isset($_POST['buyer_email']) ? $_POST['buyer_email'] : '';
    $buyer_phone = isset($_POST['buyer_phone']) ? $_POST['buyer_phone'] : '';
    $quantity = isset($_POST['quantity']) ? $_POST['quantity'] : '';
    $message = isset($_POST['message']) ? $_POST['message'] : '';
    
    // Validate required fields
    if (empty($buyer_name) || empty($buyer_email) || empty($message) || empty($product_id)) {
        header("Location: index.php?error=" . urlencode("Please fill in all required fields"));
        exit();
    }
    
    // Get product details
    $product = getProduct($product_id);
    if (!$product) {
        header("Location: index.php?error=" . urlencode("Product not found"));
        exit();
    }
    
    // Get farmer details
    $conn = getDBConnection();
    $sql = "SELECT id, email FROM farmers WHERE id = ?";
    $stmt = $conn->prepare($sql);
    
    if ($stmt === false) {
        error_log("Failed to prepare farmer query: " . $conn->error);
        header("Location: index.php?error=" . urlencode("Database error. Please try again."));
        exit();
    }
    
    $stmt->bind_param("i", $product['farmer_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $farmer = $result->fetch_assoc();
    $stmt->close();
    
    if (!$farmer) {
        header("Location: index.php?error=" . urlencode("Farm not found"));
        exit();
    }
    
    // Save purchase request to database
    $sql = "INSERT INTO purchase_requests (product_id, farmer_id, buyer_name, buyer_email, buyer_phone, quantity, message) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    
    if ($stmt === false) {
        error_log("Failed to prepare purchase request query: " . $conn->error);
        error_log("SQL: " . $sql);
        header("Location: index.php?error=" . urlencode("Database error. Please check if the purchase_requests table exists."));
        exit();
    }
    
    // Bind parameters
    $bind_result = $stmt->bind_param("iisssis", $product_id, $product['farmer_id'], $buyer_name, $buyer_email, $buyer_phone, $quantity, $message);
    
    if ($bind_result === false) {
        error_log("Failed to bind parameters: " . $stmt->error);
        header("Location: index.php?error=" . urlencode("Database error. Please try again."));
        exit();
    }
    
    if ($stmt->execute()) {
        // Success
        header("Location: index.php?success=" . urlencode("Your purchase request has been sent to " . $farm_name));
    } else {
        error_log("Failed to execute purchase request query: " . $stmt->error);
        header("Location: index.php?error=" . urlencode("There was a problem sending your request. Please try again."));
    }
    
    $stmt->close();
    $conn->close();
} else {
    header("Location: index.php");
}
exit();
?>