<?php
require_once 'includes/auth.php';
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_id'])) {
    $product_id = $_POST['product_id'];
    $product = getProduct($product_id);
    
    if ($product) {
        echo '
        <div class="product-detail-container">
            <h2>Purchase Request</h2>
            <div class="product-info">
                <div class="product-image">
                    <img src="' . (!empty($product['image_path']) ? $product['image_path'] : 'https://images.unsplash.com/photo-1574856344991-aaa31b6f4ce3?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&h=200&q=80') . '" alt="' . $product['name'] . '">
                </div>
                <div class="product-details">
                    <h3>' . $product['name'] . '</h3>
                    <p class="product-description">' . $product['description'] . '</p>
                    <div class="product-meta">
                        <div class="meta-item">
                            <span class="label">Price:</span>
                            <span class="value">$' . $product['price'] . '</span>
                        </div>
                        <div class="meta-item">
                            <span class="label">Quantity Available:</span>
                            <span class="value">' . $product['quantity'] . '</span>
                        </div>
                        <div class="meta-item">
                            <span class="label">Farm:</span>
                            <span class="value">' . $product['farm_name'] . '</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <form method="POST" action="process_purchase.php" class="purchase-form">
                <input type="hidden" name="product_id" value="' . $product['id'] . '">
                <input type="hidden" name="product_name" value="' . $product['name'] . '">
                <input type="hidden" name="farm_name" value="' . $product['farm_name'] . '">
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="buyer_name">Your Name</label>
                        <input type="text" id="buyer_name" name="buyer_name" required>
                    </div>
                    <div class="form-group">
                        <label for="buyer_email">Your Email</label>
                        <input type="email" id="buyer_email" name="buyer_email" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="buyer_phone">Your Phone Number</label>
                    <input type="tel" id="buyer_phone" name="buyer_phone">
                </div>
                
                <div class="form-group">
                    <label for="quantity">Quantity Desired</label>
                    <input type="number" id="quantity" name="quantity" min="1" max="' . $product['quantity'] . '" value="1" required>
                </div>
                
                <div class="form-group">
                    <label for="message">Message to Farmer</label>
                    <textarea id="message" name="message" rows="3" placeholder="I\'m interested in purchasing this product. Please contact me with more details." required></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">Send Purchase Request</button>
            </form>
        </div>
        ';
    } else {
        echo '<p class="error-message">Product not found.</p>';
    }
} else {
    echo '<p class="error-message">Invalid request.</p>';
}
?>