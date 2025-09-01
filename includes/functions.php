<?php
require_once 'config/database.php';

// Get products for display on homepage
function getProducts($limit = 6) {
    $conn = getDBConnection();
    
    $sql = "SELECT products.*, farmers.farm_name 
            FROM products 
            JOIN farmers ON products.farmer_id = farmers.id 
            ORDER BY products.created_at DESC 
            LIMIT ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $conn->close();
    return $result;
}

// Get all products for marketplace (with optional search)
function getAllProducts($search = '') {
    $conn = getDBConnection();
    
    if (!empty($search)) {
        $sql = "SELECT products.*, farmers.farm_name 
                FROM products 
                JOIN farmers ON products.farmer_id = farmers.id 
                WHERE products.name LIKE ? OR products.description LIKE ? OR farmers.farm_name LIKE ?
                ORDER BY products.created_at DESC";
        
        $stmt = $conn->prepare($sql);
        $searchTerm = '%' . $search . '%';
        $stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
    } else {
        $sql = "SELECT products.*, farmers.farm_name 
                FROM products 
                JOIN farmers ON products.farmer_id = farmers.id 
                ORDER BY products.created_at DESC";
        
        $stmt = $conn->prepare($sql);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $conn->close();
    return $result;
}

// Get farmer's products
function getFarmerProducts($farmer_id) {
    $conn = getDBConnection();
    
    $sql = "SELECT * FROM products WHERE farmer_id = ? ORDER BY created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $farmer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $conn->close();
    return $result;
}

// Get single product by ID
function getProduct($product_id, $farmer_id = null) {
    $conn = getDBConnection();
    
    if ($farmer_id) {
        $sql = "SELECT * FROM products WHERE id = ? AND farmer_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $product_id, $farmer_id);
    } else {
        $sql = "SELECT products.*, farmers.farm_name, farmers.email as farmer_email 
                FROM products 
                JOIN farmers ON products.farmer_id = farmers.id 
                WHERE products.id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $product_id);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    
    $conn->close();
    return $product;
}

// Get farmer stats
function getFarmerStats($farmer_id) {
    $conn = getDBConnection();
    
    $stats = [
        'total_products' => 0,
        'total_quantity' => 0
    ];
    
    $sql = "SELECT COUNT(*) as total_products, SUM(quantity) as total_quantity 
            FROM products WHERE farmer_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $farmer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $stats = $result->fetch_assoc();
    }
    
    $conn->close();
    return $stats;
}

// Add a new product
function addProduct($farmer_id, $name, $description, $price, $quantity, $image_path) {
    $conn = getDBConnection();
    
    $sql = "INSERT INTO products (farmer_id, name, description, price, quantity, image_path) 
            VALUES (?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issdis", $farmer_id, $name, $description, $price, $quantity, $image_path);
    $result = $stmt->execute();
    
    $conn->close();
    return $result;
}

// Update a product - FIXED VERSION
function updateProduct($product_id, $farmer_id, $name, $description, $price, $quantity, $image_path = null) {
    $conn = getDBConnection();
    
    if ($image_path) {
        $sql = "UPDATE products SET name = ?, description = ?, price = ?, quantity = ?, image_path = ? 
                WHERE id = ? AND farmer_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssdissi", $name, $description, $price, $quantity, $image_path, $product_id, $farmer_id);
    } else {
        $sql = "UPDATE products SET name = ?, description = ?, price = ?, quantity = ? 
                WHERE id = ? AND farmer_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssdiii", $name, $description, $price, $quantity, $product_id, $farmer_id);
    }
    
    $result = $stmt->execute();
    
    $conn->close();
    return $result;
}

// Delete a product
function deleteProduct($product_id, $farmer_id) {
    $conn = getDBConnection();
    
    // First get the image path to delete the file
    $product = getProduct($product_id, $farmer_id);
    
    $sql = "DELETE FROM products WHERE id = ? AND farmer_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $product_id, $farmer_id);
    $result = $stmt->execute();
    
    // Delete the image file if it exists
    if ($result && !empty($product['image_path']) && file_exists($product['image_path'])) {
        unlink($product['image_path']);
    }
    
    $conn->close();
    return $result;
}

// Get purchase requests for a farmer
function getPurchaseRequests($farmer_id) {
    $conn = getDBConnection();
    
    $sql = "SELECT pr.*, p.name as product_name 
            FROM purchase_requests pr 
            JOIN products p ON pr.product_id = p.id 
            WHERE pr.farmer_id = ? 
            ORDER BY pr.created_at DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $farmer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $conn->close();
    return $result;
}

// Register a new farmer
function registerFarmer($farm_name, $email, $password) {
    $conn = getDBConnection();
    
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO farmers (farm_name, email, password) VALUES (?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $farm_name, $email, $hashed_password);
    $result = $stmt->execute();
    
    $conn->close();
    return $result;
}

// Authenticate a farmer
function authenticateFarmer($email, $password) {
    $conn = getDBConnection();
    
    $sql = "SELECT * FROM farmers WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $farmer = $result->fetch_assoc();
        if (password_verify($password, $farmer['password'])) {
            $conn->close();
            return $farmer;
        }
    }
    
    $conn->close();
    return false;
}
?>