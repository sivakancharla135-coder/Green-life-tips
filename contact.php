<?php
// ============================================
// contact.php - Premium Contact Page (No Emojis)
// ============================================
session_start();
include 'config/db.php';
include 'components/header.php';

$message = '';
$error = '';

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message_text = trim($_POST['message']);
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $inquiry_type = isset($_POST['inquiry_type']) ? $_POST['inquiry_type'] : 'general';
    
    // Validation
    if(empty($name) || empty($email) || empty($subject) || empty($message_text)) {
        $error = 'All fields are required!';
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address!';
    } elseif(strlen($message_text) < 10) {
        $error = 'Message must be at least 10 characters long!';
    } else {
        // In a real application, you would send an email here
        // Also could save to database
        $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, phone, subject, message, inquiry_type) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $subject, $message_text, $inquiry_type]);
        
        $message = 'Thank you for contacting us! We will get back to you within 24-48 hours.';
        // Clear form data
        $name = $email = $phone = $subject = $message_text = '';
        $inquiry_type = 'general';
    }
}

// Get contact statistics for admin
$contactStats = [];
if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
    $stmt = $pdo->query("SELECT COUNT(*) FROM contact_messages");
    $contactStats['total'] = $stmt->fetchColumn();
    
    $stmt = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
    $contactStats['weekly'] = $stmt->fetchColumn();
    
    $stmt = $pdo->query("SELECT inquiry_type, COUNT(*) FROM contact_messages GROUP BY inquiry_type");
    $contactStats['by_type'] = $stmt->fetchAll();
}
?>

