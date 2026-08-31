<?php
$pageTitle = 'Book Now';
require_once 'includes/header.php';
$db = getDB();
$services = $db->query("SELECT * FROM services WHERE is_active = 1 ORDER BY title_en ASC")->fetchAll();
$profiles = $db->query("SELECT * FROM profiles WHERE is_visible = 1 AND is_available = 1 AND booking_open = 1 ORDER BY display_order ASC")->fetchAll();

$selectedService = $_GET['service'] ?? '';
$selectedProfile = $_GET['profile'] ?? '';
$selectedPackage = $_GET['package'] ?? '';

$success = false;
$bookingId = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $serviceId = intval($_POST['service_id'] ?? 0);
    $profileId = intval($_POST['profile_id'] ?? 0);
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';
    $notes = sanitize($_POST['notes'] ?? '');
    
    if ($name && $phone && $date && $time) {
        $bookingId = generateBookingId();
        $stmt = $db->prepare("INSERT INTO bookings (booking_id, customer_name, customer_phone, customer_email, service_id, profile_id, booking_date, booking_time, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$bookingId, $name, $phone, $email, $serviceId ?: null, $profileId ?: null, $date, $time, $notes]);
        $success = true;
    } else {
        $error = 'Please fill in all required fields.';
    }
}
?>

<section class="page-hero">
    <div class="container">
        <h1>Book Appointment</h1>
        <p class="breadcrumb"><a href="index.php">Home</a> / Booking</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if ($success): ?>
            <div class="booking-success">
                <div class="success-icon"><i class="fas fa-check-circle"></i></div>
                <h2>Booking Confirmed!</h2>
                <p>Your booking ID: <strong><?= $bookingId ?></strong></p>
                <p>We will contact you shortly to confirm your appointment.</p>
                <a href="index.php" class="btn btn-gold">BACK TO HOME</a>
            </div>
        <?php else: ?>
            <div class="booking-form-container">
                <?php if ($error): ?>
                    <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div>
                <?php endif; ?>
                
                <form method="POST" class="booking-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Full Name *</label>
                            <input type="text" name="name" required placeholder="Enter your full name">
                        </div>
                        <div class="form-group">
                            <label>Phone Number *</label>
                            <input type="tel" name="phone" required placeholder="+880...">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" placeholder="your@email.com">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Select Service *</label>
                            <select name="service_id" required>
                                <option value="">Choose a service</option>
                                <?php foreach ($services as $s): ?>
                                    <option value="<?= $s['id'] ?>" <?= $selectedService == $s['id'] ? 'selected' : '' ?>>
                                        <?= sanitize($s['title_en']) ?> - <?= formatPrice($s['price']) ?> (<?= $s['duration'] ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Preferred Therapist</label>
                            <select name="profile_id">
                                <option value="">No preference</option>
                                <?php foreach ($profiles as $p): ?>
                                    <option value="<?= $p['id'] ?>" <?= $selectedProfile == $p['id'] ? 'selected' : '' ?>>
                                        <?= sanitize($p['name']) ?> - <?= sanitize($p['category']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Booking Date *</label>
                            <input type="date" name="date" required min="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="form-group">
                            <label>Preferred Time *</label>
                            <select name="time" required>
                                <option value="">Select time</option>
                                <option value="10:00">10:00 AM</option>
                                <option value="11:00">11:00 AM</option>
                                <option value="12:00">12:00 PM</option>
                                <option value="13:00">1:00 PM</option>
                                <option value="14:00">2:00 PM</option>
                                <option value="15:00">3:00 PM</option>
                                <option value="16:00">4:00 PM</option>
                                <option value="17:00">5:00 PM</option>
                                <option value="18:00">6:00 PM</option>
                                <option value="19:00">7:00 PM</option>
                                <option value="20:00">8:00 PM</option>
                                <option value="21:00">9:00 PM</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Special Requests / Notes</label>
                        <textarea name="notes" rows="3" placeholder="Any special requirements or preferences..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-gold btn-lg btn-block">CONFIRM BOOKING <i class="fas fa-check"></i></button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
