<?php
require_once 'includes/auth.php';
checkAuth();

require_once 'includes/functions.php';

// Handle product actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $farmer_id = getFarmerId();
    
    if (isset($_POST['add_product'])) {
        // Add new product
        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $quantity = $_POST['quantity'];
        
        // Handle image upload
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $image_path = "";
        
        if (!empty($_FILES['image']['name'])) {
            $target_file = $target_dir . time() . basename($_FILES['image']['name']);
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                $image_path = $target_file;
            }
        }
        
        if (addProduct($farmer_id, $name, $description, $price, $quantity, $image_path)) {
            $success = "Product added successfully!";
        } else {
            $error = "Error adding product!";
        }
    }
    elseif (isset($_POST['edit_product'])) {
        // Edit existing product
        $product_id = $_POST['product_id'];
        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $quantity = $_POST['quantity'];
        
        // Handle image upload
        $image_path = null;
        if (!empty($_FILES['image']['name'])) {
            $target_dir = "uploads/";
            $target_file = $target_dir . time() . basename($_FILES['image']['name']);
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                $image_path = $target_file;
            }
        }
        
        if (updateProduct($product_id, $farmer_id, $name, $description, $price, $quantity, $image_path)) {
            $success = "Product updated successfully!";
        } else {
            $error = "Error updating product!";
        }
    }
}

// Handle product deletion
if (isset($_GET['delete'])) {
    $farmer_id = getFarmerId();
    $product_id = $_GET['delete'];
    
    if (deleteProduct($product_id, $farmer_id)) {
        $success = "Product deleted successfully!";
    } else {
        $error = "Error deleting product!";
    }
}

// Get farmer's products
$farmer_id = getFarmerId();
$products_result = getFarmerProducts($farmer_id);

// Get farmer stats
$stats = getFarmerStats($farmer_id);

// Get product for editing if requested
$edit_product = null;
if (isset($_GET['edit'])) {
    $edit_product = getProduct($_GET['edit'], $farmer_id);
}

// Get purchase requests
$purchase_requests = getPurchaseRequests($farmer_id);

include 'includes/header.php';
?>

<div class="dashboard-container">
    <div class="sidebar">
        <h2><i class="fas fa-seedling"></i> FarmIQ</h2>
        <ul>
            <li><a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="marketplace.php"><i class="fas fa-store"></i> Marketplace</a></li>
            <li><a href="#"><i class="fas fa-chart-line"></i> Analytics</a></li>
            <li><a href="#"><i class="fas fa-cog"></i> Settings</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>
    
    <div class="main-content">
        <div class="header">
            <h1>Welcome, <?php echo getFarmName(); ?>!</h1>
            <button class="btn btn-primary" onclick="openProductModal()">Add Product</button>
        </div>
        
        <?php if (isset($success)): ?>
            <div class="notification success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="notification error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="stats">
            <div class="stat-card">
                <h3>Total Products</h3>
                <p><?php echo $stats['total_products'] ?? 0; ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Inventory</h3>
                <p><?php echo $stats['total_quantity'] ?? 0; ?></p>
            </div>
            <div class="stat-card">
                <h3>Store Visits</h3>
                <p>124</p>
            </div>
            <div class="stat-card">
                <h3>Orders This Month</h3>
                <p>18</p>
            </div>
        </div>
        
        <div class="products">
            <div class="products-header">
                <h2>Your Products</h2>
            </div>
            
            <?php if ($products_result && $products_result->num_rows > 0): ?>
                <div class="product-list">
                    <?php while($product = $products_result->fetch_assoc()): ?>
                        <div class="product-card">
                            <div class="product-img" style="background-image: url('<?php echo !empty($product['image_path']) ? $product['image_path'] : 'https://images.unsplash.com/photo-1574856344991-aaa31b6f4ce3?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=200&q=80'; ?>');"></div>
                            <div class="product-details">
                                <h4><?php echo $product['name']; ?></h4>
                                <p><?php echo substr($product['description'], 0, 50); ?>...</p>
                                <div class="product-meta">
                                    <span>$<?php echo $product['price']; ?></span>
                                    <span>Qty: <?php echo $product['quantity']; ?></span>
                                </div>
                                <div class="product-actions">
                                    <a href="dashboard.php?edit=<?php echo $product['id']; ?>" class="btn btn-outline">Edit</a>
                                    <a href="dashboard.php?delete=<?php echo $product['id']; ?>" class="btn btn-outline" onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p>You haven't added any products yet. Click "Add Product" to get started!</p>
            <?php endif; ?>
        </div>
        
        <!-- Purchase Requests Section -->
        <div class="purchase-requests">
            <h2>Purchase Requests</h2>
            <?php if ($purchase_requests && $purchase_requests->num_rows > 0): ?>
                <?php while($request = $purchase_requests->fetch_assoc()): ?>
                    <div class="request-item">
                        <div class="request-header">
                            <span class="request-product"><?php echo $request['product_name']; ?></span>
                            <span class="request-date"><?php echo date('M j, Y', strtotime($request['created_at'])); ?></span>
                        </div>
                        <div class="request-details">
                            <p><strong>From:</strong> <?php echo $request['buyer_name']; ?> (<?php echo $request['buyer_email']; ?>)</p>
                            <p><strong>Quantity:</strong> <?php echo $request['quantity']; ?></p>
                            <p><strong>Phone:</strong> <?php echo $request['buyer_phone'] ? $request['buyer_phone'] : 'Not provided'; ?></p>
                        </div>
                        <div class="request-message">
                            <p><?php echo $request['message']; ?></p>
                        </div>
                        <div class="request-actions">
                            <a href="mailto:<?php echo $request['buyer_email']; ?>" class="btn btn-primary">Contact Buyer</a>
                            <a href="#" class="btn btn-outline">Mark as Completed</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No purchase requests yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Add/Edit Product Modal -->