<style>
    /* Premium Contact Page Styles */
    .contact-hero {
        background: linear-gradient(135deg, #1b5e20 0%, #2e7d32 50%, #4caf50 100%);
        border-radius: 30px;
        padding: 3rem 2rem;
        margin-bottom: 2rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    
    .contact-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.05) 1px, transparent 1px);
        background-size: 50px 50px;
        animation: moveBackground 30s linear infinite;
    }
    
    @keyframes moveBackground {
        0% { transform: translate(0, 0); }
        100% { transform: translate(50px, 50px); }
    }
    
    .contact-hero-content {
        position: relative;
        z-index: 1;
    }
    
    .contact-title {
        color: white;
        font-size: 2.5rem;
        margin-bottom: 1rem;
    }
    
    .contact-subtitle {
        color: rgba(255,255,255,0.9);
        font-size: 1.1rem;
        max-width: 600px;
        margin: 0 auto;
    }
    
    /* Form Styles */
    .form-premium {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .form-label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: #333;
    }
    
    .form-label span {
        color: #f44336;
    }
    
    .form-control {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s ease;
        box-sizing: border-box;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #2e7d32;
        box-shadow: 0 0 0 3px rgba(46,125,50,0.1);
    }
    
    .form-control.error {
        border-color: #f44336;
    }
    
    textarea.form-control {
        resize: vertical;
        font-family: inherit;
    }
    
    select.form-control {
        background: white;
        cursor: pointer;
    }
    
    .btn-premium {
        display: inline-block;
        padding: 12px 32px;
        background: #2e7d32;
        color: white;
        border: none;
        border-radius: 50px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        width: 100%;
    }
    
    .btn-premium:hover {
        background: #1b5e20;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    /* Info Cards */
    .info-card {
        background: white;
        border-radius: 20px;
        padding: 1.5rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        margin-bottom: 1.5rem;
    }
    
    .info-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.12);
    }
    
    .info-icon {
        font-size: 2rem;
        margin-bottom: 1rem;
    }
    
    .info-title {
        color: #2e7d32;
        font-size: 1.2rem;
        font-weight: bold;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #e8f5e9;
    }
    
    .info-detail {
        margin: 0.8rem 0;
        display: flex;
        align-items: flex-start;
        gap: 0.8rem;
    }
    
    .info-detail-icon {
        font-size: 1.2rem;
        min-width: 24px;
    }
    
    .info-detail-content {
        flex: 1;
    }
    
    .info-detail-label {
        font-weight: 600;
        color: #333;
        margin-bottom: 0.2rem;
    }
    
    .info-detail-value {
        color: #666;
    }
    
    .social-links-premium {
        display: flex;
        gap: 1rem;
        margin-top: 1rem;
        flex-wrap: wrap;
    }
    
    .social-link-premium {
        flex: 1;
        text-align: center;
        padding: 0.8rem;
        background: #f5f5f5;
        border-radius: 12px;
        text-decoration: none;
        color: #2e7d32;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .social-link-premium:hover {
        background: #2e7d32;
        color: white;
        transform: translateY(-3px);
    }
    
    /* Map Container */
    .map-container {
        background: #f5f5f5;
        border-radius: 20px;
        overflow: hidden;
        margin-top: 2rem;
        height: 300px;
        position: relative;
    }
    
    .map-placeholder {
        background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        color: #2e7d32;
    }
    
    /* FAQ Section */
    .faq-section {
        margin-top: 2rem;
    }
    
    .faq-item {
        background: white;
        border-radius: 15px;
        margin-bottom: 1rem;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    
    .faq-question {
        padding: 1rem 1.5rem;
        background: #f9f9f9;
        cursor: pointer;
        font-weight: 600;
        color: #2e7d32;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.3s ease;
    }
    
    .faq-question:hover {
        background: #e8f5e9;
    }
    
    .faq-answer {
        padding: 0 1.5rem;
        max-height: 0;
        overflow: hidden;
        transition: all 0.3s ease;
        color: #666;
        line-height: 1.6;
    }
    
    .faq-item.active .faq-answer {
        padding: 1rem 1.5rem;
        max-height: 200px;
    }
    
    .faq-toggle {
        font-size: 1.2rem;
        transition: transform 0.3s ease;
    }
    
    .faq-item.active .faq-toggle {
        transform: rotate(45deg);
    }
    
    /* Alert Styles */
    .alert {
        padding: 1rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
    }
    
    .alert-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    
    .alert-error {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    
    /* Stats for Admin */
    .admin-stats {
        background: #f9f9f9;
        border-radius: 15px;
        padding: 1rem;
        margin-bottom: 1.5rem;
        display: flex;
        justify-content: space-around;
        flex-wrap: wrap;
        gap: 1rem;
    }
    
    .admin-stat {
        text-align: center;
    }
    
    .admin-stat-number {
        font-size: 1.5rem;
        font-weight: bold;
        color: #2e7d32;
    }
    
    @media (max-width: 768px) {
        .contact-title {
            font-size: 1.8rem;
        }
        
        .social-links-premium {
            flex-direction: column;
        }
    }
</style>

<!-- Hero Section -->
<div class="contact-hero">
    <div class="contact-hero-content">
        <h1 class="contact-title">Contact Us</h1>
        <p class="contact-subtitle">Have questions, suggestions, or just want to say hello? We'd love to hear from you!</p>
    </div>
</div>

<!-- Alert Messages -->
<?php if($message): ?>
    <div class="alert alert-success"><?php echo $message; ?></div>
<?php endif; ?>
<?php if($error): ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
<?php endif; ?>

<!-- Admin Stats (Visible only to admins) -->
<?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin' && !empty($contactStats)): ?>
<div class="admin-stats">
    <div class="admin-stat">
        <div class="admin-stat-number"><?php echo $contactStats['total']; ?></div>
        <div>Total Messages</div>
    </div>
    <div class="admin-stat">
        <div class="admin-stat-number"><?php echo $contactStats['weekly']; ?></div>
        <div>This Week</div>
    </div>
    <?php if(isset($contactStats['by_type'])): ?>
        <div class="admin-stat">
            <div class="admin-stat-number"><?php echo count($contactStats['by_type']); ?></div>
            <div>Inquiry Types</div>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<!-- Main Content Grid -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
    <!-- Contact Form -->
    <div class="form-premium">
        <h2 style="color: #2e7d32; margin-bottom: 1.5rem;">Send us a Message</h2>
        <form method="POST" id="contactForm">
            <div class="form-group">
                <label class="form-label">Full Name <span>*</span></label>
                <input type="text" name="name" class="form-control" value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Email Address <span>*</span></label>
                <input type="email" name="email" class="form-control" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Phone Number (Optional)</label>
                <input type="tel" name="phone" class="form-control" value="<?php echo isset($phone) ? htmlspecialchars($phone) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label class="form-label">Inquiry Type</label>
                <select name="inquiry_type" class="form-control">
                    <option value="general" <?php echo isset($inquiry_type) && $inquiry_type == 'general' ? 'selected' : ''; ?>>General Inquiry</option>
                    <option value="support" <?php echo isset($inquiry_type) && $inquiry_type == 'support' ? 'selected' : ''; ?>>Technical Support</option>
                    <option value="partnership" <?php echo isset($inquiry_type) && $inquiry_type == 'partnership' ? 'selected' : ''; ?>>Partnership Opportunity</option>
                    <option value="feedback" <?php echo isset($inquiry_type) && $inquiry_type == 'feedback' ? 'selected' : ''; ?>>Feedback / Suggestion</option>
                    <option value="volunteer" <?php echo isset($inquiry_type) && $inquiry_type == 'volunteer' ? 'selected' : ''; ?>>Volunteer Interest</option>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Subject <span>*</span></label>
                <input type="text" name="subject" class="form-control" value="<?php echo isset($subject) ? htmlspecialchars($subject) : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Your Message <span>*</span></label>
                <textarea name="message" rows="5" class="form-control" required><?php echo isset($message_text) ? htmlspecialchars($message_text) : ''; ?></textarea>
                <small style="color: #888; margin-top: 0.3rem; display: block;">Minimum 10 characters</small>
            </div>
            
            <button type="submit" class="btn-premium">Send Message</button>
        </form>
    </div>
    
    <!-- Contact Information -->
    <div>
        <!-- Get in Touch -->
        <div class="info-card">
            <div class="info-icon">📍</div>
            <h3 class="info-title">Get in Touch</h3>
            <div class="info-detail">
                <div class="info-detail-icon">🏢</div>
                <div class="info-detail-content">
                    <div class="info-detail-label">Address</div>
                    <div class="info-detail-value">123 Green Street, Eco City, Earth 12345</div>
                </div>
            </div>
            <div class="info-detail">
                <div class="info-detail-icon">📧</div>
                <div class="info-detail-content">
                    <div class="info-detail-label">Email</div>
                    <div class="info-detail-value">hello@ecoproject.com</div>
                </div>
            </div>
            <div class="info-detail">
                <div class="info-detail-icon">📞</div>
                <div class="info-detail-content">
                    <div class="info-detail-label">Phone</div>
                    <div class="info-detail-value">+1 (555) 123-4567</div>
                </div>
            </div>
            <div class="info-detail">
                <div class="info-detail-icon">⏰</div>
                <div class="info-detail-content">
                    <div class="info-detail-label">Response Time</div>
                    <div class="info-detail-value">Within 24-48 hours</div>
                </div>
            </div>
        </div>
        
        <!-- Office Hours -->
        <div class="info-card">
            <div class="info-icon">⏰</div>
            <h3 class="info-title">Office Hours</h3>
            <div class="info-detail">
                <div class="info-detail-icon">🕐</div>
                <div class="info-detail-content">
                    <div class="info-detail-label">Monday - Friday</div>
                    <div class="info-detail-value">9:00 AM - 6:00 PM</div>
                </div>
            </div>
            <div class="info-detail">
                <div class="info-detail-icon">🕐</div>
                <div class="info-detail-content">
                    <div class="info-detail-label">Saturday</div>
                    <div class="info-detail-value">10:00 AM - 2:00 PM</div>
                </div>
            </div>
            <div class="info-detail">
                <div class="info-detail-icon">🚫</div>
                <div class="info-detail-content">
                    <div class="info-detail-label">Sunday</div>
                    <div class="info-detail-value">Closed</div>
                </div>
            </div>
        </div>
        
        <!-- Social Media -->
        <div class="info-card">
            <div class="info-icon">🌐</div>
            <h3 class="info-title">Connect With Us</h3>
            <div class="social-links-premium">
                <a href="#" class="social-link-premium">Facebook</a>
                <a href="#" class="social-link-premium">Twitter</a>
                <a href="#" class="social-link-premium">Instagram</a>
                <a href="#" class="social-link-premium">LinkedIn</a>
            </div>
            <div style="margin-top: 1rem; text-align: center; color: #888; font-size: 0.8rem;">
                Follow us for daily eco tips and updates!
            </div>
        </div>
    </div>
</div>

<!-- Map Location -->
<div class="map-container">
    <div class="map-placeholder">
        <div style="font-size: 3rem; margin-bottom: 0.5rem;">📍</div>
        <div style="font-weight: bold; color: #2e7d32;">Our Location</div>
        <div style="color: #666; font-size: 0.8rem;">123 Green Street, Eco City</div>
        <div style="margin-top: 1rem;">
            <a href="https://maps.google.com" target="_blank" style="color: #2e7d32; text-decoration: none;">View on Google Maps →</a>
        </div>
    </div>
</div>

<!-- FAQ Section -->
<div class="faq-section">
    <h2 style="color: #2e7d32; margin-bottom: 1.5rem; text-align: center;">Frequently Asked Questions</h2>
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
        <div>
            <div class="faq-item">
                <div class="faq-question">
                    <span>How quickly do you respond?</span>
                    <span class="faq-toggle">+</span>
                </div>
                <div class="faq-answer">
                    We typically respond within 24-48 hours during business days. For urgent matters, please call us directly.
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    <span>Can I volunteer with EcoProject?</span>
                    <span class="faq-toggle">+</span>
                </div>
                <div class="faq-answer">
                    Yes! We're always looking for passionate volunteers. Select "Volunteer Interest" in the inquiry type and we'll get back to you with opportunities.
                </div>
            </div>
        </div>
        
        <div>
            <div class="faq-item">
                <div class="faq-question">
                    <span>Do you accept partnership proposals?</span>
                    <span class="faq-toggle">+</span>
                </div>
                <div class="faq-answer">
                    Absolutely! We collaborate with organizations, schools, and businesses that share our mission. Choose "Partnership Opportunity" in the form.
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    <span>How can I report a bug or issue?</span>
                    <span class="faq-toggle">+</span>
                </div>
                <div class="faq-answer">
                    Please use the "Technical Support" option in the inquiry type and provide as much detail as possible about the issue you're experiencing.
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Newsletter Signup -->
<div class="info-card" style="background: linear-gradient(135deg, #e8f5e9, #c8e6c9); text-align: center; margin-top: 2rem;">
    <div style="font-size: 2rem; margin-bottom: 0.5rem;">📧</div>
    <h3 style="color: #2e7d32; margin-bottom: 0.5rem;">Stay Updated</h3>
    <p style="color: #666; margin-bottom: 1rem;">Subscribe to our newsletter for weekly eco tips and updates!</p>
    <form method="POST" action="subscribe.php" style="max-width: 400px; margin: 0 auto;">
        <div style="display: flex; gap: 0.5rem;">
            <input type="email" name="email" placeholder="Your email address" required style="flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 25px;">
            <button type="submit" class="btn-premium" style="width: auto; padding: 10px 20px;">Subscribe</button>
        </div>
    </form>
</div>

<script>
    // FAQ Toggle Functionality
    document.querySelectorAll('.faq-question').forEach(question => {
        question.addEventListener('click', () => {
            const faqItem = question.parentElement;
            faqItem.classList.toggle('active');
        });
    });
    
    // Form validation
    document.getElementById('contactForm').addEventListener('submit', function(e) {
        const message = this.querySelector('textarea[name="message"]');
        if(message.value.length < 10) {
            e.preventDefault();
            alert('Message must be at least 10 characters long.');
            message.classList.add('error');
        } else {
            message.classList.remove('error');
        }
    });
    
    // Remove error class on focus
    document.querySelectorAll('.form-control').forEach(input => {
        input.addEventListener('focus', function() {
            this.classList.remove('error');
        });
    });
</script>

<?php include 'components/footer.php'; ?>