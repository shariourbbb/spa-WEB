<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/database.php';
$db = getDB();

if (isset($_GET['update_status'])) {
    $id = intval($_GET['update_status']);
    $status = $_GET['status'] ?? '';
    if (in_array($status, ['pending','confirmed','completed','cancelled'])) {
        $db->prepare("UPDATE bookings SET status = ? WHERE id = ?")->execute([$status, $id]);
    }
    header('Location: bookings.php');
    exit;
}

$filter = $_GET['filter'] ?? 'all';
$allowedFilters = ['all','pending','confirmed','completed','cancelled'];
if (!in_array($filter, $allowedFilters)) $filter = 'all';
$sql = "SELECT b.*, s.title_en as service_name, p.name as therapist_name FROM bookings b LEFT JOIN services s ON b.service_id = s.id LEFT JOIN profiles p ON b.profile_id = p.id";
if ($filter !== 'all') {
    $stmt = $db->prepare($sql . " WHERE b.status = ? ORDER BY b.created_at DESC");
    $stmt->execute([$filter]);
    $bookings = $stmt->fetchAll();
} else {
    $bookings = $db->query($sql . " ORDER BY b.created_at DESC")->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookings - Apon Spa Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <div class="admin-layout">
        <?php include 'includes/sidebar.php'; ?>
        <main class="main-content">
            <div class="topbar">
                <h2>Bookings</h2>
            </div>

            <div class="filter-bar" style="padding: 0 30px 10px;">
                <a href="?filter=all" class="btn btn-sm <?= $filter === 'all' ? 'btn-gold' : 'btn-outline' ?>">All</a>
                <a href="?filter=pending" class="btn btn-sm <?= $filter === 'pending' ? 'btn-gold' : 'btn-outline' ?>">Pending</a>
                <a href="?filter=confirmed" class="btn btn-sm <?= $filter === 'confirmed' ? 'btn-gold' : 'btn-outline' ?>">Confirmed</a>
                <a href="?filter=completed" class="btn btn-sm <?= $filter === 'completed' ? 'btn-gold' : 'btn-outline' ?>">Completed</a>
                <a href="?filter=cancelled" class="btn btn-sm <?= $filter === 'cancelled' ? 'btn-gold' : 'btn-outline' ?>">Cancelled</a>
            </div>

            <div class="content-card">
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Customer</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Service</th>
                                <th>Therapist</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bookings as $b): ?>
                            <tr>
                                <td><strong><?= $b['booking_id'] ?></strong></td>
                                <td><?= htmlspecialchars($b['customer_name']) ?></td>
                                <td><?= htmlspecialchars($b['customer_phone']) ?></td>
                                <td><?= htmlspecialchars($b['customer_email'] ?? '-') ?></td>
                                <td><?= $b['service_name'] ?? '-' ?></td>
                                <td><?= $b['therapist_name'] ?? 'No preference' ?></td>
                                <td><?= $b['booking_date'] ?></td>
                                <td><?= date('h:i A', strtotime($b['booking_time'])) ?></td>
                                <td>
                                    <span class="status-badge status-<?= $b['status'] ?>">
                                        <?= ucfirst($b['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($b['status'] === 'pending'): ?>
                                        <a href="?update_status=<?= $b['id'] ?>&status=confirmed" class="btn btn-sm btn-outline" title="Confirm"><i class="fas fa-check"></i></a>
                                        <a href="?update_status=<?= $b['id'] ?>&status=cancelled" class="btn btn-sm btn-danger" title="Cancel"><i class="fas fa-times"></i></a>
                                    <?php elseif ($b['status'] === 'confirmed'): ?>
                                        <a href="?update_status=<?= $b['id'] ?>&status=completed" class="btn btn-sm btn-outline" title="Complete"><i class="fas fa-flag-checkered"></i></a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($bookings)): ?>
                            <tr><td colspan="10" style="text-align:center; padding:30px; color:#999;">No bookings found.</td></tr>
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
