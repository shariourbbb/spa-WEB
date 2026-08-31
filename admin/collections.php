<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/database.php';
$db = getDB();

$message = '';

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $db->prepare("DELETE FROM profiles WHERE id = ?")->execute([$id]);
    header('Location: collections.php?msg=deleted');
    exit;
}

if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    $field = $_GET['field'] ?? '';
    $allowed = ['is_available', 'booking_open', 'is_visible', 'is_vip', 'is_new'];
    if (in_array($field, $allowed)) {
        $db->prepare("UPDATE profiles SET $field = NOT $field WHERE id = ?")->execute([$id]);
    }
    header('Location: collections.php');
    exit;
}

if (isset($_GET['msg'])) {
    $message = $_GET['msg'] === 'deleted' ? 'Profile deleted successfully.' : '';
    if ($_GET['msg'] === 'saved') $message = 'Profile saved successfully.';
    if ($_GET['msg'] === 'updated') $message = 'Profile updated successfully.';
}

$profiles = $db->query("SELECT * FROM profiles ORDER BY display_order ASC, created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Collections - Apon Spa Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <div class="admin-layout">
        <?php include 'includes/sidebar.php'; ?>
        <main class="main-content">
            <div class="topbar">
                <h2>Collection Profile Management</h2>
                <a href="add-profile.php" class="btn btn-gold btn-sm"><i class="fas fa-plus"></i> Add New Profile</a>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $message ?></div>
            <?php endif; ?>

            <div class="content-card">
                <div class="table-responsive">
                    <table class="table-collections">
                        <thead>
                            <tr>
                                <th class="col-photo">Photo</th>
                                <th class="col-name">Name</th>
                                <th class="col-category">Category</th>
                                <th class="col-info">Age/Ht</th>
                                <th class="col-toggle">Avail</th>
                                <th class="col-toggle">Book</th>
                                <th class="col-toggle">Show</th>
                                <th class="col-toggle">VIP</th>
                                <th class="col-toggle">New</th>
                                <th class="col-action">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($profiles as $p): ?>
                            <tr>
                                <td class="col-photo">
                                    <?php if ($p['photo']): ?>
                                        <?php $photoPath = __DIR__ . '/../uploads/profiles/' . $p['photo']; ?>
                                        <img src="../uploads/profiles/<?= htmlspecialchars($p['photo']) ?>?v=<?= is_file($photoPath) ? filemtime($photoPath) : time() ?>" alt="" class="table-avatar">
                                    <?php else: ?>
                                        <div class="table-avatar-placeholder"><i class="fas fa-user"></i></div>
                                    <?php endif; ?>
                                </td>
                                <td class="col-name"><strong><?= htmlspecialchars($p['name']) ?></strong></td>
                                <td class="col-category"><?= htmlspecialchars($p['category']) ?></td>
                                <td class="col-info"><?= $p['age'] ?> / <?= htmlspecialchars($p['height']) ?></td>
                                <td class="col-toggle">
                                    <a href="?toggle=<?= $p['id'] ?>&field=is_available" class="toggle-btn <?= $p['is_available'] ? 'active' : '' ?>">
                                        <?= $p['is_available'] ? 'ON' : 'OFF' ?>
                                    </a>
                                </td>
                                <td class="col-toggle">
                                    <a href="?toggle=<?= $p['id'] ?>&field=booking_open" class="toggle-btn <?= $p['booking_open'] ? 'active' : '' ?>">
                                        <?= $p['booking_open'] ? 'ON' : 'OFF' ?>
                                    </a>
                                </td>
                                <td class="col-toggle">
                                    <a href="?toggle=<?= $p['id'] ?>&field=is_visible" class="toggle-btn <?= $p['is_visible'] ? 'active' : '' ?>">
                                        <?= $p['is_visible'] ? 'SHOW' : 'HIDE' ?>
                                    </a>
                                </td>
                                <td class="col-toggle">
                                    <a href="?toggle=<?= $p['id'] ?>&field=is_vip" class="toggle-btn <?= $p['is_vip'] ? 'active' : '' ?>">
                                        <?= $p['is_vip'] ? 'ON' : 'OFF' ?>
                                    </a>
                                </td>
                                <td class="col-toggle">
                                    <a href="?toggle=<?= $p['id'] ?>&field=is_new" class="toggle-btn <?= $p['is_new'] ? 'active' : '' ?>">
                                        <?= $p['is_new'] ? 'ON' : 'OFF' ?>
                                    </a>
                                </td>
                                <td class="col-action">
                                    <div class="action-btns">
                                        <a href="edit-profile.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline" title="Edit"><i class="fas fa-edit"></i></a>
                                        <a href="?delete=<?= $p['id'] ?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Delete this profile?')"><i class="fas fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="status-legend">
                <h4><i class="fas fa-info-circle"></i> STATUS LEGEND</h4>
                <div class="legend-items">
                    <div class="legend-item">
                        <span class="legend-dot green"></span>
                        <span>AVAILABLE NOW<br><small>উপলব্ধ</small></span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-dot red"></span>
                        <span>UNAVAILABLE<br><small>উপলব্ধ নয়</small></span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-dot green"></span>
                        <span>OPEN<br><small>Booking খোলা</small></span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-dot red"></span>
                        <span>CLOSED<br><small>Booking বন্ধ</small></span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-dot gray"></span>
                        <span>HIDDEN<br><small>Hide করা</small></span>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script src="assets/js/admin.js"></script>
</body>
</html>
