<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/database.php';
$db = getDB();

$stats = [
    'profiles' => $db->query("SELECT COUNT(*) FROM profiles")->fetchColumn(),
    'services' => $db->query("SELECT COUNT(*) FROM services")->fetchColumn(),
    'bookings' => $db->query("SELECT COUNT(*) FROM bookings")->fetchColumn(),
    'pending' => $db->query("SELECT COUNT(*) FROM bookings WHERE status = 'pending'")->fetchColumn(),
    'confirmed' => $db->query("SELECT COUNT(*) FROM bookings WHERE status = 'confirmed'")->fetchColumn(),
    'subscribers' => $db->query("SELECT COUNT(*) FROM subscribers")->fetchColumn(),
];

$recentBookings = $db->query("SELECT * FROM bookings ORDER BY created_at DESC LIMIT 10")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Apon Spa Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <div class="admin-layout">
        <?php include 'includes/sidebar.php'; ?>
        <main class="main-content">
            <div class="topbar">
                <h2>Dashboard</h2>
                <div class="topbar-right">
                    <span>Welcome, <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></span>
                    <a href="logout.php" class="btn btn-sm btn-outline"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background: rgba(200,168,82,0.15); color: var(--gold);"><i class="fas fa-users"></i></div>
                    <div class="stat-info">
                        <h3><?= $stats['profiles'] ?></h3>
                        <p>Therapists</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: rgba(39,174,96,0.15); color: #27ae60;"><i class="fas fa-concierge-bell"></i></div>
                    <div class="stat-info">
                        <h3><?= $stats['services'] ?></h3>
                        <p>Services</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: rgba(52,152,219,0.15); color: #3498db;"><i class="fas fa-calendar-check"></i></div>
                    <div class="stat-info">
                        <h3><?= $stats['bookings'] ?></h3>
                        <p>Total Bookings</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: rgba(231,76,60,0.15); color: #e74c3c;"><i class="fas fa-clock"></i></div>
                    <div class="stat-info">
                        <h3><?= $stats['pending'] ?></h3>
                        <p>Pending</p>
                    </div>
                </div>
            </div>

            <div class="content-card">
                <div class="card-header">
                    <h3>Recent Bookings</h3>
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Customer</th>
                                <th>Phone</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentBookings as $b): ?>
                            <tr>
                                <td><strong><?= $b['booking_id'] ?></strong></td>
                                <td><?= htmlspecialchars($b['customer_name']) ?></td>
                                <td><?= htmlspecialchars($b['customer_phone']) ?></td>
                                <td><?= $b['booking_date'] ?></td>
                                <td><?= date('h:i A', strtotime($b['booking_time'])) ?></td>
                                <td>
                                    <span class="status-badge status-<?= $b['status'] ?>">
                                        <?= ucfirst($b['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <select class="status-select" data-id="<?= $b['id'] ?>">
                                        <option value="pending" <?= $b['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="confirmed" <?= $b['status'] === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                                        <option value="completed" <?= $b['status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
                                        <option value="cancelled" <?= $b['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                    </select>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($recentBookings)): ?>
                            <tr><td colspan="7" style="text-align:center; padding:30px; color:#999;">No bookings yet.</td></tr>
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
