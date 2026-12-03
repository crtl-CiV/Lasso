<?php
if (isset($_POST['delete_testimonial'])) {
    $id = $_POST['testimonial_id'];
    $stmt = $pdo->prepare("DELETE FROM testimonials WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: index.php?page=testimonials&success=deleted");
    exit();
}

if (isset($_POST['submit_testimonial'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];
    $rating = $_POST['rating'];
    
    $stmt = $pdo->prepare("INSERT INTO testimonials (name, email, message, rating) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $email, $message, $rating]);
    header("Location: index.php?page=testimonials&success=added");
    exit();
}

$stmt = $pdo->query("SELECT * FROM testimonials ORDER BY created_at DESC");
$testimonials = $stmt->fetchAll();
?>

<div class="page-header">
    <h1 class="page-title">Customer Testimonials</h1>
    <p class="page-description">What our readers say about our reviews</p>
</div>

<?php if (isset($_GET['success'])): ?>
    <div class="success-message">
        <?php 
        if ($_GET['success'] === 'added') {
            echo 'Testimonial added successfully!';
        } elseif ($_GET['success'] === 'deleted') {
            echo 'Testimonial deleted successfully!';
        }
        ?>
    </div>
<?php endif; ?>

<section class="testimonial-form-section">
    <h2 class="section-title">Share Your Experience</h2>
    <form method="POST" class="testimonial-form">
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" required>
        </div>
        
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>
        
        <div class="form-group">
            <label for="rating">Rating</label>
            <select id="rating" name="rating" required>
                <option value="">Select rating</option>
                <option value="5">5 Stars - Excellent</option>
                <option value="4">4 Stars - Very Good</option>
                <option value="3">3 Stars - Good</option>
                <option value="2">2 Stars - Fair</option>
                <option value="1">1 Star - Poor</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="message">Your Message</label>
            <textarea id="message" name="message" rows="5" required></textarea>
        </div>
        
        <button type="submit" name="submit_testimonial" class="submit-button">Submit</button>
    </form>
</section>

<section class="testimonials-section">
    <h2 class="section-title">All Testimonials</h2>
    <div class="testimonials-grid">
        <?php foreach ($testimonials as $testimonial): ?>
        <div class="testimonial-card">
            <div class="testimonial-header">
                <div class="testimonial-info">
                    <h3 class="testimonial-name"><?php echo htmlspecialchars($testimonial['name']); ?></h3>
                    <p class="testimonial-email"><?php echo htmlspecialchars($testimonial['email']); ?></p>
                </div>
                <div class="testimonial-rating">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <svg class="star <?php echo $i <= $testimonial['rating'] ? 'filled' : ''; ?>" 
                             viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                    <?php endfor; ?>
                </div>
            </div>
            
            <p class="testimonial-message"><?php echo htmlspecialchars($testimonial['message']); ?></p>
            
            <div class="testimonial-footer">
                <span class="testimonial-date">
                    <?php echo date('F j, Y', strtotime($testimonial['created_at'])); ?>
                </span>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="testimonial_id" value="<?php echo $testimonial['id']; ?>">
                    <button type="submit" name="delete_testimonial" class="delete-button" 
                            onclick="return confirm('Are you sure you want to delete this testimonial?')">
                        Delete
                    </button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>