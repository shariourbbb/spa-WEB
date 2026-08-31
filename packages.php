<?php
$pageTitle = 'Packages';
require_once 'includes/header.php';
$db = getDB();
$packages = $db->query("SELECT * FROM packages WHERE is_active = 1 ORDER BY is_popular DESC, display_order ASC")->fetchAll();
?>

<section class="page-hero">
    <div class="container">
        <h1>Our Packages</h1>
        <p class="breadcrumb"><a href="index.php">Home</a> / Packages</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <p class="section-tag text-center">CHOOSE YOUR PACKAGE</p>
        <h2 class="section-title text-center">Spa Packages</h2>
        <div class="packages-grid large">
            <?php foreach ($packages as $pkg): ?>
            <div class="package-card <?= $pkg['is_popular'] ? 'popular' : '' ?>">
                <?php if ($pkg['is_popular']): ?>
                    <div class="popular-badge"><i class="fas fa-star"></i> MOST POPULAR</div>
                <?php endif; ?>
                <h3><?= sanitize($pkg['title_en']) ?></h3>
                <p class="package-desc"><?= sanitize($pkg['description_en']) ?></p>
                <p class="package-desc-bn"><?= sanitize($pkg['description_bn']) ?></p>
                <div class="package-price">
                    <?php if ($pkg['original_price']): ?>
                        <span class="original"><?= formatPrice($pkg['original_price']) ?></span>
                    <?php endif; ?>
                    <span class="current"><?= formatPrice($pkg['price']) ?></span>
                </div>
                <ul class="package-features">
                    <?php foreach (explode(',', $pkg['features']) as $f): ?>
                        <li><i class="fas fa-check"></i> <?= trim($f) ?></li>
                    <?php endforeach; ?>
                </ul>
                <a href="booking.php?package=<?= $pkg['id'] ?>" class="btn <?= $pkg['is_popular'] ? 'btn-gold' : 'btn-outline' ?> btn-block">BOOK NOW</a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
