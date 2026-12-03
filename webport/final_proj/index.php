<?php
require_once 'db_config.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

$allowed_pages = ['home', 'about', 'contact', 'products', 'testimonials'];

if (!in_array($page, $allowed_pages)) {
    $page = 'home';
}

$page_file = 'pages/' . $page . '.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - Gadget Reviews</title>
    <meta name="description" content="Comprehensive gadget reviews featuring smartphones, laptops, smartwatches, headphones, tablets, and cameras. Expert ratings and in-depth analysis of the latest tech.">
    <meta name="author" content="Tech Review Portfolio">
    <meta name="keywords" content="gadget reviews, tech reviews, smartphone reviews, laptop reviews, tech portfolio">
    
    <meta property="og:title" content="Tech Review Portfolio - Expert Gadget Reviews">
    <meta property="og:description" content="Comprehensive gadget reviews with expert ratings and in-depth analysis of the latest tech devices.">
    <meta property="og:type" content="website">
    
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-left">
            <a href="index.php" class="logo-link">
                <img src="images/logo.png" alt="TechVerdict Logo" class="logo">
            </a>
            <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu">
                <span class="hamburger"></span>
                <span class="hamburger"></span>
                <span class="hamburger"></span>
            </button>
            
            <div class="nav-menu" id="navMenu">
                <a href="index.php?page=home" class="nav-link <?php echo $page === 'home' ? 'active' : ''; ?>">Home</a>
                <a href="index.php?page=products" class="nav-link <?php echo $page === 'products' ? 'active' : ''; ?>">Products</a>
                <a href="index.php?page=testimonials" class="nav-link <?php echo $page === 'testimonials' ? 'active' : ''; ?>">Testimonials</a>
                <a href="index.php?page=about" class="nav-link <?php echo $page === 'about' ? 'active' : ''; ?>">About</a>
                <a href="index.php?page=contact" class="nav-link <?php echo $page === 'contact' ? 'active' : ''; ?>">Contact</a>
            </div>
        </div>
        
        <div class="search-container">
            <input type="text" class="search-input" placeholder="Search gadgets..." id="searchInput">
            <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.35-4.35"></path>
            </svg>
        </div>
    </nav>

    <main class="main-content">
        <?php
        if (file_exists($page_file)) {
            include $page_file;
        } else {
            echo '<div class="error-message">Page not found!</div>';
        }
        ?>
    </main>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>Follow Us</h3>
                <p>Twitter | Instagram | YouTube</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> All rights reserved.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>