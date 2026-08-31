<?php
ob_start();
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/database.php';
$db = getDB();

$message = '';
$messageType = 'success';

// Run additional settings migration - ensure all default settings exist
$check = $db->query("SHOW TABLES LIKE 'settings'")->fetch();
if ($check) {
    $count = $db->query("SELECT COUNT(*) FROM settings")->fetchColumn();
    if ($count < 50) {
        $sqlPath = __DIR__ . '/../database/additional_settings.sql';
        if (file_exists($sqlPath)) {
            $sql = file_get_contents($sqlPath);
            // Remove SQL comments to avoid interference with split
            $sql = preg_replace('/^\s*--.*$/m', '', $sql);
            $sql = trim($sql);
            if ($sql !== '') {
                try { $db->exec($sql); } catch (Exception $e) {
                    error_log("Settings migration failed: " . $e->getMessage());
                }
            }
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tab = $_POST['active_tab'] ?? 'general';
    $uploadError = '';
    
    // Handle file uploads
    $upload_fields = ['site_logo', 'hero_bg', 'about_image'];
    for ($i = 1; $i <= 7; $i++) {
        $upload_fields[] = "facility_{$i}_image";
    }
    foreach ($upload_fields as $field) {
        if (isset($_FILES[$field]) && $_FILES[$field]['error'] === 0) {
            $result = uploadFile($_FILES[$field], 'settings');
            if ($result['success']) {
                // Delete old file to avoid orphan
                $oldFile = $db->query("SELECT setting_value FROM settings WHERE setting_key = " . $db->quote($field))->fetchColumn();
                if ($oldFile) {
                    $oldPath = __DIR__ . '/../uploads/settings/' . $oldFile;
                    if (is_file($oldPath)) @unlink($oldPath);
                }
                $_POST[$field] = $result['filename'];
            } else {
                $uploadError = $field . ': ' . $result['message'];
            }
        } elseif (isset($_FILES[$field]) && $_FILES[$field]['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploadError = $field . ': upload error code ' . $_FILES[$field]['error'];
        }
    }

    foreach ($_POST as $key => $value) {
        if ($key === 'active_tab') continue;
        if (is_array($value)) $value = implode(',', $value);
        $stmt = $db->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
        $stmt->execute([$key, $value]);
    }
    if ($uploadError) {
        $message = 'Settings saved with warnings: ' . $uploadError;
        header("Location: settings.php?tab=$tab&saved=1&warn=" . urlencode($uploadError));
    } else {
        $message = 'Settings saved successfully!';
        header("Location: settings.php?tab=$tab&saved=1");
    }
    exit;
}

$activeTab = $_GET['tab'] ?? 'general';
if (isset($_GET['saved'])) {
    if (isset($_GET['warn'])) {
        $message = 'Settings saved with warnings: ' . htmlspecialchars(urldecode($_GET['warn']));
        $messageType = 'error';
    } else {
        $message = 'Settings saved successfully!';
        $messageType = 'success';
    }
}
if (isset($_GET['error'])) {
    $message = htmlspecialchars(urldecode($_GET['error']));
    $messageType = 'error';
}

$settings = [];
$allSettings = $db->query("SELECT * FROM settings ORDER BY setting_group, setting_key")->fetchAll();
foreach ($allSettings as $s) {
    $settings[$s['setting_key']] = $s['setting_value'];
}

$g = function($key, $default = '') use ($settings) {
    return $settings[$key] ?? $default;
};
$urlSetting = function($key) use ($g) {
    $value = $g($key, '');
    return $value === '#' ? '' : $value;
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Apon Spa Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
    <style>
        .settings-tabs {
            display: flex;
            gap: 5px;
            padding: 20px 30px 0;
            overflow-x: auto;
            flex-wrap: nowrap;
        }
        .settings-tab {
            padding: 10px 18px;
            background: var(--white);
            border: 1px solid #e0e0e0;
            border-bottom: none;
            border-radius: 8px 8px 0 0;
            font-size: 0.8rem;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            white-space: nowrap;
            display: flex;
            align-items: center;
            gap: 6px;
            color: #666;
            text-decoration: none;
        }
        .settings-tab:hover { background: #f9f9f9; color: var(--gold); }
        .settings-tab.active {
            background: var(--white);
            color: var(--gold);
            border-color: var(--gold);
            border-bottom: 2px solid var(--white);
            margin-bottom: -1px;
            font-weight: 600;
        }
        .settings-tab i { font-size: 0.85rem; }
        .settings-panel {
            display: none;
            background: var(--white);
            margin: 0 30px;
            padding: 30px;
            border-radius: 0 var(--radius) var(--radius) var(--radius);
            box-shadow: var(--shadow);
        }
        .settings-panel.active { display: block; }
        .panel-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }
        .panel-header i {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, var(--gold), var(--gold-dark));
            color: var(--dark-bg);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }
        .panel-header h3 {
            font-size: 1.1rem;
            color: var(--dark-bg);
        }
        .panel-header p {
            font-size: 0.8rem;
            color: #999;
        }
        .settings-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .settings-grid.single { grid-template-columns: 1fr; }
        .settings-grid.three { grid-template-columns: 1fr 1fr 1fr; }
        .form-group label i {
            margin-right: 5px;
            color: var(--gold);
            font-size: 0.8rem;
        }
        .settings-divider {
            grid-column: 1 / -1;
            border-top: 1px solid #f0f0f0;
            margin: 10px 0;
        }
        .settings-group-title {
            grid-column: 1 / -1;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--gold);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 10px;
        }
        .image-preview {
            width: 100%;
            max-width: 200px;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #eee;
            margin-top: 8px;
        }
        .color-input {
            width: 50px;
            height: 38px;
            padding: 2px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="admin-layout">
        <?php include 'includes/sidebar.php'; ?>
        <main class="main-content">
            <div class="topbar">
                <h2><i class="fas fa-cog"></i> Settings Management</h2>
                <span style="color:#999; font-size:0.8rem;">Manage all website content from here</span>
            </div>

            <?php if ($message): ?>
                <div id="saveAlert" class="alert <?= $messageType === 'error' ? 'alert-error' : 'alert-success' ?>" style="margin:15px 30px 0; padding:14px 18px; border-radius:8px; font-weight:600; display:flex; align-items:center; gap:8px; animation: slideDown 0.3s ease;">
                    <i class="fas <?= $messageType === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle' ?>"></i> <?= $message ?>
                </div>
                <style>@keyframes slideDown{from{opacity:0;transform:translateY(-10px)} to{opacity:1;transform:translateY(0)}} .alert-success{background:#d4edda;color:#155724;border:1px solid #c3e6cb} .alert-error{background:#f8d7da;color:#721c24;border:1px solid #f5c6cb}</style>
            <?php endif; ?>

            <div class="settings-tabs">
                <a href="?tab=general" class="settings-tab <?= $activeTab === 'general' ? 'active' : '' ?>"><i class="fas fa-cog"></i> General</a>
                <a href="?tab=hero" class="settings-tab <?= $activeTab === 'hero' ? 'active' : '' ?>"><i class="fas fa-image"></i> Hero</a>
                <a href="?tab=about" class="settings-tab <?= $activeTab === 'about' ? 'active' : '' ?>"><i class="fas fa-info-circle"></i> About</a>
                <a href="?tab=features" class="settings-tab <?= $activeTab === 'features' ? 'active' : '' ?>"><i class="fas fa-star"></i> Features</a>
                <a href="?tab=facilities" class="settings-tab <?= $activeTab === 'facilities' ? 'active' : '' ?>"><i class="fas fa-building"></i> Facilities</a>
                <a href="?tab=trust" class="settings-tab <?= $activeTab === 'trust' ? 'active' : '' ?>"><i class="fas fa-shield-alt"></i> Trust Badges</a>
                <a href="?tab=cta" class="settings-tab <?= $activeTab === 'cta' ? 'active' : '' ?>"><i class="fas fa-bullhorn"></i> CTA</a>
                <a href="?tab=contact" class="settings-tab <?= $activeTab === 'contact' ? 'active' : '' ?>"><i class="fas fa-phone"></i> Contact</a>
                <a href="?tab=social" class="settings-tab <?= $activeTab === 'social' ? 'active' : '' ?>"><i class="fas fa-share-alt"></i> Social</a>
                <a href="?tab=hours" class="settings-tab <?= $activeTab === 'hours' ? 'active' : '' ?>"><i class="fas fa-clock"></i> Hours</a>
                <a href="?tab=footer" class="settings-tab <?= $activeTab === 'footer' ? 'active' : '' ?>"><i class="fas fa-shoe-prints"></i> Footer</a>
                <a href="?tab=seo" class="settings-tab <?= $activeTab === 'seo' ? 'active' : '' ?>"><i class="fas fa-search"></i> SEO</a>
            </div>

            <form method="POST" enctype="multipart/form-data" id="settingsForm">
                <input type="hidden" name="active_tab" value="<?= $activeTab ?>">

                <!-- GENERAL TAB -->
                <div class="settings-panel <?= $activeTab === 'general' ? 'active' : '' ?>">
                    <div class="panel-header">
                        <i class="fas fa-cog"></i>
                        <div><h3>General Settings</h3><p>Site name, tagline, and basic configuration</p></div>
                    </div>
                    <div class="settings-grid">
                        <div class="form-group">
                            <label><i class="fas fa-font"></i> Site Name (English)</label>
                            <input type="text" name="site_name_en" value="<?= $g('site_name_en', 'APON Luxury Spa') ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-font"></i> Site Name (Bengali)</label>
                            <input type="text" name="site_name_bn" value="<?= $g('site_name_bn', 'অপন লাক্সারি স্পা') ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-tag"></i> Tagline</label>
                            <input type="text" name="site_tagline" value="<?= $g('site_tagline', 'Relax • Refresh • Rejuvenate') ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-globe"></i> Website URL</label>
                            <input type="text" name="site_url" value="<?= $g('site_url', 'www.aponspa.com') ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-image"></i> Site Logo</label>
                            <input type="file" name="site_logo" accept="image/*">
                            <?php if ($g('site_logo')): ?>
                                <img src="../uploads/settings/<?= $g('site_logo') ?>" class="image-preview">
                            <?php endif; ?>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-calendar"></i> Copyright Text</label>
                            <input type="text" name="footer_copyright" value="<?= $g('footer_copyright', 'All Rights Reserved.') ?>">
                        </div>
                    </div>
                </div>

                <!-- HERO TAB -->
                <div class="settings-panel <?= $activeTab === 'hero' ? 'active' : '' ?>">
                    <div class="panel-header">
                        <i class="fas fa-image"></i>
                        <div><h3>Hero Section</h3><p>Main banner section content and background</p></div>
                    </div>
                    <div class="settings-grid">
                        <div class="form-group">
                            <label><i class="fas fa-badge"></i> Hero Badge Text</label>
                            <input type="text" name="hero_badge" value="<?= $g('hero_badge', 'RELAX. REJUVENATE. RENEW.') ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-heading"></i> Hero Title (Bengali)</label>
                            <input type="text" name="hero_title_bn" value="<?= $g('hero_title_bn', 'আরাম, শান্তি ও বিলাসিতার একটি নিখুঁত অভিজ্ঞতা') ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-heading"></i> Hero Title (English)</label>
                            <input type="text" name="hero_title_en" value="<?= $g('hero_title_en', 'Experience True Relaxation') ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-align-left"></i> Hero Description</label>
                            <input type="text" name="hero_subtitle" value="<?= $g('hero_subtitle', 'Discover the perfect blend of luxury and wellness.') ?>">
                        </div>
<div class="form-group">
                                <label><i class="fas fa-image"></i> Hero Background Image</label>
                                <input type="file" name="hero_bg" accept="image/*">
                                <?php if ($g('hero_bg')): 
                                    $heroBgFile = __DIR__ . '/../uploads/settings/' . $g('hero_bg');
                                    $heroBgVer = is_file($heroBgFile) ? filemtime($heroBgFile) : time();
                                ?>
                                    <img src="../uploads/settings/<?= htmlspecialchars($g('hero_bg')) ?>?v=<?= $heroBgVer ?>" class="image-preview" onerror="this.style.display='none'">
                                    <small style="color:#999;display:block;margin-top:4px;">Current: <?= htmlspecialchars($g('hero_bg')) ?> <?= is_file($heroBgFile) ? '' : '(file missing - re-upload)' ?></small>
                                <?php endif; ?>
                            </div>
                        <div class="form-group">
                            <label><i class="fas fa-phone"></i> Welcome Call Number</label>
                            <input type="text" name="welcome_phone" value="<?= $g('welcome_phone', $g('phone')) ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-comment"></i> Welcome Panel Text (Bengali)</label>
                            <textarea name="welcome_text" rows="2"><?= $g('welcome_text', 'আপনার আরামের জন্য
আমরা সর্বদা প্রস্তুত') ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- ABOUT TAB -->
                <div class="settings-panel <?= $activeTab === 'about' ? 'active' : '' ?>">
                    <div class="panel-header">
                        <i class="fas fa-info-circle"></i>
                        <div><h3>About Section</h3><p>About us content, statistics, and images</p></div>
                    </div>
                    <div class="settings-grid">
                        <div class="form-group">
                            <label><i class="fas fa-tag"></i> Section Tag</label>
                            <input type="text" name="about_tag" value="<?= $g('about_tag', 'ABOUT US') ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-heading"></i> Section Title</label>
                            <input type="text" name="about_title" value="<?= $g('about_title', 'A Sanctuary for Body Mind & Soul') ?>">
                        </div>
                        <div class="form-group" style="grid-column:1/-1;">
                            <label><i class="fas fa-align-left"></i> About Text (English)</label>
                            <textarea name="about_en" rows="3"><?= $g('about_en') ?></textarea>
                        </div>
                        <div class="form-group" style="grid-column:1/-1;">
                            <label><i class="fas fa-align-left"></i> About Text (Bengali)</label>
                            <textarea name="about_bn" rows="3"><?= $g('about_bn') ?></textarea>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-image"></i> About Image</label>
                            <input type="file" name="about_image" accept="image/*">
                            <?php if ($g('about_image')): ?>
                                <img src="../uploads/settings/<?= $g('about_image') ?>" class="image-preview">
                            <?php endif; ?>
                        </div>
                        <div></div>
                        <div class="settings-group-title">Statistics</div>
                        <div class="form-group">
                            <label><i class="fas fa-users"></i> Happy Clients Count</label>
                            <input type="number" name="about_stats_clients" value="<?= $g('about_stats_clients', '5000') ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-concierge-bell"></i> Services Count</label>
                            <input type="number" name="about_stats_services" value="<?= $g('about_stats_services', '50') ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-user-md"></i> Therapists Count</label>
                            <input type="number" name="about_stats_therapists" value="<?= $g('about_stats_therapists', '20') ?>">
                        </div>
                    </div>
                </div>

                <!-- FEATURES TAB -->
                <div class="settings-panel <?= $activeTab === 'features' ? 'active' : '' ?>">
                    <div class="panel-header">
                        <i class="fas fa-star"></i>
                        <div><h3>Features Bar</h3><p>4 feature items below the hero section</p></div>
                    </div>
                    <?php for ($i = 1; $i <= 4; $i++): ?>
                    <div class="settings-grid" style="margin-bottom:20px; padding-bottom:20px; border-bottom:1px solid #f0f0f0;">
                        <div class="settings-group-title">Feature <?= $i ?></div>
                        <div class="form-group">
                            <label><i class="fas fa-icon"></i> Icon (Font Awesome)</label>
                            <input type="text" name="feature_<?= $i ?>_icon" value="<?= $g("feature_{$i}_icon", 'fa-star') ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-heading"></i> Title</label>
                            <input type="text" name="feature_<?= $i ?>_title" value="<?= $g("feature_{$i}_title", '') ?>">
                        </div>
                        <div class="form-group" style="grid-column:1/-1;">
                            <label><i class="fas fa-align-left"></i> Description</label>
                            <input type="text" name="feature_<?= $i ?>_desc" value="<?= $g("feature_{$i}_desc", '') ?>">
                        </div>
                    </div>
                    <?php endfor; ?>
                </div>

                <!-- FACILITIES TAB -->
                <div class="settings-panel <?= $activeTab === 'facilities' ? 'active' : '' ?>">
                    <div class="panel-header">
                        <i class="fas fa-building"></i>
                        <div><h3>Facility Cards</h3><p>7 facility cards shown on homepage</p></div>
                    </div>
                    <?php for ($i = 1; $i <= 7; $i++): ?>
                    <div class="settings-grid" style="margin-bottom:20px; padding-bottom:20px; border-bottom:1px solid #f0f0f0;">
                        <div class="settings-group-title"><i class="fas fa-hashtag"></i> Card <?= $i ?></div>
                        <div class="form-group">
                            <label><i class="fas fa-heading"></i> Title (English)</label>
                            <input type="text" name="facility_<?= $i ?>_title_en" value="<?= $g("facility_{$i}_title_en", '') ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-heading"></i> Title (Bengali)</label>
                            <input type="text" name="facility_<?= $i ?>_title_bn" value="<?= $g("facility_{$i}_title_bn", '') ?>">
                        </div>
                        <div class="form-group" style="grid-column:1/-1;">
                            <label><i class="fas fa-align-left"></i> Description (Bengali)</label>
                            <input type="text" name="facility_<?= $i ?>_desc_bn" value="<?= $g("facility_{$i}_desc_bn", '') ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-icon"></i> Icon (Font Awesome)</label>
                            <input type="text" name="facility_<?= $i ?>_icon" value="<?= $g("facility_{$i}_icon", 'fa-star') ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-image"></i> Card Image</label>
                            <input type="file" name="facility_<?= $i ?>_image" accept="image/jpeg,image/png,image/gif,image/webp">
                            <?php if ($g("facility_{$i}_image")): ?>
                                <img src="../uploads/settings/<?= htmlspecialchars($g("facility_{$i}_image"), ENT_QUOTES, 'UTF-8') ?>" class="image-preview" alt="Facility card <?= $i ?> image">
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endfor; ?>
                </div>

                <!-- TRUST BADGES TAB -->
                <div class="settings-panel <?= $activeTab === 'trust' ? 'active' : '' ?>">
                    <div class="panel-header">
                        <i class="fas fa-shield-alt"></i>
                        <div><h3>Trust Badges</h3><p>4 trust badge items at the bottom section</p></div>
                    </div>
                    <?php for ($i = 1; $i <= 4; $i++): ?>
                    <div class="settings-grid" style="margin-bottom:20px; padding-bottom:20px; border-bottom:1px solid #f0f0f0;">
                        <div class="settings-group-title">Badge <?= $i ?></div>
                        <div class="form-group">
                            <label><i class="fas fa-icon"></i> Icon</label>
                            <input type="text" name="trust_<?= $i ?>_icon" value="<?= $g("trust_{$i}_icon", 'fa-check') ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-heading"></i> Title (Bengali)</label>
                            <input type="text" name="trust_<?= $i ?>_title_bn" value="<?= $g("trust_{$i}_title_bn", '') ?>">
                        </div>
                        <div class="form-group" style="grid-column:1/-1;">
                            <label><i class="fas fa-align-left"></i> Description (English)</label>
                            <input type="text" name="trust_<?= $i ?>_desc_en" value="<?= $g("trust_{$i}_desc_en", '') ?>">
                        </div>
                    </div>
                    <?php endfor; ?>
                </div>

                <!-- CTA TAB -->
                <div class="settings-panel <?= $activeTab === 'cta' ? 'active' : '' ?>">
                    <div class="panel-header">
                        <i class="fas fa-bullhorn"></i>
                        <div><h3>Call To Action</h3><p>Bottom booking CTA section</p></div>
                    </div>
                    <div class="settings-grid">
                        <div class="form-group">
                            <label><i class="fas fa-heading"></i> CTA Title (Bengali)</label>
                            <input type="text" name="cta_title_bn" value="<?= $g('cta_title_bn', 'আজই বুকিং করুন') ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-align-left"></i> CTA Subtitle (Bengali)</label>
                            <input type="text" name="cta_subtitle_bn" value="<?= $g('cta_subtitle_bn', 'আপনার আরাম, আমাদের দায়িত্ব') ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-link"></i> CTA Button URL</label>
                            <input type="text" name="cta_url" value="<?= $g('cta_url', 'booking.php') ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-tag"></i> CTA Button Text</label>
                            <input type="text" name="cta_btn_text" value="<?= $g('cta_btn_text', 'BOOK NOW') ?>">
                        </div>
                    </div>
                </div>

                <!-- CONTACT TAB -->
                <div class="settings-panel <?= $activeTab === 'contact' ? 'active' : '' ?>">
                    <div class="panel-header">
                        <i class="fas fa-phone"></i>
                        <div><h3>Contact Information</h3><p>Phone, email, address and contact details</p></div>
                    </div>
                    <div class="settings-grid">
                        <div class="form-group">
                            <label><i class="fas fa-phone"></i> Phone Number</label>
                            <input type="text" name="phone" value="<?= $g('phone') ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fab fa-whatsapp"></i> WhatsApp Number</label>
                            <input type="text" name="whatsapp" value="<?= $g('whatsapp') ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fab fa-telegram"></i> Telegram Username</label>
                            <input type="text" name="telegram" value="<?= $g('telegram') ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-envelope"></i> Email Address</label>
                            <input type="email" name="email" value="<?= $g('email') ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-map-marker-alt"></i> Address (English)</label>
                            <input type="text" name="address" value="<?= $g('address') ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-map-marker-alt"></i> Address (Bengali)</label>
                            <input type="text" name="address_bn" value="<?= $g('address_bn') ?>">
                        </div>
                    </div>
                </div>

                <!-- SOCIAL TAB -->
                <div class="settings-panel <?= $activeTab === 'social' ? 'active' : '' ?>">
                    <div class="panel-header">
                        <i class="fas fa-share-alt"></i>
                        <div><h3>Social Media</h3><p>Social media links and channel URLs</p></div>
                    </div>
                    <div class="settings-grid">
                        <div class="form-group">
                            <label><i class="fab fa-facebook"></i> Facebook URL</label>
                            <input type="url" name="facebook" value="<?= htmlspecialchars($urlSetting('facebook'), ENT_QUOTES, 'UTF-8') ?>" placeholder="https://facebook.com/aponspa">
                        </div>
                        <div class="form-group">
                            <label><i class="fab fa-instagram"></i> Instagram URL</label>
                            <input type="url" name="instagram" value="<?= htmlspecialchars($urlSetting('instagram'), ENT_QUOTES, 'UTF-8') ?>" placeholder="https://instagram.com/aponspa">
                        </div>
                        <div class="form-group">
                            <label><i class="fab fa-whatsapp"></i> WhatsApp Channel URL</label>
                            <input type="url" name="whatsapp_channel" value="<?= htmlspecialchars($urlSetting('whatsapp_channel'), ENT_QUOTES, 'UTF-8') ?>" placeholder="https://wa.me/channel">
                        </div>
                        <div class="form-group">
                            <label><i class="fab fa-telegram"></i> Telegram Channel URL</label>
                            <input type="url" name="telegram_channel" value="<?= htmlspecialchars($urlSetting('telegram_channel'), ENT_QUOTES, 'UTF-8') ?>" placeholder="https://t.me/aponspa">
                        </div>
                        <div class="form-group">
                            <label><i class="fab fa-youtube"></i> YouTube URL</label>
                            <input type="url" name="youtube" value="<?= htmlspecialchars($urlSetting('youtube'), ENT_QUOTES, 'UTF-8') ?>" placeholder="https://youtube.com/@aponspa">
                        </div>
                        <div class="form-group">
                            <label><i class="fab fa-tiktok"></i> TikTok URL</label>
                            <input type="url" name="tiktok" value="<?= htmlspecialchars($urlSetting('tiktok'), ENT_QUOTES, 'UTF-8') ?>" placeholder="https://tiktok.com/@aponspa">
                        </div>
                    </div>
                </div>

                <!-- HOURS TAB -->
                <div class="settings-panel <?= $activeTab === 'hours' ? 'active' : '' ?>">
                    <div class="panel-header">
                        <i class="fas fa-clock"></i>
                        <div><h3>Opening Hours</h3><p>Business hours display on website</p></div>
                    </div>
                    <div class="settings-grid">
                        <div class="form-group">
                            <label><i class="fas fa-calendar-week"></i> Saturday - Thursday Hours</label>
                            <input type="text" name="saturday_thursday_hours" value="<?= $g('saturday_thursday_hours', '10:00 AM - 10:00 PM') ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-calendar-day"></i> Friday Hours</label>
                            <input type="text" name="friday_hours" value="<?= $g('friday_hours', '02:00 PM - 10:00 PM') ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-calendar-times"></i> Holiday Text</label>
                            <input type="text" name="holiday_text" value="<?= $g('holiday_text', 'Closed on Public Holidays') ?>">
                        </div>
                    </div>
                </div>

                <!-- FOOTER TAB -->
                <div class="settings-panel <?= $activeTab === 'footer' ? 'active' : '' ?>">
                    <div class="panel-header">
                        <i class="fas fa-shoe-prints"></i>
                        <div><h3>Footer Settings</h3><p>Footer description and bottom bar content</p></div>
                    </div>
                    <div class="settings-grid">
                        <div class="form-group" style="grid-column:1/-1;">
                            <label><i class="fas fa-align-left"></i> Footer Description</label>
                            <textarea name="footer_desc" rows="2"><?= $g('footer_desc', 'Relax. Rejuvenate. Renew. Your well-being is our priority.') ?></textarea>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-copyright"></i> Copyright Text</label>
                            <input type="text" name="footer_copyright" value="<?= $g('footer_copyright', 'All Rights Reserved.') ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-globe"></i> Website URL</label>
                            <input type="text" name="footer_website" value="<?= $g('footer_website', 'www.aponspa.com') ?>">
                        </div>
                    </div>
                </div>

                <!-- SEO TAB -->
                <div class="settings-panel <?= $activeTab === 'seo' ? 'active' : '' ?>">
                    <div class="panel-header">
                        <i class="fas fa-search"></i>
                        <div><h3>SEO Settings</h3><p>Search engine optimization meta tags</p></div>
                    </div>
                    <div class="settings-grid single">
                        <div class="form-group">
                            <label><i class="fas fa-heading"></i> Meta Title</label>
                            <input type="text" name="meta_title" value="<?= $g('meta_title', 'APON Luxury Spa - Relax, Refresh, Rejuvenate') ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-align-left"></i> Meta Description</label>
                            <textarea name="meta_description" rows="2"><?= $g('meta_description') ?></textarea>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-tags"></i> Meta Keywords</label>
                            <input type="text" name="meta_keywords" value="<?= $g('meta_keywords') ?>">
                        </div>
                    </div>
                </div>

                <div style="padding: 20px 30px 30px;">
                    <button type="submit" class="btn btn-gold btn-lg" id="saveBtn"><i class="fas fa-save"></i> SAVE ALL SETTINGS</button>
                </div>
            </form>
        </main>
    </div>
    <script src="assets/js/admin.js"></script>
    <script>
    // Force alert visible and auto-scroll to it when ?saved=1
    (function(){
        var alertEl=document.getElementById('saveAlert');
        if(alertEl){
            alertEl.scrollIntoView({behavior:'smooth', block:'center'});
            // Also show browser popup so user definitely sees it
            // alert() is what user expects: "popup ase saved amon type"
            try{ window.alert(alertEl.textContent.trim()); }catch(e){}
            setTimeout(function(){ alertEl.style.opacity='0.9'; },100);
        }
        // Debug URL params
        console.log('settings.php loaded', window.location.search, 'alert:', alertEl ? alertEl.textContent.trim() : 'none');
    })();
    // Ensure SAVE button always submits - fix click not working
    var form=document.getElementById('settingsForm');
    var btn=document.getElementById('saveBtn');
    if(form && btn){
        form.addEventListener('submit', function(e){
            console.log('FORM SUBMIT to', form.action, 'method', form.method);
            btn.disabled=true;
            btn.innerHTML='<i class="fas fa-spinner fa-spin"></i> SAVING...';
            // Allow submit to proceed
        });
        btn.addEventListener('click', function(e){
            console.log('SAVE clicked');
            // If form not submitting due to validation, force submit
            if(!form.checkValidity()){
                console.log('Form invalid', form.reportValidity());
            }
        });
        // Fallback: if user clicks but form has validation error, show it
        form.addEventListener('invalid', function(e){ console.log('invalid field', e.target.name); }, true);
    }
    </script>
</body>
</html>
