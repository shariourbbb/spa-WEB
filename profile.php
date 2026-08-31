<?php
$pageTitle = 'Profile';
require_once 'includes/header.php';
$db = getDB();

$id = intval($_GET['id'] ?? 0);
$stmt = $db->prepare("SELECT * FROM profiles WHERE id = ?");
$stmt->execute([$id]);
$profile = $stmt->fetch();

if (!$profile) {
    header('Location: collections.php');
    exit;
}

$services = explode(',', $profile['services']);
?>

<section class="page-hero">
    <div class="container">
        <h1><?= sanitize($profile['name']) ?></h1>
        <p class="breadcrumb"><a href="index.php">Home</a> / <a href="collections.php">Collections</a> / <?= sanitize($profile['name']) ?></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="profile-detail">
            <div class="profile-photo">
                <?php if ($profile['photo']): ?>
                    <?php $photoPath = __DIR__ . '/uploads/profiles/' . $profile['photo']; ?>
                    <img src="uploads/profiles/<?= htmlspecialchars($profile['photo']) ?>?v=<?= is_file($photoPath) ? filemtime($photoPath) : time() ?>" alt="<?= sanitize($profile['name']) ?>">
                <?php else: ?>
                    <div class="profile-placeholder"><i class="fas fa-user"></i></div>
                <?php endif; ?>
            </div>
            <div class="profile-info">
                <div class="profile-badges">
                    <?php if ($profile['is_vip']): ?>
                        <span class="badge vip">VIP</span>
                    <?php endif; ?>
                    <?php if ($profile['is_new']): ?>
                        <span class="badge new">NEW</span>
                    <?php endif; ?>
                    <span class="badge <?= $profile['is_available'] ? 'available' : 'unavailable' ?>">
                        <?= $profile['is_available'] ? 'AVAILABLE NOW' : 'UNAVAILABLE' ?>
                    </span>
                </div>
                <h2><?= sanitize($profile['name']) ?></h2>
                <p class="profile-category"><?= sanitize($profile['category']) ?></p>
                
                <div class="profile-meta">
                    <div class="meta-item">
                        <label>Age</label>
                        <span><?= $profile['age'] ?></span>
                    </div>
                    <div class="meta-item">
                        <label>Height</label>
                        <span><?= sanitize($profile['height']) ?></span>
                    </div>
                    <div class="meta-item">
                        <label>Booking</label>
                        <span class="<?= $profile['booking_open'] ? 'text-green' : 'text-red' ?>">
                            <?= $profile['booking_open'] ? 'OPEN' : 'CLOSED' ?>
                        </span>
                    </div>
                </div>

                <div class="profile-desc">
                    <h4>About</h4>
                    <p><?= sanitize($profile['description']) ?></p>
                </div>

                <div class="profile-services">
                    <h4>Services</h4>
                    <div class="tags">
                        <?php foreach ($services as $s): ?>
                            <span class="tag"><?= trim($s) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="profile-actions">
                    <?php if ($profile['booking_open'] && $profile['is_available']): ?>
                        <a href="booking.php?profile=<?= $profile['id'] ?>" class="btn btn-gold btn-lg">
                            <i class="fas fa-calendar"></i> BOOK NOW
                        </a>
                    <?php else: ?>
                        <span class="btn btn-disabled btn-lg">BOOKING CURRENTLY CLOSED</span>
                    <?php endif; ?>
                    <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $whatsapp) ?>?text=Hi, I'm interested in booking with <?= urlencode($profile['name']) ?>" target="_blank" class="btn btn-outline btn-lg">
                        <i class="fab fa-whatsapp"></i> WHATSAPP
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
