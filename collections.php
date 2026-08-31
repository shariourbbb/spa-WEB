<?php
$pageTitle = 'Collections';
require_once 'includes/header.php';
$db = getDB();
$profiles = $db->query("SELECT * FROM profiles WHERE is_visible = 1 ORDER BY display_order ASC")->fetchAll();
?>

<section class="page-hero">
    <div class="container">
        <h1>Our Collections</h1>
        <p class="breadcrumb"><a href="index.php">Home</a> / Collections</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <p class="section-tag text-center">MEET OUR TEAM</p>
        <h2 class="section-title text-center">Expert Therapists</h2>

        <div class="filter-bar">
            <button class="filter-btn active" data-filter="all">All</button>
            <button class="filter-btn" data-filter="available">Available Now</button>
            <button class="filter-btn" data-filter="vip">VIP</button>
            <button class="filter-btn" data-filter="new">New</button>
        </div>

        <div class="collections-grid large">
            <?php foreach ($profiles as $profile): ?>
            <div class="collection-card" 
                 data-available="<?= $profile['is_available'] ?>" 
                 data-vip="<?= $profile['is_vip'] ?>"
                 data-new="<?= $profile['is_new'] ?>">
                <div class="card-image">
                    <?php if ($profile['photo']): ?>
                        <?php $photoPath = __DIR__ . '/uploads/profiles/' . $profile['photo']; ?>
                        <img src="uploads/profiles/<?= htmlspecialchars($profile['photo']) ?>?v=<?= is_file($photoPath) ? filemtime($photoPath) : time() ?>" alt="<?= sanitize($profile['name']) ?>">
                    <?php else: ?>
                        <div class="card-placeholder"><i class="fas fa-user"></i></div>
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
                        foreach (array_slice($srvcs, 0, 4) as $s):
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
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
