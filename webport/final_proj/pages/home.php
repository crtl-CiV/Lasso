<?php
$testimonials_count = $pdo->query("SELECT COUNT(*) FROM testimonials")->fetchColumn();
?>

<header class="hero">
    <div class="hero-background"></div>
    <div class="hero-content">
        <h1 class="hero-title">TechVerdict</h1>
        <p class="hero-description">
        Expert Analysis. Decisive Ratings. Your Tech, Judged.
        </p>
        <div class="hero-cta">
            <a href="index.php?page=products" class="cta-button">View All Reviews</a>
        </div>
    </div>
</header>

<section class="featured-section">
    <div class="section-header">
        <h2 class="section-title">Featured Reviews</h2>
        <p class="section-description">Our top-rated gadgets this month</p>
    </div>
    
    <div class="gadgets-grid-container">
        <div class="gadgets-grid" id="featuredGrid"></div>
    </div>
</section>

<section class="stats-section">
    <div class="stats-grid">
        <div class="stat-card">
            <h3 class="stat-number" id="gadgetCount">6</h3>
            <p class="stat-label">Gadgets Reviewed</p>
        </div>
        <div class="stat-card">
            <h3 class="stat-number"><?php echo $testimonials_count; ?></h3>
            <p class="stat-label">Happy Customers</p>
        </div>
        <div class="stat-card">
            <h3 class="stat-number">100+</h3>
            <p class="stat-label">Hours of Testing</p>
        </div>
    </div>
</section>

<script>

document.addEventListener('DOMContentLoaded', function() {

    const gadgetCountElement = document.getElementById('gadgetCount');
    if (gadgetCountElement && typeof gadgets !== 'undefined') {
        gadgetCountElement.textContent = gadgets.length;
    }
});
</script>