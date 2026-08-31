<?php
require_once __DIR__ . '/includes/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Languages - Apon Spa Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <div class="admin-layout">
        <?php include 'includes/sidebar.php'; ?>
        <main class="main-content">
            <div class="topbar"><h2>Languages</h2></div>
            <div class="content-card">
                <div style="padding:40px; text-align:center;">
                    <i class="fas fa-language" style="font-size:3rem; color:var(--gold); margin-bottom:15px;"></i>
                    <h3 style="margin-bottom:10px;">Language Management</h3>
                    <p style="color:#999; max-width:500px; margin:0 auto;">The website supports Bengali (বাংলা) and English. Content for both languages is managed through the Settings and Services pages.</p>
                    <div style="margin-top:20px; display:flex; gap:15px; justify-content:center;">
                        <a href="settings.php" class="btn btn-gold"><i class="fas fa-cog"></i> Site Settings</a>
                        <a href="services-manage.php" class="btn btn-outline"><i class="fas fa-concierge-bell"></i> Services</a>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
