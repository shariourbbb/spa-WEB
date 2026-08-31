<?php
$pageTitle = 'Services';
require_once 'includes/header.php';
$db = getDB();
$services = $db->query("SELECT * FROM services WHERE is_active = 1 ORDER BY display_order ASC")->fetchAll();
?>

<section class="page-hero">
    <div class="container">
        <h1>Our Services</h1>
        <p class="breadcrumb"><a href="index.php">Home</a> / Services</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <p class="section-tag text-center">WHAT WE OFFER</p>
        <h2 class="section-title text-center">Our Premium Spa Services</h2>
        <div class="services-grid large">
            <?php foreach ($services as $service): ?>
            <div class="service-card" data-aos="fade-up">
                <div class="service-icon">
                    <i class="fas <?= $service['icon'] ?>"></i>
                </div>
                <h3><?= sanitize($service['title_en']) ?></h3>
                <p><?= sanitize($service['description_en']) ?></p>
                <p class="service-desc-bn"><?= sanitize($service['description_bn']) ?></p>
                <div class="service-meta">
                    <span><i class="fas fa-clock"></i> <?= $service['duration'] ?></span>
                    <span class="price"><?= formatPrice($service['price']) ?></span>
                </div>
                <a href="booking.php?service=<?= $service['id'] ?>" class="btn btn-gold btn-sm">BOOK NOW <i class="fas fa-arrow-right"></i></a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
