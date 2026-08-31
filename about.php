<?php
$pageTitle = 'About Us';
require_once 'includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <h1>About Us</h1>
        <p class="breadcrumb"><a href="index.php">Home</a> / About Us</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="about-grid">
            <div class="about-image">
                <?php if (getSetting('about_image')): ?>
                    <img src="uploads/settings/<?= getSetting('about_image') ?>" alt="About Apon Luxury Spa" class="about-img large">
                <?php else: ?>
                    <div class="about-img-placeholder large">
                        <i class="fas fa-spa"></i>
                    </div>
                <?php endif; ?>
            </div>
            <div class="about-content">
                <p class="section-tag"><?= getSetting('about_tag', 'OUR STORY') ?></p>
                <h2 class="section-title"><?= nl2br(getSetting('about_title', 'A Sanctuary for Body<br>Mind & Soul')) ?></h2>
                <p class="about-text"><?= getSetting('about_en') ?></p>
                <p class="about-text"><?= getSetting('about_bn') ?></p>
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
            </div>
        </div>
    </div>
</section>

<section class="section dark-section">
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

<?php require_once 'includes/footer.php'; ?>
