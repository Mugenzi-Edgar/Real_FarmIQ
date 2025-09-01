<?php
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['register'])) {
        // Farmer registration
        $farm_name = $_POST['farm_name'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        
        if (registerFarmer($farm_name, $email, $password)) {
            $success = "Farm registered successfully! You can now login.";
        } else {
            $error = "Error: Email might already be registered!";
        }
    } 
    elseif (isset($_POST['login'])) {
        // Farmer login
        $email = $_POST['email'];
        $password = $_POST['password'];
        
        $farmer = authenticateFarmer($email, $password);
        if ($farmer) {
            $_SESSION['farmer_id'] = $farmer['id'];
            $_SESSION['farm_name'] = $farmer['farm_name'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid email or password!";
        }
    }
}

// Get products for display
$products_result = getProducts(12);

// Check for success/error messages from purchase process
if (isset($_GET['success'])) {
    $success = urldecode($_GET['success']);
}

if (isset($_GET['error'])) {
    $error = urldecode($_GET['error']);
}

include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h2>Connecting Local Farmers to Markets</h2>
        <p>FarmIQ is a platform designed to bridge the gap between local farmers and markets, making it easier to sell fresh produce directly to your community.</p>
        <button class="btn btn-primary" onclick="openModal()">Register Farm</button>
        <a href="about.php" class="btn btn-outline">Learn More</a>
    </div>
</section>

<!-- How It Works -->
<section class="container">
    <div class="section-title">
        <h2>How It Works</h2>
        <p>Simple steps to connect farmers with local markets</p>
    </div>
    <div class="steps">
        <div class="step">
            <i class="fas fa-store"></i>
            <h3>Create Store</h3>
            <p>Register your farm to create your online storefront.</p>
        </div>
        <div class="step">
            <i class="fas fa-list-alt"></i>
            <h3>List Products</h3>
            <p>Add your available produce with details and pricing.</p>
        </div>
        <div class="step">
            <i class="fas fa-search"></i>
            <h3>Get Discovered</h3>
            <p>Local markets can find and browse your products.</p>
        </div>
        <div class="step">
            <i class="fas fa-handshake"></i>
            <h3>Make Sales</h3>
            <p>Complete transactions and grow your business.</p>
        </div>
    </div>
</section>

<!-- Featured Listings -->
<section class="container">
    <div class="section-title">
        <h2>Fresh Produce</h2>
        <p>Recently added products from local farmers</p>
        <div class="search-container">
            <input type="text" id="searchInput" placeholder="Search products..." class="search-input">
            <button class="btn btn-primary" onclick="filterProducts()">Search</button>
        </div>
    </div>
    <div class="listings" id="productListings">
        <?php if ($products_result && $products_result->num_rows > 0): ?>
            <?php while($product = $products_result->fetch_assoc()): ?>
                <div class="listing-card" data-name="<?php echo strtolower($product['name']); ?>" data-farm="<?php echo strtolower($product['farm_name']); ?>">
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
            <p>No products available yet. Farmers will add products soon!</p>
        <?php endif; ?>
    </div>
</section>

<!-- Testimonials -->
<section class="testimonials">
    <div class="container">
        <div class="section-title">
            <h2>Success Stories</h2>
            <p>What our farmers are saying</p>
        </div>
        <div class="testimonial-cards">
            <div class="testimonial-card">
                <p>"This platform has helped me connect with local markets I never would have found on my own. My business has grown 40% since joining!"</p>
                <div class="testimonial-author">
                    <div class="author-img"></div>
                    <div>
                        <h4>John Smith</h4>
                        <p>Organic Farmer</p>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <p>"As a small farm owner, finding reliable local suppliers was always a challenge. Now I can easily list my products and get discovered."</p>
                <div class="testimonial-author">
                    <div class="author-img"></div>
                    <div>
                        <h4>Maria Rodriguez</h4>
                        <p>Local Grower</p>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <p>"The process is so simple. I list my available produce and markets contact me. It's eliminated so much legwork from my business."</p>
                <div class="testimonial-author">
                    <div class="author-img"></div>
                    <div>
                        <h4>Thomas Johnson</h4>
                        <p>Local Grower</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Registration/Login Modal -->
<div class="modal" id="authModal">
    <div class="modal-content">
        <span class="close-modal" onclick="closeModal()">&times;</span>
        <div class="modal-tabs">
            <div class="modal-tab active" onclick="switchTab('register')">Create Store</div>
            <div class="modal-tab" onclick="switchTab('login')">Login</div>
        </div>
        
        <?php if (isset($success)): ?>
            <div class="notification success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="notification error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="" class="modal-form active" id="registerForm">
            <input type="hidden" name="register" value="1">
            <div class="form-group">
                <label for="farm_name">Farm Name</label>
                <input type="text" id="farm_name" name="farm_name" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%">Create Store</button>
        </form>
        
        <form method="POST" action="" class="modal-form" id="loginForm">
            <input type="hidden" name="login" value="1">
            <div class="form-group">
                <label for="login_email">Email</label>
                <input type="email" id="login_email" name="email" required>
            </div>
            <div class="form-group">
                <label for="login_password">Password</label>
                <input type="password" id="login_password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%">Login to Store</button>
        </form>
    </div>
</div>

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
// Product search functionality
function filterProducts() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const productCards = document.querySelectorAll('.listing-card');
    
    productCards.forEach(card => {
        const productName = card.getAttribute('data-name');
        const farmName = card.getAttribute('data-farm');
        
        if (productName.includes(searchTerm) || farmName.includes(searchTerm)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}

// Enable search on Enter key
document.getElementById('searchInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        filterProducts();
    }
});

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
    if (event.target == document.getElementById('authModal')) {
        closeModal();
    }
}
</script>

<?php include 'includes/footer.php'; ?>