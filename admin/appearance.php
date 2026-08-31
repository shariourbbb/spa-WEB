<?php
require_once __DIR__ . '/includes/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appearance - Apon Spa Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <div class="admin-layout">
        <?php include 'includes/sidebar.php'; ?>
        <main class="main-content">
            <div class="topbar"><h2>Appearance</h2></div>
            <div class="content-card">
                <div style="padding:40px; text-align:center;">
                    <i class="fas fa-palette" style="font-size:3rem; color:var(--gold); margin-bottom:15px;"></i>
                    <h3 style="margin-bottom:10px;">Appearance Settings</h3>
                    <p style="color:#999; max-width:500px; margin:0 auto;">Customize the look and feel of your website. Theme colors, logos, and banner images can be managed from the Settings page.</p>
                    <a href="settings.php" class="btn btn-gold" style="margin-top:20px;"><i class="fas fa-cog"></i> Go to Settings</a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
