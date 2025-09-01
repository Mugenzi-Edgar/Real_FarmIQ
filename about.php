<?php
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Check if dark mode is enabled
$dark_mode = false;
if (isset($_GET['theme']) && $_GET['theme'] === 'dark') {
    $dark_mode = true;
}

include 'includes/header.php';
?>

<!-- Dark Mode Toggle -->
<div class="theme-toggle">
    <button class="btn btn-outline" onclick="toggleDarkMode()">
        <i class="fas fa-<?php echo $dark_mode ? 'sun' : 'moon'; ?>"></i>
        <?php echo $dark_mode ? 'Light Mode' : 'Dark Mode'; ?>
    </button>
</div>

<!-- Hero Section -->
<section class="hero about-hero">
    <div class="container">
        <h1>About FarmIQ</h1>
        <p>Connecting farmers directly to markets since 2023</p>
    </div>
</section>

<!-- Our Story -->
<section class="about-section <?php echo $dark_mode ? 'dark' : ''; ?>">
    <div class="container">
        <div class="section-title">
            <h2>Our Story</h2>
            <p>How FarmIQ began its journey</p>
        </div>
        <div class="story-content">
            <div class="story-text">
                <p>FarmIQ was founded in 2023 with a simple mission: to bridge the gap between local farmers and markets. We noticed that many small-scale farmers struggled to find consistent buyers for their produce, while markets had difficulty sourcing fresh, local products.</p>
                <p>Our platform was designed to solve this problem by creating a direct connection between farmers and buyers, eliminating middlemen and ensuring fair prices for both parties.</p>
                <p>Today, we're proud to support hundreds of local farmers and help bring fresh, sustainable produce to communities across the region.</p>
            </div>
            <div class="story-image">
                <img src="https://images.unsplash.com/photo-1500937386664-56d1dfef3854?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=400&q=80" alt="Farm field">
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision -->
<section class="mission-section <?php echo $dark_mode ? 'dark' : ''; ?>">
    <div class="container">
        <div class="mission-cards">
            <div class="mission-card">
                <div class="mission-icon">
                    <i class="fas fa-bullseye"></i>
                </div>
                <h3>Our Mission</h3>
                <p>To empower local farmers by connecting them directly with markets, ensuring fair prices and sustainable farming practices.</p>
            </div>
            <div class="mission-card">
                <div class="mission-icon">
                    <i class="fas fa-eye"></i>
                </div>
                <h3>Our Vision</h3>
                <p>A world where every farmer can thrive and every community has access to fresh, locally grown produce.</p>
            </div>
            <div class="mission-card">
                <div class="mission-icon">
                    <i class="fas fa-handshake"></i>
                </div>
                <h3>Our Values</h3>
                <p>Sustainability, transparency, community support, and fair trade practices guide everything we do.</p>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="team-section <?php echo $dark_mode ? 'dark' : ''; ?>">
    <div class="container">
        <div class="section-title">
            <h2>Our Team</h2>
            <p>The people behind FarmIQ</p>
        </div>
        <div class="team-members">
            <div class="team-member">
                <div class="member-image">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&h=300&q=80" alt="Team member">
                </div>
                <h3>John Smith</h3>
                <p class="role">Founder & CEO</p>
                <p>Former agricultural specialist with 15 years of experience in sustainable farming.</p>
            </div>
            <div class="team-member">
                <div class="member-image">
                    <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&h=300&q=80" alt="Team member">
                </div>
                <h3>Maria Rodriguez</h3>
                <p class="role">CTO</p>
                <p>Tech enthusiast with a passion for creating solutions that benefit local communities.</p>
            </div>
            <div class="team-member">
                <div class="member-image">
                    <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&h=300&q=80" alt="Team member">
                </div>
                <h3>David Johnson</h3>
                <p class="role">Head of Farmer Relations</p>
                <p>Works directly with farmers to ensure they get the most out of our platform.</p>
            </div>
        </div>
    </div>
</section>

<!-- Statistics -->
<section class="stats-section <?php echo $dark_mode ? 'dark' : ''; ?>">
    <div class="container">
        <div class="section-title">
            <h2>By The Numbers</h2>
            <p>Our impact in the farming community</p>
        </div>
        <div class="stats-grid">
            <div class="stat-item">
                <h3>250+</h3>
                <p>Active Farmers</p>
            </div>
            <div class="stat-item">
                <h3>1,200+</h3>
                <p>Products Listed</p>
            </div>
            <div class="stat-item">
                <h3>85%</h3>
                <p>Farmer Retention Rate</p>
            </div>
            <div class="stat-item">
                <h3>15,000+</h3>
                <p>Monthly Transactions</p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="testimonials about-testimonials <?php echo $dark_mode ? 'dark' : ''; ?>">
    <div class="container">
        <div class="section-title">
            <h2>What Farmers Say</h2>
            <p>Hear from our community</p>
        </div>
        <div class="testimonial-cards">
            <div class="testimonial-card">
                <p>"FarmIQ has transformed my business. I've connected with markets I never would have found on my own, and my income has increased by 40% since joining."</p>
                <div class="testimonial-author">
                    <div class="author-img"></div>
                    <div>
                        <h4>Sarah Williams</h4>
                        <p>Organic Farmer</p>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <p>"The platform is so easy to use. I can list my products in minutes and focus on what I do best - farming!"</p>
                <div class="testimonial-author">
                    <div class="author-img"></div>
                    <div>
                        <h4>Michael Brown</h4>
                        <p>Local Grower</p>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <p>"As a market manager, finding reliable local suppliers was always challenging. FarmIQ has made it so simple to connect with quality farmers."</p>
                <div class="testimonial-author">
                    <div class="author-img"></div>
                    <div>
                        <h4>Jennifer Lee</h4>
                        <p>Market Manager</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact CTA -->
<section class="contact-cta <?php echo $dark_mode ? 'dark' : ''; ?>">
    <div class="container">
        <h2>Join the FarmIQ Community</h2>
        <p>Whether you're a farmer looking to reach more markets or a buyer seeking fresh local produce, we'd love to have you on board.</p>
        <div class="cta-buttons">
            <a href="index.php" class="btn btn-primary">Get Started</a>
            <a href="#" class="btn btn-outline">Contact Us</a>
        </div>
    </div>
</section>

<script>
function toggleDarkMode() {
    const currentUrl = new URL(window.location.href);
    if (currentUrl.searchParams.get('theme') === 'dark') {
        currentUrl.searchParams.delete('theme');
    } else {
        currentUrl.searchParams.set('theme', 'dark');
    }
    window.location.href = currentUrl.toString();
}

// Apply dark mode styles if enabled
document.addEventListener('DOMContentLoaded', function() {
    <?php if ($dark_mode): ?>
    document.body.classList.add('dark-mode');
    <?php endif; ?>
});
</script>

<?php include 'includes/footer.php'; ?>