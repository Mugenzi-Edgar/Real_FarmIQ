<?php
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Handle search
$search = '';
if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

// Get all products or filtered products
$products_result = getAllProducts($search);

// Check for success/error messages from purchase process
if (isset($_GET['success'])) {
    $success = urldecode($_GET['success']);
}

if (isset($_GET['error'])) {
    $error = urldecode($_GET['error']);
}

include 'includes/header.php';
?>

<!-- Marketplace Section -->
<section class="container">
    <div class="section-title">
        <h2>Marketplace</h2>
        <p>Browse all products from our local farmers</p>
        <div class="search-container">
            <form method="GET" action="marketplace.php" class="search-form">
                <input type="text" name="search" placeholder="Search products or farms..." value="<?php echo htmlspecialchars($search); ?>" class="search-input">
                <button type="submit" class="btn btn-primary">Search</button>
                <?php if (!empty($search)): ?>
                    <a href="marketplace.php" class="btn btn-outline">Clear</a>
                <?php endif; ?>
            </form>
        </div>
    </div>
    <div class="listings">
        <?php if ($products_result && $products_result->num_rows > 0): ?>
            <?php while($product = $products_result->fetch_assoc()): ?>
                <div class="listing-card">
                    <div class="listing-img" style="background-image: url('<?php echo !empty($product['image_path']) ? $product['image_path'] : 'https://images.unsplash.com/photo-1574856344991-aaa31b6f4ce3?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=200&q=80'; ?>');"></div>
                    <div class="listing-content">
                        <h3><?php echo $product['name']; ?></h3>
                        <p><?php echo $product['description']; ?></p>
                        <div class="listing-meta">
                            <span>$<?php echo $product['price']; ?></span>
                            <span>By: <?php echo $product['farm_name']; ?></span>
                        </div>
                        <button class="btn btn-outline view-details" data-product-id="<?php echo $product['id']; ?>">View Details</button>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No products found. <?php if (!empty($search)): ?>Try a different search term.<?php else: ?>Check back soon for new products!<?php endif; ?></p>
        <?php endif; ?>
    </div>
</section>

<!-- Product Detail Modal -->
<div class="modal" id="productDetailModal">
    <div class="modal-content">
        <span class="close-modal" onclick="closeProductDetailModal()">&times;</span>
        <div id="productDetailContent">
            <!-- Product details will be loaded here -->
        </div>
    </div>
</div>

<script>
// Product detail functionality
function openProductDetailModal(productId) {
    // Show loading state
    document.getElementById('productDetailContent').innerHTML = '<p>Loading...</p>';
    document.getElementById('productDetailModal').style.display = 'flex';
    
    // Fetch product details
    const formData = new FormData();
    formData.append('product_id', productId);
    
    fetch('get_product_details.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        document.getElementById('productDetailContent').innerHTML = data;
    })
    .catch(error => {
        document.getElementById('productDetailContent').innerHTML = '<p class="error-message">Error loading product details.</p>';
    });
}

function closeProductDetailModal() {
    document.getElementById('productDetailModal').style.display = 'none';
}

// Add event listeners to view details buttons
document.addEventListener('DOMContentLoaded', function() {
    // Add event listeners for view details buttons
    document.querySelectorAll('.view-details').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            openProductDetailModal(productId);
        });
    });
    
    // Check for success/error messages in URL
    const urlParams = new URLSearchParams(window.location.search);
    const success = urlParams.get('success');
    const error = urlParams.get('error');
    
    if (success) {
        alert('Success: ' + success);
        // Remove the query parameters from URL
        window.history.replaceState({}, document.title, window.location.pathname);
    }
    
    if (error) {
        alert('Error: ' + error);
        // Remove the query parameters from URL
        window.history.replaceState({}, document.title, window.location.pathname);
    }
});

// Close modal if clicked outside
window.onclick = function(event) {
    if (event.target == document.getElementById('productDetailModal')) {
        closeProductDetailModal();
    }
}
</script>

<?php include 'includes/footer.php'; ?>