<div class="modal" id="productModal">
    <div class="modal-content">
        <span class="close-modal" onclick="closeProductModal()">&times;</span>
        <h2><?php echo $edit_product ? 'Edit Product' : 'Add New Product'; ?></h2>
        
        <form method="POST" action="" enctype="multipart/form-data">
            <?php if ($edit_product): ?>
                <input type="hidden" name="edit_product" value="1">
                <input type="hidden" name="product_id" value="<?php echo $edit_product['id']; ?>">
            <?php else: ?>
                <input type="hidden" name="add_product" value="1">
            <?php endif; ?>
            
            <div class="form-group">
                <label for="name">Product Name</label>
                <input type="text" id="name" name="name" value="<?php echo $edit_product ? $edit_product['name'] : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3" required><?php echo $edit_product ? $edit_product['description'] : ''; ?></textarea>
            </div>
            <div class="form-group">
                <label for="price">Price ($)</label>
                <input type="number" id="price" name="price" step="0.01" min="0" value="<?php echo $edit_product ? $edit_product['price'] : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="quantity">Quantity</label>
                <input type="number" id="quantity" name="quantity" min="1" value="<?php echo $edit_product ? $edit_product['quantity'] : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="image">Product Image</label>
                <input type="file" id="image" name="image" accept="image/*" onchange="previewImage(event)">
                <?php if ($edit_product && !empty($edit_product['image_path'])): ?>
                    <p>Current image:</p>
                    <img src="<?php echo $edit_product['image_path']; ?>" alt="Current Image" style="max-width: 100px; display: block; margin-top: 10px;">
                <?php endif; ?>
                <img id="imagePreview" src="#" alt="Preview" style="display:none; max-width:100%; margin-top:10px; max-height:200px;">
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%"><?php echo $edit_product ? 'Update Product' : 'Add Product'; ?></button>
        </form>
    </div>
</div>

<script>
<?php if (isset($_GET['edit']) || isset($_GET['add'])): ?>
    document.addEventListener('DOMContentLoaded', function() {
        openProductModal();
    });
<?php endif; ?>

function openProductModal() {
    document.getElementById('productModal').style.display = 'flex';
}

function closeProductModal() {
    document.getElementById('productModal').style.display = 'none';
}

function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function() {
        const output = document.getElementById('imagePreview');
        output.src = reader.result;
        output.style.display = 'block';
    }
    reader.readAsDataURL(event.target.files[0]);
}

// Close modal if clicked outside
window.onclick = function(event) {
    if (event.target == document.getElementById('productModal')) {
        closeProductModal();
    }
}
</script>

<?php include 'includes/footer.php'; ?>