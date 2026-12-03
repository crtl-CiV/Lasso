<?php
$selected_category = isset($_GET['category']) ? $_GET['category'] : 'all';
?>

<div class="page-header">
    <h1 class="page-title">
        <?php 
        if ($selected_category !== 'all') {
            echo htmlspecialchars($selected_category) . 's';
        } else {
            echo 'All Products';
        }
        ?>
    </h1>
    <p class="page-description">Explore our comprehensive collection of gadget reviews</p>
</div>

<div class="category-filter-section">
    <div class="category-filter-container">
        <label for="categoryFilter" class="filter-label">Filter by Category:</label>
        <select id="categoryFilter" class="category-select">
            <option value="all" <?php echo $selected_category === 'all' ? 'selected' : ''; ?>>All Products</option>
            <option value="Smartphone" <?php echo $selected_category === 'Smartphone' ? 'selected' : ''; ?>>Smartphones</option>
            <option value="Laptop" <?php echo $selected_category === 'Laptop' ? 'selected' : ''; ?>>Laptops</option>
            <option value="Smartwatch" <?php echo $selected_category === 'Smartwatch' ? 'selected' : ''; ?>>Smartwatches</option>
            <option value="Headphones" <?php echo $selected_category === 'Headphones' ? 'selected' : ''; ?>>Headphones</option>
            <option value="Tablet" <?php echo $selected_category === 'Tablet' ? 'selected' : ''; ?>>Tablets</option>
            <option value="Camera" <?php echo $selected_category === 'Camera' ? 'selected' : ''; ?>>Cameras</option>
            <option value="Smart TV" <?php echo $selected_category === 'Smart TV' ? 'selected' : ''; ?>>Smart TVs</option>
            <option value="Ebike" <?php echo $selected_category === 'Ebike' ? 'selected' : ''; ?>>E-bikes</option>
            <option value="Robot Vacuum" <?php echo $selected_category === 'Robot Vacuum' ? 'selected' : ''; ?>>Robot Vacuums</option>
        </select>
    </div>
</div>

<div class="gadgets-grid-container">
    <div class="gadgets-grid" id="gadgetsGrid"></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof renderGadgets === 'function') {
        renderGadgets('gadgetsGrid');
    }
    
    const urlParams = new URLSearchParams(window.location.search);
    const category = urlParams.get('category') || 'all';
    
    setTimeout(function() {
        if (typeof filterGadgetsByCategory === 'function') {
            filterGadgetsByCategory(category);
        }
    }, 100);
    
    const categorySelect = document.getElementById('categoryFilter');
    if (categorySelect) {
        categorySelect.addEventListener('change', function() {
            const selectedCategory = this.value;
            
            if (typeof filterGadgetsByCategory === 'function') {
                filterGadgetsByCategory(selectedCategory);
            }
            
            if (selectedCategory === 'all') {
                window.history.pushState({}, '', 'index.php?page=products');
            } else {
                window.history.pushState({}, '', 'index.php?page=products&category=' + encodeURIComponent(selectedCategory));
            }
            
            const pageTitle = document.querySelector('.page-title');
            if (pageTitle) {
                if (selectedCategory === 'all') {
                    pageTitle.textContent = 'All Products';
                } else {
                    pageTitle.textContent = selectedCategory + 's';
                }
            }
        });
    }
});
</script>