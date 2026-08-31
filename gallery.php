<?php
$pageTitle = 'Gallery';
require_once 'includes/header.php';
$db = getDB();
$gallery = $db->query("SELECT * FROM gallery WHERE is_active = 1 ORDER BY display_order ASC")->fetchAll();
$categories = $db->query("SELECT DISTINCT category FROM gallery WHERE is_active = 1")->fetchAll(PDO::FETCH_COLUMN);
?>

<section class="page-hero">
    <div class="container">
        <h1>Gallery</h1>
        <p class="breadcrumb"><a href="index.php">Home</a> / Gallery</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="filter-bar">
            <button class="filter-btn active" data-filter="all">All</button>
            <?php foreach ($categories as $cat): ?>
                <button class="filter-btn" data-filter="<?= $cat ?>"><?= ucfirst($cat) ?></button>
            <?php endforeach; ?>
        </div>

        <div class="gallery-grid">
            <?php foreach ($gallery as $item): ?>
            <div class="gallery-item" data-category="<?= $item['category'] ?>">
                <div class="gallery-img">
                    <img src="uploads/gallery/<?= $item['image'] ?>" alt="<?= sanitize($item['title']) ?>" loading="lazy">
                    <div class="gallery-overlay">
                        <i class="fas fa-expand"></i>
                        <h4><?= sanitize($item['title']) ?></h4>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<div class="lightbox" id="lightbox">
    <button class="lightbox-close">&times;</button>
    <img src="" alt="" id="lightboxImg">
</div>

<?php require_once 'includes/footer.php'; ?>
