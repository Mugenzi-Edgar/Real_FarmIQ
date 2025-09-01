<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FarmIQ - Connecting Farmers to Markets</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-seedling"></i>
                    <h1>Farm<span>IQ</span></h1>
                </div>
           <nav>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="marketplace.php">Marketplace</a></li>
        <li><a href="about.php">About Us</a></li>
        <li><a href="about.php">How It Works</a></li>
        <li><a href="#">Contact</a></li>
    </ul>
</nav>
                <div class="auth-buttons">
                    <?php if (isset($_SESSION['farmer_id'])): ?>
                        <a href="dashboard.php" class="btn btn-primary">Dashboard</a>
                        <a href="logout.php" class="btn btn-outline">Logout</a>
                    <?php else: ?>
                        <button class="btn btn-primary" onclick="openModal()">Create Store</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>