<?php
$pageTitle = 'Home';
require_once 'includes/header.php';

$db = getDB();
$services = $db->query("SELECT * FROM services WHERE is_active = 1 ORDER BY display_order ASC LIMIT 6")->fetchAll();
$profiles = $db->query("SELECT * FROM profiles WHERE is_visible = 1 ORDER BY display_order ASC LIMIT 6")->fetchAll();
$packages = $db->query("SELECT * FROM packages WHERE is_active = 1 ORDER BY is_popular DESC, display_order ASC LIMIT 3")->fetchAll();
$gallery = $db->query("SELECT * FROM gallery WHERE is_active = 1 ORDER BY display_order ASC LIMIT 6")->fetchAll();
?>

<section class="hero">
    <div class="hero-bg"></div>
    <div class="container hero-content">
        <div class="hero-left">
            <p class="hero-tagline"><?= getSetting('hero_badge', getSetting('site_tagline')) ?></p>
            <h1 class="hero-title">
                <?= htmlspecialchars(getSetting('hero_title_bn', 'আরাম, শান্তি ও বিলাসিতার একটি নিখুঁত অভিজ্ঞতা'), ENT_QUOTES, 'UTF-8') ?>
            </h1>
            <div class="hero-features-row">
                <div class="hero-feat">
                    <div class="hero-feat-icon"><i class="fas fa-shield-alt"></i></div>
                    <span>পরিচিত<br>পরিবেশ</span>
                </div>
                <div class="hero-feat">
                    <div class="hero-feat-icon"><i class="fas fa-lock"></i></div>
                    <span>নিরাপত্তা ও<br>গোপনীয়তা</span>
                </div>
                <div class="hero-feat">
                    <div class="hero-feat-icon"><i class="fas fa-user-md"></i></div>
                    <span>প্রফেশনাল<br>থেরাপিস্ট</span>
                </div>
                <div class="hero-feat">
                    <div class="hero-feat-icon"><i class="fas fa-spa"></i></div>
                    <span>প্রিমিয়াম<br>ওয়েলনেস সেবা</span>
                </div>
            </div>
        </div>
        <div class="hero-right">
            <div class="hero-image-shape">
                <div class="hero-image-inner">
                    <?php if (getSetting('hero_bg')): ?>
                        <img src="uploads/settings/<?= getSetting('hero_bg') ?>" alt="Apon Luxury Spa" class="hero-img">
                    <?php else: ?>
                        <div class="hero-img-placeholder"><i class="fas fa-spa"></i></div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="hero-welcome-panel">
                <p class="welcome-tag">WELCOME TO</p>
                <h2 class="welcome-title"><?= getSetting('site_name_en', 'Apon Luxury Spa') ?></h2>
                <p class="welcome-text"><?= nl2br(getSetting('welcome_text', 'আপনার আরামের জন্য<br>আমরা সর্বদা প্রস্তুত')) ?></p>
                <a href="tel:<?= preg_replace('/[^0-9+]/', '', $phone) ?>" class="welcome-call">
                    <i class="fas fa-phone-alt"></i>
                    <div>
                        <small>বুকিং করতে কল করুন</small>
                        <strong><?= $phone ?></strong>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="features-bar">
    <div class="container">
        <div class="features-grid">
            <?php for ($i = 1; $i <= 4; $i++): ?>
            <div class="feature-item">
                <i class="fas <?= getSetting("feature_{$i}_icon", 'fa-star') ?>"></i>
                <h4><?= getSetting("feature_{$i}_title", '') ?></h4>
                <p><?= getSetting("feature_{$i}_desc", '') ?></p>
            </div>
            <?php endfor; ?>
        </div>
    </div>
</section>

<section class="facilities-section">
    <div class="container">
        <div class="facilities-grid">
            <?php for ($i = 1; $i <= 7; $i++): ?>
            <div class="facility-card">
                <div class="facility-img">
                    <?php if (getSetting("facility_{$i}_image")): ?>
                        <img src="uploads/settings/<?= htmlspecialchars(getSetting("facility_{$i}_image"), ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars(getSetting("facility_{$i}_title_en", 'Facility'), ENT_QUOTES, 'UTF-8') ?>">
                    <?php else: ?>
                        <i class="fas <?= getSetting("facility_{$i}_icon", 'fa-star') ?>"></i>
                    <?php endif; ?>
                </div>
                <span class="facility-badge"><i class="fas <?= getSetting("facility_{$i}_icon", 'fa-star') ?>"></i> <?= getSetting("facility_{$i}_title_en", '') ?></span>
                <h4><?= getSetting("facility_{$i}_title_bn", '') ?></h4>
                <p><?= getSetting("facility_{$i}_desc_bn", '') ?></p>
            </div>
            <?php endfor; ?>
        </div>
    </div>
