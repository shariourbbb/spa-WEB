<?php
$pageTitle = 'Contact';
require_once 'includes/header.php';
$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');
    
    if ($name && $email && $message) {
        $success = true;
    } else {
        $error = 'Please fill in all required fields.';
    }
}
?>

<section class="page-hero">
    <div class="container">
        <h1>Contact Us</h1>
        <p class="breadcrumb"><a href="index.php">Home</a> / Contact</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="contact-grid">
            <div class="contact-info">
                <h2>Get in Touch</h2>
                <p>We'd love to hear from you. Reach out to us for bookings or inquiries.</p>
                
                <div class="contact-items">
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <h4>Address</h4>
                            <p><?= getSetting('address') ?></p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <h4>Phone</h4>
                            <p><?= $phone ?></p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <h4>Email</h4>
                            <p><?= getSetting('email') ?></p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fab fa-whatsapp"></i>
                        <div>
                            <h4>WhatsApp</h4>
                            <p><?= $whatsapp ?></p>
                        </div>
                    </div>
                </div>

                <div class="contact-social">
                    <a href="<?= getSetting('facebook', '#') ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="<?= getSetting('instagram', '#') ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $whatsapp) ?>" target="_blank"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>

            <div class="contact-form-wrap">
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> Thank you! Your message has been sent successfully.
                    </div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> <?= $error ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" class="contact-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Your Name *</label>
                            <input type="text" name="name" required placeholder="Enter your name">
                        </div>
                        <div class="form-group">
                            <label>Email Address *</label>
                            <input type="email" name="email" required placeholder="Enter your email">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="tel" name="phone" placeholder="Enter your phone">
                        </div>
                        <div class="form-group">
                            <label>Subject</label>
                            <input type="text" name="subject" placeholder="Subject">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Message *</label>
                        <textarea name="message" rows="5" required placeholder="Your message..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-gold">SEND MESSAGE <i class="fas fa-paper-plane"></i></button>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="section dark-section">
    <div class="container text-center">
        <h3>Opening Hours</h3>
        <div class="hours-display">
            <div class="hour-item">
                <i class="fas fa-clock"></i>
                <span>Saturday - Thursday</span>
                <strong><?= getSetting('saturday_thursday_hours', '10:00 AM - 10:00 PM') ?></strong>
            </div>
            <div class="hour-item">
                <i class="fas fa-clock"></i>
                <span>Friday</span>
                <strong><?= getSetting('friday_hours', '02:00 PM - 10:00 PM') ?></strong>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
