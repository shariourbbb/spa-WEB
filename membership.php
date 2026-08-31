<?php
$pageTitle = 'Membership';
require_once 'includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <h1>Membership</h1>
        <p class="breadcrumb"><a href="index.php">Home</a> / Membership</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="membership-content">
            <div class="membership-header text-center">
                <p class="section-tag">JOIN OUR PROGRAM</p>
                <h2 class="section-title">Exclusive Membership Benefits</h2>
                <p>Join our membership program and enjoy exclusive benefits, special discounts, and priority booking.</p>
            </div>
            
            <div class="packages-grid">
                <div class="package-card">
                    <h3>Silver Membership</h3>
                    <div class="package-price">
                        <span class="current">৳5,000</span>
                        <span class="period">/year</span>
                    </div>
                    <ul class="package-features">
                        <li><i class="fas fa-check"></i> 10% Discount on All Services</li>
                        <li><i class="fas fa-check"></i> Priority Booking</li>
                        <li><i class="fas fa-check"></i> Birthday Special Offer</li>
                        <li><i class="fas fa-check"></i> Newsletter Updates</li>
                    </ul>
                    <a href="contact.php" class="btn btn-outline btn-block">JOIN NOW</a>
                </div>
                <div class="package-card popular">
                    <div class="popular-badge"><i class="fas fa-star"></i> BEST VALUE</div>
                    <h3>Gold Membership</h3>
                    <div class="package-price">
                        <span class="current">৳12,000</span>
                        <span class="period">/year</span>
                    </div>
                    <ul class="package-features">
                        <li><i class="fas fa-check"></i> 20% Discount on All Services</li>
                        <li><i class="fas fa-check"></i> Priority Booking</li>
                        <li><i class="fas fa-check"></i> Free Birthday Treatment</li>
                        <li><i class="fas fa-check"></i> 1 Free Massage/Month</li>
                        <li><i class="fas fa-check"></i> VIP Lounge Access</li>
                    </ul>
                    <a href="contact.php" class="btn btn-gold btn-block">JOIN NOW</a>
                </div>
                <div class="package-card">
                    <h3>Platinum Membership</h3>
                    <div class="package-price">
                        <span class="current">৳25,000</span>
                        <span class="period">/year</span>
                    </div>
                    <ul class="package-features">
                        <li><i class="fas fa-check"></i> 30% Discount on All Services</li>
                        <li><i class="fas fa-check"></i> VIP Priority Booking</li>
                        <li><i class="fas fa-check"></i> 2 Free Treatments/Month</li>
                        <li><i class="fas fa-check"></i> Exclusive Events Access</li>
                        <li><i class="fas fa-check"></i> Complimentary Products</li>
                        <li><i class="fas fa-check"></i> Personal Therapist</li>
                    </ul>
                    <a href="contact.php" class="btn btn-outline btn-block">JOIN NOW</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