</section>

<section class="section about-preview">
    <div class="container">
        <div class="about-grid">
            <div class="about-image">
                <?php if (getSetting('about_image')): ?>
                    <img src="uploads/settings/<?= getSetting('about_image') ?>" alt="About Apon Luxury Spa" class="about-img">
                <?php else: ?>
                    <div class="about-img-placeholder">
                        <i class="fas fa-spa"></i>
                    </div>
                <?php endif; ?>
                <div class="about-badge">
                    <span class="badge-number"><?= date('Y') - 2015 ?>+</span>
                    <span class="badge-text">Years Experience</span>
                </div>
            </div>
            <div class="about-content">
                <p class="section-tag"><?= getSetting('about_tag', 'ABOUT US') ?></p>
                <h2 class="section-title"><?= nl2br(getSetting('about_title', 'A Sanctuary for Body<br>Mind & Soul')) ?></h2>
                <p class="about-text"><?= getSetting('about_en') ?></p>
                <div class="about-stats">
                    <div class="stat">
                        <span class="stat-number" data-count="<?= getSetting('about_stats_clients', '5000') ?>">0</span>+
                        <span class="stat-label">Happy Clients</span>
                    </div>
                    <div class="stat">
                        <span class="stat-number" data-count="<?= getSetting('about_stats_services', '50') ?>">0</span>+
                        <span class="stat-label">Services</span>
                    </div>
                    <div class="stat">
                        <span class="stat-number" data-count="<?= getSetting('about_stats_therapists', '20') ?>">0</span>+
                        <span class="stat-label">Therapists</span>
                    </div>
                </div>
                <a href="about.php" class="btn btn-gold">DISCOVER MORE <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

