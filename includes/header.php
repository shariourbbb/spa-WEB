<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/database.php';
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$siteName = getSetting('site_name_en', 'APON Luxury Spa');
$siteNameBn = getSetting('site_name_bn', 'অপন লাক্সারি স্পা');
$phone = getSetting('phone', '+880 1911-068484');
$whatsapp = getSetting('whatsapp', '+8801234567890');
$telegram = getSetting('telegram', '@aponspaofficial');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? $siteName ?> - Luxury Spa & Wellness</title>
    <meta name="description" content="<?= getSetting('meta_description', getSetting('hero_subtitle', 'Discover the perfect blend of luxury and wellness')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
</head>
<body>
    <nav class="navbar" id="navbar">
        <div class="container nav-container">
            <a href="index.php" class="logo">
                <?php if (getSetting('site_logo')): ?>
                    <img src="uploads/settings/<?= getSetting('site_logo') ?>" alt="<?= $siteName ?>" class="logo-img">
                <?php else: ?>
                    <i class="fas fa-spa logo-icon"></i>
                <?php endif; ?>
                <div class="logo-text">
                    <span class="logo-name"><?= $siteName ?></span>
                    <span class="logo-sub">LUXURY SPA & WELLNESS</span>
                </div>
            </a>
            <ul class="nav-links" id="navLinks">
                <li><a href="index.php" class="<?= $currentPage === 'index' ? 'active' : '' ?>">HOME</a></li>
                <li><a href="about.php" class="<?= $currentPage === 'about' ? 'active' : '' ?>">ABOUT US</a></li>
                <li><a href="services.php" class="<?= $currentPage === 'services' ? 'active' : '' ?>">SERVICES</a></li>
                <li><a href="packages.php" class="<?= $currentPage === 'packages' ? 'active' : '' ?>">PACKAGES</a></li>
                <li><a href="collections.php" class="<?= $currentPage === 'collections' ? 'active' : '' ?>">COLLECTIONS</a></li>
                <li><a href="contact.php" class="<?= $currentPage === 'contact' ? 'active' : '' ?>">CONTACT</a></li>
            </ul>
            <div class="nav-actions">
                <a href="membership.php" class="btn btn-outline btn-sm"><i class="fas fa-crown"></i> MEMBERSHIP</a>
                <a href="booking.php" class="btn btn-gold btn-sm"><i class="fas fa-calendar-check"></i> BOOK NOW</a>
            </div>
            <button class="mobile-toggle" id="mobileToggle" type="button" aria-label="Toggle navigation" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </nav>
