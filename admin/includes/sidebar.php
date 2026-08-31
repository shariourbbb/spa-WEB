<?php
if (!isset($currentPage)) {
    $currentPage = basename($_SERVER['PHP_SELF'], '.php');
}
?>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-spa"></i>
        <div>
            <span class="sidebar-logo-name">APON</span>
            <span class="sidebar-logo-sub">ADMIN PANEL</span>
        </div>
    </div>
    <nav class="sidebar-nav">
        <a href="dashboard.php" class="<?= $currentPage === 'dashboard' ? 'active' : '' ?>">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
        <a href="collections.php" class="<?= $currentPage === 'collections' ? 'active' : '' ?>">
            <i class="fas fa-users"></i> Collection
        </a>
        <a href="add-profile.php" class="<?= $currentPage === 'add-profile' ? 'active' : '' ?>">
            <i class="fas fa-plus-circle"></i> Add New Profile
        </a>
        <a href="bookings.php" class="<?= $currentPage === 'bookings' ? 'active' : '' ?>">
            <i class="fas fa-calendar"></i> Bookings
        </a>
        <a href="services-manage.php" class="<?= $currentPage === 'services-manage' ? 'active' : '' ?>">
            <i class="fas fa-concierge-bell"></i> Services
        </a>
        <a href="gallery.php" class="<?= $currentPage === 'gallery' ? 'active' : '' ?>">
            <i class="fas fa-images"></i> Gallery
        </a>
        <a href="subscribers.php" class="<?= $currentPage === 'subscribers' ? 'active' : '' ?>">
            <i class="fas fa-envelope"></i> Subscribers
        </a>
        <a href="settings.php" class="<?= $currentPage === 'settings' ? 'active' : '' ?>">
            <i class="fas fa-cog"></i> Settings
        </a>
        <a href="appearance.php" class="<?= $currentPage === 'appearance' ? 'active' : '' ?>">
            <i class="fas fa-palette"></i> Appearance
        </a>
        <a href="languages.php" class="<?= $currentPage === 'languages' ? 'active' : '' ?>">
            <i class="fas fa-language"></i> Languages
        </a>
        <a href="users.php" class="<?= $currentPage === 'users' ? 'active' : '' ?>">
            <i class="fas fa-user-cog"></i> Users
        </a>
        <div class="sidebar-divider"></div>
        <a href="../index.php" target="_blank"><i class="fas fa-globe"></i> View Website</a>
        <a href="logout.php" class="text-red"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
</aside>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<button class="sidebar-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
