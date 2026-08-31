<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/database.php';
$db = getDB();

$subscribers = $db->query("SELECT * FROM subscribers ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscribers - Apon Spa Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <div class="admin-layout">
        <?php include 'includes/sidebar.php'; ?>
        <main class="main-content">
            <div class="topbar">
                <h2>Subscribers</h2>
                <span style="color:#999; font-size:0.85rem;">Total: <?= count($subscribers) ?></span>
            </div>
            <div class="content-card">
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Joined</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($subscribers as $s): ?>
                            <tr>
                                <td><?= htmlspecialchars($s['name'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($s['email']) ?></td>
                                <td><?= htmlspecialchars($s['phone'] ?? '-') ?></td>
                                <td><span class="status-badge status-confirmed"><?= ucfirst($s['type']) ?></span></td>
                                <td><span class="status-badge <?= $s['is_active'] ? 'status-confirmed' : 'status-cancelled' ?>"><?= $s['is_active'] ? 'Active' : 'Inactive' ?></span></td>
                                <td><?= date('d M Y', strtotime($s['created_at'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($subscribers)): ?>
                            <tr><td colspan="6" style="text-align:center; padding:30px; color:#999;">No subscribers yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
    <script src="assets/js/admin.js"></script>
</body>
</html>