<section class="section services-section dark-section">
    <div class="container">
        <p class="section-tag text-center">OUR SERVICES</p>
        <h2 class="section-title text-center">Our Premium Spa Services</h2>
        <div class="services-grid">
            <?php foreach ($services as $service): ?>
            <div class="service-card" data-aos="fade-up">
                <div class="service-icon">
                    <i class="fas <?= $service['icon'] ?>"></i>
                </div>
                <h3><?= sanitize($service['title_en']) ?></h3>
                <p><?= sanitize($service['description_en']) ?></p>
                <div class="service-meta">
                    <span><i class="fas fa-clock"></i> <?= $service['duration'] ?></span>
                    <span class="price"><?= formatPrice($service['price']) ?></span>
                </div>
                <a href="booking.php?service=<?= $service['id'] ?>" class="btn btn-outline btn-sm">BOOK NOW</a>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="services.php" class="btn btn-gold">VIEW ALL SERVICES <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<section class="section collections-preview">
    <div class="container">
        <p class="section-tag text-center">OUR COLLECTIONS</p>
        <h2 class="section-title text-center">Meet Our Expert Therapists</h2>
        <div class="collections-grid">
            <?php foreach ($profiles as $profile): ?>
            <div class="collection-card">
                <div class="card-image">
                    <?php if ($profile['photo']): ?>
                        <img src="uploads/profiles/<?= $profile['photo'] ?>" alt="<?= sanitize($profile['name']) ?>">
                    <?php else: ?>
                        <div class="card-placeholder">
                            <i class="fas fa-user"></i>
                        </div>
                    <?php endif; ?>
                    <?php if ($profile['is_vip']): ?>
                        <span class="badge vip">VIP</span>
                    <?php endif; ?>
                    <?php if ($profile['is_new']): ?>
                        <span class="badge new">NEW</span>
                    <?php endif; ?>
                    <span class="badge <?= $profile['is_available'] ? 'available' : 'unavailable' ?>">
                        <i class="fas fa-circle"></i> <?= $profile['is_available'] ? 'AVAILABLE NOW' : 'UNAVAILABLE' ?>
                    </span>
                </div>
                <div class="card-info">
                    <h3><?= sanitize($profile['name']) ?></h3>
                    <p class="card-category"><?= sanitize($profile['category']) ?></p>
                    <div class="card-meta">
                        <span>Age: <?= $profile['age'] ?></span>
                        <span>Height: <?= sanitize($profile['height']) ?></span>
                        <span>Booking: <span class="<?= $profile['booking_open'] ? 'text-green' : 'text-red' ?>"><?= $profile['booking_open'] ? 'OPEN' : 'CLOSED' ?></span></span>
                    </div>
                    <div class="card-services">
                        <?php
                        $srvcs = explode(',', $profile['services']);
                        foreach (array_slice($srvcs, 0, 3) as $s):
                        ?>
                            <span class="tag"><?= trim($s) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <div class="card-actions">
                        <a href="profile.php?id=<?= $profile['id'] ?>" class="btn btn-outline btn-sm"><i class="fas fa-eye"></i> VIEW PROFILE</a>
                        <?php if ($profile['booking_open'] && $profile['is_available']): ?>
                            <a href="booking.php?profile=<?= $profile['id'] ?>" class="btn btn-gold btn-sm"><i class="fas fa-calendar"></i> BOOK NOW</a>
                        <?php else: ?>
                            <span class="btn btn-disabled btn-sm">BOOKING CLOSED</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="collections.php" class="btn btn-gold">VIEW ALL <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<section class="section packages-section">
    <div class="container">
        <p class="section-tag text-center">OUR PACKAGES</p>
        <h2 class="section-title text-center">Choose Your Perfect Package</h2>
        <div class="packages-grid">
            <?php foreach ($packages as $pkg): ?>
            <div class="package-card <?= $pkg['is_popular'] ? 'popular' : '' ?>">
                <?php if ($pkg['is_popular']): ?>
                    <div class="popular-badge"><i class="fas fa-star"></i> MOST POPULAR</div>
                <?php endif; ?>
                <h3><?= sanitize($pkg['title_en']) ?></h3>
                <p class="package-desc"><?= sanitize($pkg['description_en']) ?></p>
                <div class="package-price">
                    <?php if ($pkg['original_price']): ?>
                        <span class="original"><?= formatPrice($pkg['original_price']) ?></span>
                    <?php endif; ?>
                    <span class="current"><?= formatPrice($pkg['price']) ?></span>
                </div>
                <ul class="package-features">
                    <?php
                    $features = explode(',', $pkg['features']);
                    foreach ($features as $f):
                    ?>
                        <li><i class="fas fa-check"></i> <?= trim($f) ?></li>
                    <?php endforeach; ?>
                </ul>
                <a href="booking.php?package=<?= $pkg['id'] ?>" class="btn <?= $pkg['is_popular'] ? 'btn-gold' : 'btn-outline' ?> btn-block">BOOK NOW</a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section trust-section dark-section">
    <div class="container">
        <div class="trust-grid">
            <?php for ($i = 1; $i <= 4; $i++): ?>
            <div class="trust-item">
                <i class="fas <?= getSetting("trust_{$i}_icon", 'fa-check') ?>"></i>
                <div>
                    <h4><?= getSetting("trust_{$i}_desc_en", '') ?></h4>
                    <p><?= getSetting("trust_{$i}_title_bn", '') ?></p>
                </div>
            </div>
            <?php endfor; ?>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2><?= getSetting('cta_title_bn', 'Book Your Appointment Today') ?></h2>
            <p><?= getSetting('cta_subtitle_bn', 'আপনার আরাম, আমাদের দায়িত্ব') ?></p>
            <a href="<?= getSetting('cta_url', 'booking.php') ?>" class="btn btn-gold btn-lg"><?= getSetting('cta_btn_text', 'BOOK NOW') ?> <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<section class="section gallery-preview-section">
    <div class="container">
        <p class="section-tag text-center">OUR GALLERY</p>
        <h2 class="section-title text-center">A Glimpse Into Apon Spa</h2>
        <?php if ($gallery): ?>
            <div class="gallery-grid gallery-preview-grid">
                <?php foreach ($gallery as $item): ?>
                <a href="gallery.php" class="gallery-item">
                    <div class="gallery-img">
                        <img src="uploads/gallery/<?= htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= sanitize($item['title']) ?>" loading="lazy">
                        <div class="gallery-overlay">
                            <i class="fas fa-expand"></i>
                            <h4><?= sanitize($item['title']) ?></h4>
                        </div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <div class="text-center mt-4">
            <a href="gallery.php" class="btn btn-gold">VIEW FULL GALLERY <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
