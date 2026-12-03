<?php
$success_message = '';
if (isset($_POST['submit_contact'])) {
    $name = $_POST['contact_name'];
    $email = $_POST['contact_email'];
    $subject = $_POST['contact_subject'];
    $message = $_POST['contact_message'];
    
    $stmt = $pdo->prepare("INSERT INTO contacts (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $email, $subject, $message]);
    
    $success_message = 'Thank you for your message! We will get back to you soon.';
}
?>

<div class="page-header">
    <h1 class="page-title">Contact Us</h1>
    <p class="page-description">Have questions? We'd love to hear from you</p>
</div>

<?php if ($success_message): ?>
    <div class="success-message"><?php echo $success_message; ?></div>
<?php endif; ?>

<section class="contact-section">
    <div class="contact-container">
        <div class="contact-info">
            <h2>Get In Touch</h2>
            <p>Have a question about our reviews? Want to suggest a gadget for us to review? Or just want to say hello? Drop us a message!</p>
            
            <div class="contact-details">
                <div class="contact-item">
                    <svg class="contact-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                    <div>
                        <h3>Email</h3>
                        <p>techverdict@tech.com</p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <svg class="contact-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                    </svg>
                    <div>
                        <h3>Phone</h3>
                        <p>0000 000 0000</p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <svg class="contact-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                    <div>
                        <h3>Location</h3>
                        <p>Tech Verdict HQ</p>
                    </div>
                </div>
            </div>
            
            <div class="social-links">
                <h3>Follow Us</h3>
                <div class="social-icons">
                    <a href="#" class="social-link">Twitter</a>
                    <a href="#" class="social-link">Instagram</a>
                    <a href="#" class="social-link">YouTube</a>
                    <a href="#" class="social-link">Facebook</a>
                </div>
            </div>
        </div>
        
        <div class="contact-form-wrapper">
            <form method="POST" class="contact-form">
                <div class="form-group">
                    <label for="contact_name">Name</label>
                    <input type="text" id="contact_name" name="contact_name" required>
                </div>
                
                <div class="form-group">
                    <label for="contact_email">Email</label>
                    <input type="email" id="contact_email" name="contact_email" required>
                </div>
                
                <div class="form-group">
                    <label for="contact_subject">Subject</label>
                    <input type="text" id="contact_subject" name="contact_subject" required>
                </div>
                
                <div class="form-group">
                    <label for="contact_message">Message</label>
                    <textarea id="contact_message" name="contact_message" rows="6" required></textarea>
                </div>
                
                <button type="submit" name="submit_contact" class="submit-button">Send Message</button>
            </form>
        </div>
    </div>
</section>