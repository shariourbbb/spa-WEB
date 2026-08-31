<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/database.php';
$db = getDB();

$services = $db->query("SELECT id, title_en FROM services ORDER BY title_en ASC")->fetchAll();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $age = intval($_POST['age'] ?? 0);
    $height = trim($_POST['height'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $servicesList = implode(',', $_POST['services'] ?? []);
    $is_available = isset($_POST['is_available']) ? 1 : 0;
    $booking_open = isset($_POST['booking_open']) ? 1 : 0;
    $is_visible = isset($_POST['is_visible']) ? 1 : 0;
    $is_vip = isset($_POST['is_vip']) ? 1 : 0;
    $is_new = isset($_POST['is_new']) ? 1 : 0;
    $display_order = intval($_POST['display_order'] ?? 0);
    
    $photo = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $result = uploadFile($_FILES['photo'], 'profiles');
        if ($result['success']) $photo = $result['filename'];
    }
    
    $sql = "INSERT INTO profiles (name, age, height, category, description, photo, services, is_available, booking_open, is_visible, is_vip, is_new, display_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $db->prepare($sql)->execute([$name, $age, $height, $category, $description, $photo, $servicesList, $is_available, $booking_open, $is_visible, $is_vip, $is_new, $display_order]);
    
    header('Location: collections.php?msg=saved');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Profile - Apon Spa Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <div class="admin-layout">
        <?php include 'includes/sidebar.php'; ?>
        <main class="main-content">
            <div class="topbar">
                <h2>Add New Profile</h2>
                <a href="collections.php" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
            </div>

            <div class="content-card">
                <form method="POST" enctype="multipart/form-data" class="admin-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Profile Name *</label>
                            <input type="text" name="name" required placeholder="Enter name">
                        </div>
                        <div class="form-group">
                            <label>Age</label>
                            <input type="number" name="age" min="18" max="60" placeholder="Age">
                        </div>
                        <div class="form-group">
                            <label>Height</label>
                            <input type="text" name="height" placeholder="e.g. 5'5&quot;">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Category</label>
                            <input type="text" name="category" placeholder="e.g. Wellness Specialist">
                        </div>
                        <div class="form-group">
                            <label>Photo</label>
                            <input type="file" name="photo" accept="image/*">
                        </div>
                        <div class="form-group">
                            <label>Display Order</label>
                            <input type="number" name="display_order" value="0">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="3" placeholder="About this therapist..."></textarea>
                    </div>
                    <div class="form-group">
                        <label>Services (hold Ctrl to select multiple)</label>
                        <select name="services[]" multiple size="4">
                            <?php foreach ($services as $s): ?>
                                <option value="<?= $s['title_en'] ?>"><?= $s['title_en'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="toggle-grid">
                        <label class="toggle-label">
                            <input type="checkbox" name="is_available" checked> Available
                        </label>
                        <label class="toggle-label">
                            <input type="checkbox" name="booking_open" checked> Booking Open
                        </label>
                        <label class="toggle-label">
                            <input type="checkbox" name="is_visible" checked> Visible
                        </label>
                        <label class="toggle-label">
                            <input type="checkbox" name="is_vip"> VIP / Featured
                        </label>
                        <label class="toggle-label">
                            <input type="checkbox" name="is_new"> New Badge
                        </label>
                    </div>
                    <button type="submit" class="btn btn-gold"><i class="fas fa-save"></i> Save Profile</button>
                </form>
            </div>
        </main>
    </div>
    <script src="assets/js/admin.js"></script>
</body>
</html>
