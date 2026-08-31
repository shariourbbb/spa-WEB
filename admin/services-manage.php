<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/database.php';
$db = getDB();

if (isset($_GET['delete'])) {
    $db->prepare("DELETE FROM services WHERE id = ?")->execute([intval($_GET['delete'])]);
    header('Location: services-manage.php?msg=deleted');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title_en = trim($_POST['title_en'] ?? '');
    $title_bn = trim($_POST['title_bn'] ?? '');
    $desc_en = trim($_POST['description_en'] ?? '');
    $desc_bn = trim($_POST['description_bn'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $duration = trim($_POST['duration'] ?? '');
    $icon = trim($_POST['icon'] ?? 'fa-spa');
    $order = intval($_POST['display_order'] ?? 0);
    
    if ($title_en) {
        $db->prepare("INSERT INTO services (title_en, title_bn, description_en, description_bn, price, duration, icon, display_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?)")
           ->execute([$title_en, $title_bn, $desc_en, $desc_bn, $price, $duration, $icon, $order]);
        header('Location: services-manage.php?msg=saved');
        exit;
    }
}

$services = $db->query("SELECT * FROM services ORDER BY display_order ASC, created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services - Apon Spa Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <div class="admin-layout">
        <?php include 'includes/sidebar.php'; ?>
        <main class="main-content">
            <div class="topbar">
                <h2>Services Management</h2>
            </div>

            <div class="content-card">
                <div class="card-header">
                    <h3>Add New Service</h3>
                </div>
                <form method="POST" class="admin-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Title (English) *</label>
                            <input type="text" name="title_en" required placeholder="e.g. Swedish Massage">
                        </div>
                        <div class="form-group">
                            <label>Title (Bengali)</label>
                            <input type="text" name="title_bn" placeholder="e.g. সুইডিশ মসাজ">
                        </div>
                        <div class="form-group">
                            <label>Icon (Font Awesome)</label>
                            <input type="text" name="icon" value="fa-spa" placeholder="fa-spa">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Description (English)</label>
                            <textarea name="description_en" rows="2" placeholder="Service description..."></textarea>
                        </div>
                        <div class="form-group">
                            <label>Description (Bengali)</label>
                            <textarea name="description_bn" rows="2" placeholder="সেবার বিবরণ..."></textarea>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Price (৳)</label>
                            <input type="number" name="price" min="0" placeholder="e.g. 3500">
                        </div>
                        <div class="form-group">
                            <label>Duration</label>
                            <input type="text" name="duration" placeholder="e.g. 60 min">
                        </div>
                        <div class="form-group">
                            <label>Display Order</label>
                            <input type="number" name="display_order" value="0">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-gold"><i class="fas fa-save"></i> Add Service</button>
                </form>
            </div>

            <div class="content-card">
                <div class="card-header"><h3>All Services</h3></div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Icon</th>
                                <th>Title (EN)</th>
                                <th>Title (BN)</th>
                                <th>Price</th>
                                <th>Duration</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($services as $s): ?>
                            <tr>
                                <td><i class="fas <?= $s['icon'] ?>" style="color:var(--gold);"></i></td>
                                <td><strong><?= htmlspecialchars($s['title_en']) ?></strong></td>
                                <td><?= htmlspecialchars($s['title_bn']) ?></td>
                                <td>৳<?= number_format($s['price']) ?></td>
                                <td><?= $s['duration'] ?></td>
                                <td><span class="status-badge status-<?= $s['is_active'] ? 'confirmed' : 'cancelled' ?>"><?= $s['is_active'] ? 'Active' : 'Inactive' ?></span></td>
                                <td>
                                    <a href="?delete=<?= $s['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
    <script src="assets/js/admin.js"></script>
</body>
</html>
